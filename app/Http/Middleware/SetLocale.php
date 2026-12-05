<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'en')
    {
        app()->setLocale(array_key_exists($locale, config('viro.locales')) ? $locale : 'en');
        \Carbon\Carbon::setLocale(app()->getLocale());
        return $next($request);
    }
}
