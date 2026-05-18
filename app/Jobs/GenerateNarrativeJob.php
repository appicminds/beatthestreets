<?php

namespace App\Jobs;

use App\Models\AssessmentResult;
use App\Services\AI\NarrativeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateNarrativeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Maximum attempts before marking as failed.
     */
    public int $tries = 3;

    /**
     * Timeout in seconds (AI can be slow).
     */
    public int $timeout = 120;

    public function __construct(private readonly AssessmentResult $result)
    {
    }

    public function handle(NarrativeService $service): void
    {
        $service->generate($this->result);
    }

    /**
     * On final failure — log it and leave AI fields as null.
     * Frontend shows "Results temporarily unavailable" when generated_at is null.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('GenerateNarrativeJob failed', [
            'result_id' => $this->result->id,
            'attempt_id' => $this->result->attempt_id,
            'error' => $exception->getMessage(),
        ]);
    }
}
