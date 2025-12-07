<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidateSessionFingerprint
{
    public function handle(Request $request, Closure $next)
    {
        // Пропускаем авторизованных пользователей
        if (Auth::check()) {
            return $next($request);
        }

        // Создаём fingerprint БЕЗ деления IP
        $fingerprint = md5($request->userAgent() . $request->ip());

        // Первый запрос - сохраняем fingerprint
        if (!session()->has('fingerprint')) {
            session(['fingerprint' => $fingerprint]);
            return $next($request);
        }

        // Проверяем fingerprint
        if (session('fingerprint') !== $fingerprint) {
            session()->invalidate();

            return response()->json([
                                        'success' => false,
                                        'message' => 'Ошибка валидации сессии'
                                    ], 403);
        }

        return $next($request);
    }
}
