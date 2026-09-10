<?php

declare(strict_types=1);

namespace App\Providers;

use App\Infrastructure\Contracts\CalendarProviderInterface;
use App\Infrastructure\Contracts\GitHubProviderInterface;
use App\Infrastructure\Contracts\SocialProviderInterface;
use App\Infrastructure\Contracts\TestingMockProviderInterface;
use App\Infrastructure\Contracts\WeatherProviderInterface;
use App\Modules\Announcement\Models\Announcement;
use App\Modules\Announcement\Policies\AnnouncementPolicy;
use App\Modules\Event\Models\Event;
use App\Modules\Event\Policies\EventPolicy;
use App\Modules\Integration\Services\GitHubService;
use App\Modules\Integration\Services\GoogleCalendarService;
use App\Modules\Integration\Services\JsonPlaceholderService;
use App\Modules\Integration\Services\OpenMeteoService;
use App\Modules\Integration\Services\XService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(WeatherProviderInterface::class, OpenMeteoService::class);
        $this->app->singleton(GitHubProviderInterface::class, GitHubService::class);
        $this->app->singleton(SocialProviderInterface::class, XService::class);
        $this->app->singleton(CalendarProviderInterface::class, GoogleCalendarService::class);
        $this->app->singleton(TestingMockProviderInterface::class, JsonPlaceholderService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
    }
}
