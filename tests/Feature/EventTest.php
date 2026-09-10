<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Event\Models\Event;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class EventTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff1;
    private User $staff2;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->staff1 = User::create([
            'name' => 'Staff One',
            'email' => 'staff1@test.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        $this->staff2 = User::create([
            'name' => 'Staff Two',
            'email' => 'staff2@test.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        $this->student = User::create([
            'name' => 'Student User',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);
    }

    public function test_anyone_can_list_events(): void
    {
        Event::create([
            'title' => 'Campus Orientation',
            'location' => 'Auditorium',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(2),
            'created_by' => $this->staff1->id,
        ]);

        $response = $this->getJson('/api/v1/events');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'title', 'location', 'starts_at', 'ends_at'],
                ],
                'meta' => ['current_page', 'total'],
            ]);
    }

    public function test_student_cannot_create_event(): void
    {
        $token = $this->student->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/events', [
                'title' => 'Unauthorized Student Event',
                'starts_at' => now()->addDays(1)->toISOString(),
                'ends_at' => now()->addDays(2)->toISOString(),
            ]);

        $response->assertStatus(403);
    }

    public function test_staff_can_create_event(): void
    {
        $token = $this->staff1->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/events', [
                'title' => 'Tech Workshop',
                'description' => 'Hands-on API workshop.',
                'location' => 'Lab 4',
                'starts_at' => now()->addDays(3)->toISOString(),
                'ends_at' => now()->addDays(3)->addHours(4)->toISOString(),
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'title' => 'Tech Workshop',
                    'location' => 'Lab 4',
                ],
            ]);

        $this->assertDatabaseHas('events', [
            'title' => 'Tech Workshop',
            'created_by' => $this->staff1->id,
        ]);
    }

    public function test_event_validation_fails_if_end_is_before_start(): void
    {
        $token = $this->staff1->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/events', [
                'title' => 'Invalid Event Timing',
                'starts_at' => now()->addDays(5)->toISOString(),
                'ends_at' => now()->addDays(4)->toISOString(),
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                ],
            ]);
    }

    public function test_staff_cannot_update_another_staff_event(): void
    {
        $event = Event::create([
            'title' => 'Staff 1 Event',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(2),
            'created_by' => $this->staff1->id,
        ]);

        $token2 = $this->staff2->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token2)
            ->patchJson("/api/v1/events/{$event->id}", [
                'title' => 'Hijacked Title',
            ]);

        $response->assertStatus(403);
    }

    public function test_staff_can_update_own_event(): void
    {
        $event = Event::create([
            'title' => 'Original Title',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(2),
            'created_by' => $this->staff1->id,
        ]);

        $token1 = $this->staff1->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token1)
            ->patchJson("/api/v1/events/{$event->id}", [
                'title' => 'Updated By Creator',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'Updated By Creator');
    }

    public function test_admin_can_update_and_delete_any_event(): void
    {
        $event = Event::create([
            'title' => 'To Be Admin Managed',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(2),
            'created_by' => $this->staff1->id,
        ]);

        $adminToken = $this->admin->createToken('token')->plainTextToken;

        // Admin update
        $updateResponse = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->patchJson("/api/v1/events/{$event->id}", [
                'title' => 'Admin Updated Title',
            ]);
        $updateResponse->assertStatus(200);

        // Admin delete
        $deleteResponse = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/v1/events/{$event->id}");
        $deleteResponse->assertStatus(200);

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}
