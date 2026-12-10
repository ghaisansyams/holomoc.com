<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/** English is the default. A visitor can switch to Indonesian; the choice is remembered in the session and a cookie. */
class SetLocale
{
    public const LOCALES = ['en' => 'English', 'id' => 'Bahasa Indonesia'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale') ?? $request->cookie('locale');
        if (!is_string($locale) || !array_key_exists($locale, self::LOCALES)) {
            $locale = 'en';
        }

        // The admin is English only so that stored English values are never replaced by translations while editing.
        if ($request->is('admin') || $request->is('admin/*')) {
            $locale = 'en';
        }

        // With automatic translation the server always renders the one English source; the browser translates it.
        if (config('holomoc.auto_translate')) {
            $locale = 'en';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
