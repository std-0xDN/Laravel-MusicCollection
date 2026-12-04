<?php

namespace App\Providers;

use App\Models\Playlist;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            if ($user->isAdmin()) {
                return true;
            }
            return null;
        });

        Gate::define('admin', fn (User $user) => $user->isAdmin());

        Gate::define('manage-playlist', function (User $user, Playlist $playlist) {
            return $playlist->user_id === $user->id;
        });

        if (isset($_SERVER['CODESPACE_NAME']) || env('CODESPACE_NAME') || str_contains(env('APP_URL'), 'github.dev')){
            URL::forceScheme('https');
            URL::forceRootUrl(env('APP_URL'));
            Config::set('app.url', env('APP_URL'));
        }
    }
}
