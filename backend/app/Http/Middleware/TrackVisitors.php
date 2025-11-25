<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TrackVisitors
{
    public function handle($request, Closure $next)
    {
        return $next($request);
    }

    public function terminate($request, $response)
    {
        $ip   = $request->ip();
        $date = now()->toDateString();

        // 10min delay pour le meme user
        Cache::add("visit:$ip:$date", true, now()->addMinutes(10));

        DB::table('visitor_logs')->updateOrInsert(
            ['ip' => $ip, 'date' => $date],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
}
