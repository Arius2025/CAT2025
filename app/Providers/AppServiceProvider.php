<?php

namespace App\Providers;

use App\Services\UserActivityService;
use App\Support\ExamDashboardSupport;
use App\Support\ThemeManifest;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        Paginator::defaultView('vendor.pagination.apple');

        Event::listen(Login::class, function (Login $event) {
            UserActivityService::log($event->user, 'login', 'Berhasil login ke sistem CAT');
        });

        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                UserActivityService::log($event->user, 'logout', 'Keluar (logout) dari sistem');
            }
        });

        View::composer(['layouts.app', 'auth.profile'], function ($view) {
            $user = Auth::user();
            $themes = ThemeManifest::all();
            $cookieTheme = isset($_COOKIE['cat_theme']) ? trim((string) $_COOKIE['cat_theme']) : '';
            $normalizedCookieTheme = $cookieTheme !== '' ? ThemeManifest::normalizeSlug($cookieTheme) : '';
            $activeThemeSlug = ($cookieTheme !== '' && array_key_exists($normalizedCookieTheme, $themes))
                ? $normalizedCookieTheme
                : ThemeManifest::normalizeSlug($user?->theme ?? null);

            $view->with([
                'themeRegistry' => $themes,
                'activeThemeSlug' => $activeThemeSlug,
                'themeEngineCss' => asset('themes/engine.css'),
            ]);

            if ($user) {
                $view->with(ExamDashboardSupport::startExamData($user));
            }
        });
    }
}
