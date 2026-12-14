<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * Uses the language the visitor picked with the English / Bahasa Melayu
 * switch (saved in a cookie), or the app's default language.
 */
class SetLocale
{
    public const COOKIE = 'locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie(self::COOKIE);

        if (in_array($locale, array_keys(config('wastewise.locales')), true)) {
            app()->setLocale($locale);
        }

        // Dates such as "3 hours ago" and month names follow the language too.
        Carbon::setLocale(app()->getLocale());

        return $next($request);
    }
}
