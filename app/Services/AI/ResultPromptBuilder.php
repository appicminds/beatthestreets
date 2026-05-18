<?php

namespace App\Services\AI;

use App\Models\AssessmentResult;

class ResultPromptBuilder
{
    /**
     * The strict JSON schema the AI must return.
     * Scores and archetypes are PRE-CALCULATED — never ask AI to compute them.
     */
    private function schemaDescription(): string
    {
        return <<<'JSON'
Return ONLY a JSON object with EXACTLY these keys (no extras):
{
  "personality_blend_title": "string — e.g. 'Verbal | Physical' (top 2 dimension labels joined with ' | ')",
  "blend_description": "string — 2-3 sentence narrative about this blend",
  "strengths": ["string", ...],
  "growth_areas": ["string", ...],
  "tools_to_use": ["string", ...],
  "dimension_explanations": { "<dimension_key>": "string explanation" },
  "career_suggestions": ["string — career title", ...],
  "benefit_tags": ["string — short tag like 'Creative' or 'Analytical'", ...],
  "summary": "string — 1 paragraph summary"
}
JSON;
    }

    private function systemPrompt(): string
    {
        return 'You are an expert educational psychologist and career coach. '
            . 'You write clear, encouraging, and personalized assessment narratives for young adults. '
            . 'Be specific and grounded — reference the actual scores provided. '
            . 'Do NOT recalculate or modify the scores. '
            . 'Use supportive, growth-oriented language. '
            . $this->schemaDescription();
    }

    // ------------------------------------------------------------------ Public builders

    public function forLearningStyle(AssessmentResult $result, array $scores): array
    {
        $scoresSummary = $this->formatScores($scores, [
            'visual' => 'Visual (pictures, diagrams)',
            'auditory' => 'Auditory (listening, discussion)',
            'reading_writing' => 'Reading/Writing',
            'kinesthetic' => 'Kinesthetic/Physical (hands-on)',
            'logical' => 'Logical/Rational',
            'social' => 'Social/Interactive',
            'solitary' => 'Solitary/Reflective',
            'verbal' => 'Verbal (language-based)',
        ]);

        $userContent = <<<EOT
Assessment type: Learning Style

Pre-calculated dimension scores (0–100, already normalized and ranked):
{$scoresSummary}

Top 2 dimensions are the user's dominant learning styles. Use these EXACT scores in your narrative.

Generate a personalized learning style result narrative.
- personality_blend_title: combine the top 2 dimension labels (e.g. "Verbal | Physical")
- dimension_explanations: explain what each score means for the learner
- strengths: 4–6 specific learning strengths based on the scores
- growth_areas: 2–4 areas for improvement
- tools_to_use: 4–6 specific tools or study strategies suited to this profile
- career_suggestions: 5–8 careers that suit this learning profile
- benefit_tags: 4–6 short personality/style tags
- summary: 1 cohesive paragraph describing this learner's profile
EOT;

        return [
            ['role' => 'system', 'content' => $this->systemPrompt()],
            ['role' => 'user', 'content' => $userContent],
        ];
    }

    public function forCareer(AssessmentResult $result, array $scores, ?object $archetype = null): array
    {
        $scoresSummary = $this->formatScores($scores, [
            'realistic' => 'Realistic (Doers)',
            'investigative' => 'Investigative (Thinkers)',
            'artistic' => 'Artistic (Creators)',
            'social' => 'Social (Helpers)',
            'enterprising' => 'Enterprising (Persuaders)',
            'conventional' => 'Conventional (Organizers)',
        ]);

        $archetypeSection = '';
        if ($archetype) {
            $traits = is_array($archetype->traits) ? implode(', ', $archetype->traits) : '';
            $archetypeSection = "\nMapped archetype: {$archetype->name}\nArchetype description: {$archetype->description}\nArchetype traits: {$traits}\n";
        }

        $userContent = <<<EOT
Assessment type: Career Personality (RIASEC)

Pre-calculated RIASEC dimension scores (0–100, already normalized and ranked):
{$scoresSummary}
{$archetypeSection}
Generate a personalized career personality result narrative.
- personality_blend_title: combine the top 2 RIASEC code labels as personality types (e.g. "Creative Strategist" or "Planner | Inventor")
- dimension_explanations: explain what each RIASEC dimension score means for this person's career style
- strengths: 4–6 career-relevant strengths
- growth_areas: 2–4 career development areas
- tools_to_use: 4–6 career tools, resources or strategies suited to this profile
- career_suggestions: 8–12 specific career titles best suited to this RIASEC profile
- benefit_tags: 4–6 short tags describing this person's work style
- summary: 1 cohesive paragraph describing this person's career personality
EOT;

        return [
            ['role' => 'system', 'content' => $this->systemPrompt()],
            ['role' => 'user', 'content' => $userContent],
        ];
    }

    public function forBigFive(AssessmentResult $result, array $scores): array
    {
        $scoresSummary = $this->formatScores($scores, [
            'openness' => 'Openness to Experience',
            'conscientiousness' => 'Conscientiousness',
            'extraversion' => 'Extraversion',
            'agreeableness' => 'Agreeableness',
            'neuroticism' => 'Neuroticism (Emotional Stability)',
        ]);

        $userContent = <<<EOT
Assessment type: Big Five Personality (OCEAN)

Pre-calculated Big Five dimension scores (0–100, already normalized):
{$scoresSummary}

Generate a personalized Big Five personality result narrative.
- personality_blend_title: combine the 2 highest scoring trait labels (e.g. "Open | Conscientious")
- dimension_explanations: explain what each OCEAN score means for this person
- strengths: 4–6 personality strengths based on the scores
- growth_areas: 2–4 areas for personal development
- tools_to_use: 4–6 self-development tools or practices suited to this profile
- career_suggestions: 6–10 careers where this personality excels
- benefit_tags: 4–6 short personality descriptor tags
- summary: 1 cohesive paragraph describing this person's Big Five profile
EOT;

        return [
            ['role' => 'system', 'content' => $this->systemPrompt()],
            ['role' => 'user', 'content' => $userContent],
        ];
    }

    public function forCustom(AssessmentResult $result, array $scores): array
    {
        $scoresSummary = $this->formatScores($scores);

        $userContent = <<<EOT
Assessment type: Custom

Pre-calculated dimension scores (0–100, already normalized):
{$scoresSummary}

Generate a personalized result narrative based on these scores.
- personality_blend_title: combine the top 2 dimension labels
- dimension_explanations: explain what each dimension score means
- strengths: 4–6 strengths
- growth_areas: 2–4 growth areas
- tools_to_use: 4–6 recommended tools or strategies
- career_suggestions: 5–8 suitable career paths
- benefit_tags: 4–6 short descriptor tags
- summary: 1 cohesive paragraph summary
EOT;

        return [
            ['role' => 'system', 'content' => $this->systemPrompt()],
            ['role' => 'user', 'content' => $userContent],
        ];
    }

    // ------------------------------------------------------------------ Helpers

    /**
     * Format scores array as a readable ranked list.
     * Optionally maps keys to human-readable labels.
     */
    private function formatScores(array $scores, array $labels = []): string
    {
        arsort($scores);
        $lines = [];
        $rank = 1;
        foreach ($scores as $dimension => $score) {
            $label = $labels[$dimension] ?? ucwords(str_replace('_', ' ', $dimension));
            $lines[] = "  {$rank}. {$label}: " . round($score, 1) . '/100';
            $rank++;
        }
        return implode("\n", $lines);
    }
}
