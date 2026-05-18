<?php

namespace App\Console\Commands;

use App\Jobs\GenerateNarrativeJob;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentDeck;
use App\Services\Assessment\AssessmentService;
use Illuminate\Console\Command;

class RescoreAssessments extends Command
{
    protected $signature = 'assessments:rescore
                            {--deck= : Deck slug to rescore (omit for all completed attempts)}
                            {--narrative : Also regenerate AI narratives}
                            {--dry-run : Show what would be rescored without doing it}';

    protected $description = 'Re-run scoring on completed assessment attempts (useful after algorithm changes)';

    public function __construct(private readonly AssessmentService $assessmentService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $deckSlug = $this->option('deck');
        $withAI = $this->option('narrative');
        $dryRun = $this->option('dry-run');

        $query = AssessmentAttempt::with(['deck', 'responses.slide.options', 'responses.option', 'scores', 'result'])
            ->where('status', 'completed');

        if ($deckSlug) {
            $deck = AssessmentDeck::where('slug', $deckSlug)->first();
            if (!$deck) {
                $this->error("Deck with slug '{$deckSlug}' not found.");
                return self::FAILURE;
            }
            $query->where('deck_id', $deck->id);
        }

        $attempts = $query->get();

        if ($attempts->isEmpty()) {
            $this->info('No completed attempts found.');
            return self::SUCCESS;
        }

        $this->info("Found {$attempts->count()} attempt(s) to rescore.");

        if ($dryRun) {
            $this->warn('[DRY RUN] No changes will be made.');
            foreach ($attempts as $attempt) {
                $this->line("  - {$attempt->public_id} ({$attempt->deck->title})");
            }
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($attempts->count());
        $bar->start();

        $errors = [];

        foreach ($attempts as $attempt) {
            try {
                // Delete old scores
                $attempt->scores()->delete();

                // Re-run scorer
                $scorer = $this->getScorer($attempt->deck->type);
                $rawScores = $scorer->calculateRawScores($attempt);
                $normalizedScores = $scorer->normalize($rawScores);
                $levels = $scorer->classifyLevels($normalizedScores);
                $ranks = $scorer->rank($normalizedScores);

                foreach ($normalizedScores as $dimension => $normalized) {
                    \App\Models\AssessmentScore::create([
                        'attempt_id' => $attempt->id,
                        'dimension' => $dimension,
                        'raw_score' => $rawScores[$dimension] ?? 0,
                        'normalized_score' => $normalized,
                        'level' => $levels[$dimension] ?? 'low',
                        'rank' => $ranks[$dimension] ?? null,
                    ]);
                }

                // Optionally re-generate AI narrative
                if ($withAI && $attempt->result) {
                    $attempt->result->update([
                        'personality_blend_title' => null,
                        'blend_description' => null,
                        'strengths' => null,
                        'growth_areas' => null,
                        'tools_to_use' => null,
                        'dimension_explanations' => null,
                        'career_suggestions' => null,
                        'benefit_tags' => null,
                        'summary' => null,
                        'ai_metadata' => null,
                        'generated_at' => null,
                    ]);
                    GenerateNarrativeJob::dispatch($attempt->result);
                }

            } catch (\Throwable $e) {
                $errors[] = "  [{$attempt->public_id}] " . $e->getMessage();
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        if ($errors) {
            $this->error('Some attempts failed:');
            foreach ($errors as $err) {
                $this->line($err);
            }
        }

        $label = $withAI ? 'rescored and AI narrative queued' : 'rescored';
        $this->info("Done. {$attempts->count()} attempt(s) {$label}.");

        return self::SUCCESS;
    }

    private function getScorer(string $deckType)
    {
        return match ($deckType) {
            'learning_style' => new \App\Services\Scoring\LearningStyleScorer(),
            'career_personality' => new \App\Services\Scoring\CareerScorer(),
            'big_five' => new \App\Services\Scoring\BigFiveScorer(),
            default => new \App\Services\Scoring\CustomScorer(),
        };
    }
}
