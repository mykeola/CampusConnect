<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Announcement\Models\Announcement;
use App\Modules\Event\Models\Event;
use App\Modules\Integration\Models\ApiIntegration;
use App\Modules\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Admin, Staff, Students)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'staff@example.test'],
            [
                'name' => 'Dr. Jane Smith (Dean of Students)',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );

        $student1 = User::firstOrCreate(
            ['email' => 'student@example.test'],
            [
                'name' => 'Alex Johnson',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $student2 = User::firstOrCreate(
            ['email' => 'student2@example.test'],
            [
                'name' => 'Maria Garcia',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        // 2. Seed Events
        $events = [
            [
                'title' => 'Annual Campus Hackathon & Tech Expo 2026',
                'description' => 'A 48-hour collaborative engineering hackathon bringing together students to solve campus communication challenges.',
                'location' => 'Main Engineering Complex, Hall B',
                'starts_at' => now()->addDays(2)->setHour(9)->setMinute(0),
                'ends_at' => now()->addDays(4)->setHour(18)->setMinute(0),
                'created_by' => $staff->id,
            ],
            [
                'title' => 'Spring Career & Internship Fair',
                'description' => 'Meet with over 50 top technology and networking recruiters looking for graduate and undergraduate candidates.',
                'location' => 'University Sports Complex Arena',
                'starts_at' => now()->addDays(5)->setHour(10)->setMinute(0),
                'ends_at' => now()->addDays(5)->setHour(16)->setMinute(0),
                'created_by' => $staff->id,
            ],
            [
                'title' => 'Distinguished Guest Lecture: Modern Distributed Systems',
                'description' => 'A keynote session exploring RESTful architectures, API Gateways, and high-performance microservices.',
                'location' => 'Faculty of Computing Auditorium',
                'starts_at' => now()->addDays(8)->setHour(14)->setMinute(0),
                'ends_at' => now()->addDays(8)->setHour(16)->setMinute(30),
                'created_by' => $admin->id,
            ],
            [
                'title' => 'University Convocation and Honors Ceremony',
                'description' => 'Annual degree conferral ceremony celebrating the graduating class of 2026.',
                'location' => 'Campus Great Hall',
                'starts_at' => now()->addDays(15)->setHour(9)->setMinute(0),
                'ends_at' => now()->addDays(15)->setHour(13)->setMinute(0),
                'created_by' => $admin->id,
            ],
        ];

        foreach ($events as $eventData) {
            Event::firstOrCreate(
                ['title' => $eventData['title']],
                $eventData
            );
        }

        // 3. Seed Announcements
        $announcements = [
            [
                'title' => 'Official Release: Revised 2026 Semester Schedule',
                'content' => 'The Academic Affairs Directorate has officially ratified the updated 2026 semester timetable and exam periods. All students are advised to check their faculty portals.',
                'published_at' => now()->subDays(1),
                'created_by' => $admin->id,
            ],
            [
                'title' => 'High-Speed Campus Wi-Fi Mesh Network Upgrade',
                'content' => 'Information Services has completed the core router migration. Gigabit wireless roaming is now available in all lecture theatres, libraries, and student dormitories.',
                'published_at' => now()->subHours(12),
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Extended Main Library Hours for Midterm Week',
                'content' => 'To support intensive research and exam prep, the central university library will remain open 24 hours daily through Sunday.',
                'published_at' => now()->subHours(4),
                'created_by' => $staff->id,
            ],
            [
                'title' => 'CampusConnect API Gateway Beta Testing Registration',
                'content' => 'Student developers are invited to submit token requests and build companion applications using the new RESTful CampusConnect endpoints.',
                'published_at' => now()->subHours(1),
                'created_by' => $staff->id,
            ],
        ];

        foreach ($announcements as $announcementData) {
            Announcement::firstOrCreate(
                ['title' => $announcementData['title']],
                $announcementData
            );
        }

        // 4. Seed API Integration Metadata
        $integrations = [
            [
                'provider' => 'github',
                'name' => 'GitHub REST API (v3)',
                'status' => 'available',
                'last_synced_at' => now(),
            ],
            [
                'provider' => 'open_meteo',
                'name' => 'Open-Meteo Weather Forecast API',
                'status' => 'available',
                'last_synced_at' => now(),
            ],
            [
                'provider' => 'jsonplaceholder',
                'name' => 'JSONPlaceholder Educational Testing API',
                'status' => 'available',
                'last_synced_at' => now(),
            ],
            [
                'provider' => 'x',
                'name' => 'X (Twitter) v2 REST API',
                'status' => 'not_configured',
                'last_synced_at' => null,
            ],
            [
                'provider' => 'google_calendar',
                'name' => 'Google Calendar OAuth 2.0 API',
                'status' => 'not_configured',
                'last_synced_at' => null,
            ],
        ];

        foreach ($integrations as $integration) {
            ApiIntegration::updateOrCreate(
                ['provider' => $integration['provider']],
                $integration
            );
        }
    }
}
