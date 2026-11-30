<?php

namespace App\Http\Middleware;

use App\Services\UserActivityService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    /**
     * Record meaningful user page visits and actions without logging noisy polling endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!Auth::check()) {
            return $response;
        }

        $path = ltrim($request->path(), '/');

        // Skip noisy background polling, autosave, and asset requests
        $skipPatterns = [
            'ujian/autosave',
            'ujian/tick',
            'status',
            'ping-groq',
            'step',
            'livewire/',
            '_debugbar',
            'api/sub-categories',
        ];

        foreach ($skipPatterns as $pat) {
            if (str_contains($path, $pat)) {
                return $response;
            }
        }

        if ($request->expectsJson() && $request->isMethod('GET')) {
            return $response;
        }

        $routeName = (string) ($request->route()?->getName() ?? $path);
        [$eventType, $description] = $this->describeActivity($request->method(), $path, $routeName);

        if ($description !== null) {
            UserActivityService::log(Auth::user(), $eventType, $description, ['route' => $routeName], $request);
        }

        return $response;
    }

    protected function describeActivity(string $method, string $path, string $routeName): array
    {
        if (str_contains($path, 'ujian/mulai') || str_contains($routeName, 'ujian.start')) {
            return ['exam_start', 'Memulai sesi ujian CAT (' . $path . ')'];
        }
        if (str_contains($path, 'ujian/selesai') || str_contains($routeName, 'ujian.finish')) {
            return ['exam_finish', 'Menyelesaikan & mengumpulkan ujian (' . $path . ')'];
        }
        if (str_contains($path, 'ujian/hasil') || str_contains($routeName, 'ujian.hasil')) {
            return ['page_visit', 'Melihat hasil & pembahasan ujian (' . $path . ')'];
        }
        if (str_contains($path, 'ujian/running') || str_contains($routeName, 'ujian.running')) {
            return ['page_visit', 'Membuka ruang ujian aktif (' . $path . ')'];
        }
        if (str_contains($path, 'leaderboard')) {
            return ['page_visit', 'Membuka halaman Klasemen / Leaderboard'];
        }
        if (str_contains($path, 'ranking')) {
            return ['page_visit', 'Membuka halaman Ranking Nasional'];
        }
        if (str_contains($path, 'analysis')) {
            return ['page_visit', 'Membuka Analisis Belajar'];
        }
        if (str_contains($path, 'bookmark')) {
            return ['page_visit', 'Membuka Soal Favorit / Bookmark'];
        }
        if ($path === 'dashboard' || $path === '') {
            return ['page_visit', 'Membuka Dashboard Utama'];
        }
        if (str_starts_with($path, 'admin/')) {
            if ($method === 'GET') {
                return ['page_visit', 'Mengakses halaman admin: /' . $path];
            }
            return ['admin_action', "Melakukan aksi {$method} pada /{$path}"];
        }
        if ($method !== 'GET') {
            return ['user_action', "Mengirim data ({$method}) ke /{$path}"];
        }

        return ['page_visit', 'Mengunjungi /' . $path];
    }
}
