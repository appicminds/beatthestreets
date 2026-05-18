<?php

namespace Tests\Feature\Api\V1;

use App\Models\Department;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class JobControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'User', 'guard_name' => 'web']);
    }

    public function test_can_get_all_jobs()
    {
        Department::factory()->create();
        Job::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/jobs');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'title', 'slug', 'location', 'type']
                ],
            ])
            ->assertJsonCount(5, 'data');
    }

    public function test_can_get_a_single_job()
    {
        Department::factory()->create();
        $job = Job::factory()->create();

        $response = $this->getJson('/api/v1/jobs/' . $job->slug);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'id' => $job->id,
                    'title' => $job->title,
                    'slug' => $job->slug,
                ]
            ]);
    }

    public function test_can_apply_for_a_job()
    {
        Storage::fake('public');
        Department::factory()->create();
        $job = Job::factory()->create();
        $user = User::factory()->create();
        $user->assignRole('User');

        $data = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'resume' => UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf'),
            'cover_letter' => $this->faker->paragraph,
        ];

        $response = $this->actingAs($user)->postJson('/api/v1/jobs/' . $job->slug . '/apply', $data);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'Application submitted successfully',
            ]);

        $this->assertDatabaseHas('job_applications', [
            'job_id' => $job->id,
            'email' => $data['email'],
        ]);
    }

    public function test_apply_for_a_job_fails_with_validation_errors()
    {
        Department::factory()->create();
        $job = Job::factory()->create();
        $user = User::factory()->create();
        $user->assignRole('User');

        $data = [
            'name' => '',
            'email' => 'not-an-email',
            'resume' => '',
        ];

        $response = $this->actingAs($user)->postJson('/api/v1/jobs/' . $job->slug . '/apply', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'resume']);
    }
}
