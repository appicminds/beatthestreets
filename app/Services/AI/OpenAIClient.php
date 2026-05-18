<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class OpenAIClient
{
    private array $lastTokenUsage = [];

    /**
     * Send a chat request with retry logic and enforced JSON mode.
     *
     * @param  array  $messages   OpenAI messages array
     * @param  string $responseFormat  'json_object' or 'text'
     * @param  int    $maxTokens
     * @return array  Decoded JSON response
     *
     * @throws \RuntimeException on all retries exhausted
     */
    public function chat(array $messages, string $responseFormat = 'json_object', int $maxTokens = 1500): array
    {
        $maxAttempts = 3;
        $lastException = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $response = OpenAI::chat()->create([
                    'model' => config('services.openai.model', 'gpt-4o-mini'),
                    'messages' => $messages,
                    'response_format' => ['type' => $responseFormat],
                    'max_tokens' => $maxTokens,
                    'temperature' => 0.7,
                ]);

                $this->lastTokenUsage = [
                    'prompt_tokens' => $response->usage->promptTokens,
                    'completion_tokens' => $response->usage->completionTokens,
                    'total_tokens' => $response->usage->totalTokens,
                    'model' => $response->model,
                ];

                $content = $response->choices[0]->message->content;
                $decoded = json_decode($content, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new \RuntimeException('OpenAI returned invalid JSON: ' . json_last_error_msg());
                }

                return $decoded;

            } catch (\Exception $e) {
                $lastException = $e;
                Log::warning("OpenAI attempt {$attempt}/{$maxAttempts} failed: " . $e->getMessage());

                if ($attempt < $maxAttempts) {
                    // Exponential backoff: 1s, 2s
                    sleep(pow(2, $attempt - 1));
                }
            }
        }

        throw new \RuntimeException(
            "OpenAI request failed after {$maxAttempts} attempts: " . $lastException->getMessage(),
            0,
            $lastException
        );
    }

    public function getLastTokenUsage(): array
    {
        return $this->lastTokenUsage;
    }
}
