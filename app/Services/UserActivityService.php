<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UserActivityService
{
    public static function log(?User $user, string $eventType, string $description, array $meta = [], ?Request $request = null): void
    {
        try {
            if (!Schema::hasTable('user_activity_logs')) {
                return;
            }

            $req = $request ?? request();
            $url = $req ? substr((string) $req->fullUrl(), 0, 500) : null;
            $ua = $req ? substr((string) ($req->userAgent() ?? ''), 0, 500) : null;

            UserActivityLog::create([
                'user_id' => $user?->id,
                'event_type' => substr($eventType, 0, 50),
                'description' => substr($description, 0, 255),
                'method' => $req ? substr((string) $req->method(), 0, 10) : null,
                'url' => $url,
                'ip_address' => $req?->ip(),
                'user_agent' => $ua,
                'meta' => empty($meta) ? null : $meta,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Never interrupt user request if audit logging fails
        }
    }
}
