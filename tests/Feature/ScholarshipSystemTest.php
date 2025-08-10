<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Scholarship;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class ScholarshipSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Run seeders
        $this->seed();
    }

    /** @test */
    public function user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'data' => ['id', 'name', 'email', 'role'],
                    'token'
                ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'student'
        ]);
    }

    /** @test */
    public function user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'data' => ['id', 'name', 'email', 'role'],
                    'token'
                ]);
    }

    /** @test */
    public function user_can_view_scholarships()
    {
        $response = $this->getJson('/api/scholarships');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => ['id', 'title', 'description', 'max_amount', 'deadline', 'status']
                    ],
                    'meta' => ['current_page', 'last_page', 'per_page', 'total']
                ]);
    }

    /** @test */
    public function authenticated_user_can_apply_for_scholarship()
    {
        $user = User::factory()->create(['role' => 'student']);
        $scholarship = Scholarship::factory()->create(['status' => 'active']);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/applications', [
            'scholarship_id' => $scholarship->id,
            'motivation' => 'This is a test motivation statement that is long enough to meet the minimum requirement of 100 characters.',
            'requested_amount' => 1000.00
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'data' => ['id', 'scholarship_id', 'student_id', 'motivation', 'requested_amount', 'status']
                ]);

        $this->assertDatabaseHas('applications', [
            'scholarship_id' => $scholarship->id,
            'student_id' => $user->id,
            'status' => 'pending'
        ]);
    }

    /** @test */
    public function admin_can_create_scholarship()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/scholarships', [
            'title' => 'Test Scholarship',
            'description' => 'This is a test scholarship description',
            'max_amount' => 5000.00,
            'deadline' => now()->addMonths(3)->format('Y-m-d'),
            'status' => 'active'
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'data' => ['id', 'title', 'description', 'max_amount', 'deadline', 'status']
                ]);

        $this->assertDatabaseHas('scholarships', [
            'title' => 'Test Scholarship',
            'status' => 'active'
        ]);
    }

    /** @test */
    public function non_admin_cannot_create_scholarship()
    {
        $user = User::factory()->create(['role' => 'student']);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/scholarships', [
            'title' => 'Test Scholarship',
            'description' => 'This is a test scholarship description',
            'max_amount' => 5000.00,
            'deadline' => now()->addMonths(3)->format('Y-m-d'),
            'status' => 'active'
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_update_application_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'student']);
        $scholarship = Scholarship::factory()->create();
        $application = Application::factory()->create([
            'student_id' => $user->id,
            'scholarship_id' => $scholarship->id,
            'status' => 'pending'
        ]);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/applications/{$application->id}/review", [
            'status' => 'approved',
            'notes' => 'Application approved'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'data' => ['id', 'status']
                ]);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'approved'
        ]);
    }

    /** @test */
    public function user_can_view_own_profile()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/profile');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => ['id', 'name', 'email', 'role', 'status']
                ]);
    }

    /** @test */
    public function user_can_update_own_profile()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/profile', [
            'name' => 'Updated Name',
            'email' => 'updated@example.com'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'data' => ['id', 'name', 'email']
                ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com'
        ]);
    }

    /** @test */
    public function user_can_logout()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/logout');

        $response->assertStatus(200)
                ->assertJson(['message' => 'Logged out successfully']);
    }

    /** @test */
    public function application_requires_minimum_motivation_length()
    {
        $user = User::factory()->create(['role' => 'student']);
        $scholarship = Scholarship::factory()->create(['status' => 'active']);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/applications', [
            'scholarship_id' => $scholarship->id,
            'motivation' => 'Too short',
            'requested_amount' => 1000.00
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['motivation']);
    }

    /** @test */
    public function application_requires_valid_scholarship()
    {
        $user = User::factory()->create(['role' => 'student']);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/applications', [
            'scholarship_id' => 99999,
            'motivation' => 'This is a test motivation statement that is long enough to meet the minimum requirement of 100 characters.',
            'requested_amount' => 1000.00
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['scholarship_id']);
    }

    /** @test */
    public function user_cannot_apply_twice_for_same_scholarship()
    {
        $user = User::factory()->create(['role' => 'student']);
        $scholarship = Scholarship::factory()->create(['status' => 'active']);

        // Create first application
        Application::factory()->create([
            'student_id' => $user->id,
            'scholarship_id' => $scholarship->id
        ]);

        Sanctum::actingAs($user);

        // Try to apply again
        $response = $this->postJson('/api/applications', [
            'scholarship_id' => $scholarship->id,
            'motivation' => 'This is a test motivation statement that is long enough to meet the minimum requirement of 100 characters.',
            'requested_amount' => 1000.00
        ]);

        $response->assertStatus(422)
                ->assertJson(['message' => 'Error submitting application']);
    }

    /** @test */
    public function admin_can_view_all_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(3)->create();

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => ['id', 'name', 'email', 'role', 'status']
                    ],
                    'meta' => ['current_page', 'last_page', 'per_page', 'total']
                ]);
    }

    /** @test */
    public function non_admin_cannot_view_all_users()
    {
        $user = User::factory()->create(['role' => 'student']);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/users');

        $response->assertStatus(403);
    }
} 