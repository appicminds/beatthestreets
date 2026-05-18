<?php

namespace App\Services\Assessment;

use App\Jobs\GenerateNarrativeJob;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentDeck;
use App\Models\AssessmentResponse;
use App\Models\AssessmentResult;
use App\Models\AssessmentScore;
use App\Models\User;
use App\Notifications\Assessments\AssessmentCompletedNotification;
use App\Services\CareerMatcher;
use App\Services\Scoring\BigFiveScorer;
use App\Services\Scoring\CareerScorer;
use App\Services\Scoring\CustomScorer;
use App\Services\Scoring\LearningStyleScorer;
use App\Services\Scoring\ScoringContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AssessmentService
{
    public function __construct(
        private readonly ArchetypeMapper $archetypeMapper,
        private readonly CareerMatcher $careerMatcher,
    ) {
    }

    // ------------------------------------------------------------------ Query

    public function getAll(): Collection
    {
        return AssessmentDeck::active()->orderBy('order')->get();
    }

    public function findBySlug(string $slug): AssessmentDeck
    {
        return AssessmentDeck::where('slug', $slug)->firstOrFail();
    }

    public function getSlides(string $slug): Collection
    {
        return $this->findBySlug($slug)->slides()->active()->get();
    }

    public function getAttempt(string $publicId): AssessmentAttempt
    {
        return AssessmentAttempt::with(['deck', 'scores', 'result.archetype', 'careerMatches.career'])
            ->where('public_id', $publicId)
            ->firstOrFail();
    }

    public function getResultByShareToken(string $shareToken): AssessmentResult
    {
        return AssessmentResult::with(['archetype', 'attempt.scores', 'attempt.deck', 'attempt.careerMatches'])
            ->where('share_token', $shareToken)
            ->firstOrFail();
    }

    public function getLatestResultByDeckType(string $deckType, User $user): AssessmentResult
    {
        $attempt = AssessmentAttempt::with(['deck', 'scores', 'result.archetype', 'careerMatches.career'])
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('deck', fn($q) => $q->where('type', $deckType))
            ->latest('completed_at')
            ->firstOrFail();

        abort_unless($attempt->result, 404, 'No result found for this attempt');

        return $attempt->result;
    }

    public function getAttemptProgress(string $publicId): array
    {
        $attempt = AssessmentAttempt::with('responses:id,attempt_id,slide_id')
            ->where('public_id', $publicId)
            ->firstOrFail();

        $answeredSlideIds = $attempt->responses->pluck('slide_id')->toArray();

        // Next unanswered slide ID (from the stored ordered list)
        $nextSlideId = collect($attempt->slide_order)
            ->first(fn($id) => !in_array($id, $answeredSlideIds));

        return [
            'public_id' => $attempt->public_id,
            'status' => $attempt->status,
            'total_slides' => $attempt->total_slides,
            'answered_slides' => $attempt->answered_slides,
            'slide_order' => $attempt->slide_order,
            'answered_slide_ids' => $answeredSlideIds,
            'next_slide_id' => $nextSlideId,
            'percent_complete' => $attempt->total_slides > 0
                ? round(($attempt->answered_slides / $attempt->total_slides) * 100)
                : 0,
        ];
    }

    // ------------------------------------------------------------------ Lifecycle

    public function start(string $slug, User $user, array $meta = []): AssessmentAttempt
    {
        $deck = $this->findBySlug($slug);
        $slides = $deck->slides()->active()->orderBy('order')->get();

        $slideOrder = $deck->shuffle_slides
            ? $slides->shuffle()->pluck('id')->toArray()
            : $slides->pluck('id')->toArray();

        return AssessmentAttempt::create([
            'public_id' => Str::uuid()->toString(),
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'status' => 'in_progress',
            'slide_order' => $slideOrder,
            'total_slides' => count($slideOrder),
            'started_at' => now(),
            'device' => $meta['device'] ?? null,
            'ip_address' => $meta['ip_address'] ?? null,
        ]);
    }

    public function respond(string $publicId, array $data): void
    {
        $attempt = AssessmentAttempt::where('public_id', $publicId)
            ->where('status', 'in_progress')
            ->firstOrFail();

        AssessmentResponse::updateOrCreate(
            ['attempt_id' => $attempt->id, 'slide_id' => $data['slide_id']],
            [
                'option_id' => $data['option_id'] ?? null,
                'answer_value' => $data['answer_value'],
                'reaction_time_ms' => $data['reaction_time_ms'] ?? null,
                'slide_order_position' => $data['slide_order_position'] ?? null,
                'answered_at' => now(),
            ]
        );

        $attempt->increment('answered_slides');
    }

    public function complete(string $publicId): AssessmentResult
    {
        $attempt = AssessmentAttempt::with(['deck', 'responses.slide.options', 'responses.option'])
            ->where('public_id', $publicId)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $scorer = $this->getScorer($attempt->deck->type);

        $rawScores = $scorer->calculateRawScores($attempt);
        $normalizedScores = $scorer->normalize($rawScores);
        $levels = $scorer->classifyLevels($normalizedScores);
        $ranks = $scorer->rank($normalizedScores);

        // Persist scores
        foreach ($normalizedScores as $dimension => $normalized) {
            AssessmentScore::create([
                'attempt_id' => $attempt->id,
                'dimension' => $dimension,
                'raw_score' => $rawScores[$dimension] ?? 0,
                'normalized_score' => $normalized,
                'level' => $levels[$dimension] ?? 'low',
                'rank' => $ranks[$dimension] ?? null,
            ]);
        }

        // Archetype mapping (career_personality deck)
        $archetypeId = null;
        if ($attempt->deck->type === 'career_personality') {
            $archetype = $this->archetypeMapper->map($normalizedScores);
            $archetypeId = $archetype?->id;

            $this->careerMatcher->matchAndStore($attempt, $normalizedScores);
        }

        // Create result record with share token (AI fields populated async)
        $result = AssessmentResult::create([
            'attempt_id' => $attempt->id,
            'archetype_id' => $archetypeId,
            'share_token' => Str::random(32),
        ]);

        // Mark attempt complete
        $attempt->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Notify user that assessment is complete
        $attempt->user?->notify(new AssessmentCompletedNotification($attempt));

        // Notify admins
        User::role(['super_admin', 'admin'])->each(function (User $admin) use ($attempt) {
            $admin->notify(new AssessmentCompletedNotification($attempt, isAdmin: true));
        });

        // Dispatch async AI narrative generation
        GenerateNarrativeJob::dispatch($result);

        return $result->load(['archetype']);
    }

    // ------------------------------------------------------------------ Helpers

    private function getScorer(string $deckType): ScoringContract
    {
        return match ($deckType) {
            'learning_style' => new LearningStyleScorer(),
            'career_personality' => new CareerScorer(),
            'big_five' => new BigFiveScorer(),
            default => new CustomScorer(),
        };
    }
}

