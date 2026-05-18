<?php

namespace App\Services\AI;

use App\Models\AssessmentResult;
use App\Models\AssessmentScore;
use App\Notifications\Assessments\AIQuotaWarningNotification;
use App\Notifications\Assessments\ResultGeneratedNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NarrativeService
{
    /** Required keys in the AI response */
    private const REQUIRED_KEYS = [
        'personality_blend_title',
        'blend_description',
        'strengths',
        'growth_areas',
        'tools_to_use',
        'dimension_explanations',
        'career_suggestions',
        'benefit_tags',
        'summary',
    ];

    public function __construct(
        private readonly OpenAIClient $client,
        private readonly ResultPromptBuilder $promptBuilder,
    ) {
    }

    /**
     * Generate the AI narrative for a result record.
     * Loads scores, picks the right prompt, calls OpenAI, validates, persists.
     */
    public function generate(AssessmentResult $result): AssessmentResult
    {
        $result->load(['attempt.deck', 'attempt.scores', 'archetype']);

        $deckType = $result->attempt->deck->type ?? 'custom';
        $scores = $this->buildScoresArray($result->attempt->scores);
        $messages = $this->buildMessages($deckType, $result, $scores);

        $aiResponse = $this->client->chat($messages, 'json_object', 1500);

        $this->validate($aiResponse);

        $tokenUsage = $this->client->getLastTokenUsage();

        $result->update([
            'personality_blend_title' => $aiResponse['personality_blend_title'],
            'blend_description' => $aiResponse['blend_description'],
            'strengths' => $aiResponse['strengths'],
            'growth_areas' => $aiResponse['growth_areas'],
            'tools_to_use' => $aiResponse['tools_to_use'],
            'dimension_explanations' => $aiResponse['dimension_explanations'],
            'career_suggestions' => $aiResponse['career_suggestions'],
            'benefit_tags' => $aiResponse['benefit_tags'],
            'summary' => $aiResponse['summary'],
            'ai_metadata' => [
                'model' => $tokenUsage['model'] ?? config('services.openai.model', 'gpt-4o-mini'),
                'prompt_tokens' => $tokenUsage['prompt_tokens'] ?? 0,
                'completion_tokens' => $tokenUsage['completion_tokens'] ?? 0,
                'total_tokens' => $tokenUsage['total_tokens'] ?? 0,
                'generated_at' => now()->toISOString(),
            ],
            'generated_at' => now(),
        ]);

        // Notify the user their result is ready
        $user = $result->attempt->user ?? null;
        if ($user) {
            $user->notify(new ResultGeneratedNotification($result));
        }

        // Check monthly quota and warn admins if approaching limit
        $this->checkQuota($tokenUsage['total_tokens'] ?? 0);

        return $result->fresh(['archetype', 'attempt.scores']);
    }

    // ------------------------------------------------------------------ Helpers

    private function buildScoresArray($scores): array
    {
        $out = [];
        foreach ($scores as $score) {
            $out[$score->dimension] = (float) $score->normalized_score;
        }
        return $out;
    }

    private function buildMessages(string $deckType, AssessmentResult $result, array $scores): array
    {
        return match ($deckType) {
            'learning_style' => $this->promptBuilder->forLearningStyle($result, $scores),
            'career_personality' => $this->promptBuilder->forCareer($result, $scores, $result->archetype),
            'big_five' => $this->promptBuilder->forBigFive($result, $scores),
            default => $this->promptBuilder->forCustom($result, $scores),
        };
    }

    private function validate(array $response): void
    {
        foreach (self::REQUIRED_KEYS as $key) {
            if (!array_key_exists($key, $response)) {
                throw new \RuntimeException("AI response missing required key: {$key}");
            }
        }

        $arrayKeys = ['strengths', 'growth_areas', 'tools_to_use', 'career_suggestions', 'benefit_tags'];
        foreach ($arrayKeys as $key) {
            if (!is_array($response[$key])) {
                throw new \RuntimeException("AI response key '{$key}' must be an array");
            }
        }

        if (!is_array($response['dimension_explanations'])) {
            throw new \RuntimeException("AI response key 'dimension_explanations' must be an object/array");
        }
    }

    private function checkQuota(int $tokensUsed): void
    {
        $budget = (int) config('services.openai.monthly_token_budget', 1_000_000);

        // Sum total tokens used this calendar month
        $monthlyUsed = AssessmentResult::whereNotNull('generated_at')
            ->whereBetween('generated_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->whereNotNull('ai_metadata')
            ->get()
            ->sum(fn($r) => $r->ai_metadata['total_tokens'] ?? 0);

        if ($budget > 0 && ($monthlyUsed / $budget) >= 0.80) {
            $admins = User::role(['super_admin', 'admin'])->get();
            foreach ($admins as $admin) {
                $admin->notify(new AIQuotaWarningNotification($monthlyUsed, $budget));
            }
        }
    }
}
