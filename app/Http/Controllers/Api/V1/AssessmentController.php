<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssessmentRespondRequest;
use App\Http\Requests\AssessmentStartRequest;
use App\Http\Resources\AssessmentAttemptResource;
use App\Http\Resources\AssessmentResource;
use App\Http\Resources\AssessmentResultResource;
use App\Http\Resources\AssessmentSlideResource;
use App\Services\Assessment\AssessmentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AssessmentController extends Controller
{
    public function __construct(private readonly AssessmentService $assessmentService)
    {
    }

    /** GET /api/v1/assessments ? public */
    public function index(): JsonResponse
    {
        $decks = $this->assessmentService->getAll();
        return ApiResponse::success(AssessmentResource::collection($decks));
    }

    /** GET /api/v1/assessments/{slug} ? auth */
    public function show(string $slug): JsonResponse
    {
        $deck = $this->assessmentService->findBySlug($slug);
        return ApiResponse::success(new AssessmentResource($deck));
    }

    /** GET /api/v1/assessments/{slug}/slides ? auth */
    public function slides(string $slug): JsonResponse
    {
        $slides = $this->assessmentService->getSlides($slug)->load('options');
        return ApiResponse::success(AssessmentSlideResource::collection($slides));
    }

    /** POST /api/v1/assessments/{slug}/start ? auth */
    public function start(string $slug, AssessmentStartRequest $request): JsonResponse
    {
        $attempt = $this->assessmentService->start($slug, $request->user(), [
            'device'     => $request->validated('device'),
            'ip_address' => $request->ip(),
        ]);

        return ApiResponse::success([
            'public_id'    => $attempt->public_id,
            'total_slides' => $attempt->total_slides,
            'slide_order'  => $attempt->slide_order,
        ], 'Assessment started', 201);
    }

    /** POST /api/v1/assessments/{slug}/respond ? auth */
    public function respond(AssessmentRespondRequest $request, string $slug): JsonResponse
    {
        $data = $request->validated();
        $this->assessmentService->respond($data['attempt_id'], $data);

        return ApiResponse::success(null, 'Response recorded');
    }

    /** POST /api/v1/assessments/{slug}/complete ? auth */
    public function complete(Request $request, string $slug): JsonResponse
    {
        $publicId = $request->input('attempt_id');
        $result   = $this->assessmentService->complete($publicId);

        return ApiResponse::success(
            ['result' => new AssessmentResultResource($result)],
            'Assessment completed ? narrative generating'
        );
    }

    /** GET /api/v1/assessments/attempts/{publicId} ? auth */
    public function attempt(string $publicId): JsonResponse
    {
        $attempt = $this->assessmentService->getAttempt($publicId);
        return ApiResponse::success(new AssessmentAttemptResource($attempt));
    }

    /** GET /api/v1/assessments/attempts/{publicId}/progress ? auth */
    public function progress(string $publicId): JsonResponse
    {
        $data = $this->assessmentService->getAttemptProgress($publicId);
        return ApiResponse::success($data);
    }

    /** GET /api/v1/assessments/attempts/{publicId}/result ? auth */
    public function result(string $publicId): JsonResponse
    {
        $attempt = $this->assessmentService->getAttempt($publicId);
        $result  = $attempt->result;

        if (!$result) {
            return ApiResponse::error('No result found for this attempt', 404);
        }

        return ApiResponse::success(
            new AssessmentResultResource($result->load('archetype'))
        );
    }

    // ------------------------------------------------------------------ Result shortcuts

    /** GET /api/v1/results/learning-style ? auth */
    public function learningStyleResult(Request $request): JsonResponse
    {
        $result = $this->assessmentService->getLatestResultByDeckType('learning_style', $request->user());
        return ApiResponse::success(new AssessmentResultResource($result));
    }

    /** GET /api/v1/results/career ? auth */
    public function careerResult(Request $request): JsonResponse
    {
        $result = $this->assessmentService->getLatestResultByDeckType('career_personality', $request->user());
        return ApiResponse::success(new AssessmentResultResource($result));
    }

    /** GET /api/v1/results/big-five ? auth */
    public function bigFiveResult(Request $request): JsonResponse
    {
        $result = $this->assessmentService->getLatestResultByDeckType('big_five', $request->user());
        return ApiResponse::success(new AssessmentResultResource($result));
    }

    // ------------------------------------------------------------------ Share (public)

    /** GET /api/v1/results/share/{shareToken} ? public */
    public function shareResult(string $shareToken): JsonResponse
    {
        $result = $this->assessmentService->getResultByShareToken($shareToken);
        return ApiResponse::success(new AssessmentResultResource($result));
    }

    // ------------------------------------------------------------------ PDF

    /** GET /api/v1/assessments/attempts/{publicId}/pdf ? auth */
    public function downloadPdf(string $publicId): Response
    {
        $attempt = $this->assessmentService->getAttempt($publicId);
        $result  = $attempt->result?->load('archetype');

        abort_unless($result && $result->generated_at, 404, 'Result not yet generated');

        $scores = $attempt->scores->sortByDesc('normalized_score');

        $pdf = Pdf::loadView('pdf.assessment-result', [
            'attempt' => $attempt,
            'result'  => $result,
            'scores'  => $scores,
        ])->setPaper('a4', 'portrait');

        $filename = 'assessment-result-' . $attempt->public_id . '.pdf';

        return $pdf->download($filename);
    }
}
