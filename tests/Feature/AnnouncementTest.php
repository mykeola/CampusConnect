<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Announcement\Models\Announcement;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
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

        $this->staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@test.com',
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

    public function test_anyone_can_list_announcements(): void
    {
        Announcement::create([
            'title' => 'Semester Update',
            'content' => 'Classes resume on Monday.',
            'published_at' => now(),
            'created_by' => $this->staff->id,
        ]);

        $response = $this->getJson('/api/v1/announcements');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'title', 'content', 'published_at'],
                ],
            ]);
    }

    public function test_student_cannot_create_announcement(): void
    {
        $token = $this->student->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/announcements', [
                'title' => 'Student Protest',
                'content' => 'Free coffee demand.',
            ]);

        $response->assertStatus(403);
    }

    public function test_staff_can_create_announcement(): void
    {
        $token = $this->staff->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/announcements', [
                'title' => 'Library Hours Extended',
                'content' => 'Open 24/7 during finals week.',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Library Hours Extended');

        $this->assertDatabaseHas('announcements', [
            'title' => 'Library Hours Extended',
            'created_by' => $this->staff->id,
        ]);
    }

    public function test_admin_can_delete_announcement(): void
    {
        $announcement = Announcement::create([
            'title' => 'Temporary Notice',
            'content' => 'Will be taken down.',
            'published_at' => now(),
            'created_by' => $this->staff->id,
        ]);

        $adminToken = $this->admin->createToken('token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/v1/announcements/{$announcement->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }
}
