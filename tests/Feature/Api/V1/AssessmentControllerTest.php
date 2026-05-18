<?php

namespace Tests\Feature\Api\V1;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AssessmentControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'User', 'guard_name' => 'web']);
        $this->user = User::factory()->create();
        $this->user->assignRole('User');
        $this->actingAs($this->user);
    }

    public function test_can_get_all_assessments()
    {
        Assessment::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/assessments');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_get_a_single_assessment()
    {
        $assessment = Assessment::factory()->create();

        $response = $this->getJson('/api/v1/assessments/' . $assessment->slug);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'id' => $assessment->id,
                    'slug' => $assessment->slug,
                ]
            ]);
    }

    public function test_can_get_assessment_slides()
    {
        $assessment = Assessment::factory()->has(AssessmentSlide::factory()->count(5), 'slides')->create();

        $response = $this->getJson('/api/v1/assessments/' . $assessment->slug . '/slides');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_can_start_an_assessment()
    {
        $assessment = Assessment::factory()->create();

        $response = $this->postJson('/api/v1/assessments/' . $assessment->slug . '/start');

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['public_id']
            ]);

        $this->assertDatabaseHas('assessment_attempts', [
            'assessment_id' => $assessment->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_respond_to_an_assessment_slide()
    {
        $assessment = Assessment::factory()->has(AssessmentSlide::factory(), 'slides')->create();
        $attempt = AssessmentAttempt::factory()->create([
            'assessment_id' => $assessment->id,
            'user_id' => $this->user->id,
        ]);

        $slide = $assessment->slides->first();

        $data = [
            'attempt_id' => $attempt->public_id,
            'slide_id' => $slide->id,
            'response' => 'A',
        ];

        $response = $this->postJson('/api/v1/assessments/' . $assessment->slug . '/respond', $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('assessment_responses', [
            'assessment_attempt_id' => $attempt->id,
            'assessment_slide_id' => $slide->id,
        ]);
    }

    public function test_can_complete_an_assessment()
    {
        $assessment = Assessment::factory()->create();
        $attempt = AssessmentAttempt::factory()->create([
            'assessment_id' => $assessment->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->postJson('/api/v1/assessments/' . $assessment->slug . '/complete', ['attempt_id' => $attempt->public_id]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('assessment_attempts', [
            'id' => $attempt->id,
            'status' => 'completed',
        ]);
    }

    public function test_can_get_an_assessment_attempt()
    {
        $assessment = Assessment::factory()->create();
        $attempt = AssessmentAttempt::factory()->create([
            'assessment_id' => $assessment->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->getJson('/api/v1/assessments/attempts/' . $attempt->public_id);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'public_id' => $attempt->public_id,
                ]
            ]);
    }
}
