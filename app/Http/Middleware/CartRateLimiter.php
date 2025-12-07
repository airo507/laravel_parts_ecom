<?php

namespace App\Http\Middleware;

use App\Models\CartItem;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartRateLimiter
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();
        $sessionId = session()->getId();

        // Проверка: сколько разных корзин с этого IP за последний час
        $recentSessions = CartItem::whereNull('user_id')
            ->where('created_at', '>', Carbon::now()->subHour())
            ->distinct('session_id')
            ->pluck('session_id')
            ->count();

        if ($recentSessions > 5) {
            Log::warning('Suspicious guest cart activity', [
                'ip' => $ip,
                'session_id' => $sessionId,
                'sessions_count' => $recentSessions
            ]);

            return response()->json([
                                        'success' => false,
                                        'message' => 'Слишком много запросов. Попробуйте позже.'
                                    ], 429);
        }

        return $next($request);
    }
}
