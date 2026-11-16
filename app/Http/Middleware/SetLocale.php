<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('app_locale');

        if (! $locale && Auth::check()) {
            $prefJson = SystemSetting::get('user_pref_'.Auth::id());
            if ($prefJson) {
                $prefs = json_decode($prefJson, true);
                $locale = $prefs['language'] ?? 'id';
                session(['app_locale' => $locale, 'user_preferences' => $prefs]);
            }
        }

        $locale = in_array($locale, ['id', 'en', 'ja']) ? $locale : 'id';
        App::setLocale($locale);

        return $next($request);
    }
}
