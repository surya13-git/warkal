<?php

namespace App\Providers;

use App\Models\OpeningHour;
use App\Services\StoreStatusService;
use App\Support\StoreProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(StoreProfile::class, fn (): StoreProfile => StoreProfile::fromSettings());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        DB::prohibitDestructiveCommands($this->app->isProduction());

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.public', 'pages.*', 'errors.*', 'errors::*'], function (\Illuminate\View\View $view): void {
            $view->with('profile', app(StoreProfile::class));
            $view->with('storeStatus', app(StoreStatusService::class)->current());
            $view->with('storeHours', OpeningHour::query()
                ->get()
                ->sortBy(fn (OpeningHour $hour): int => $hour->day_of_week === 0 ? 7 : $hour->day_of_week)
                ->values());
        });
    }
}
