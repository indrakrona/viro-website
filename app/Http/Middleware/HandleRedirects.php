<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;

/** Applies redirects managed in the CMS (exact paths or regex with $1 captures). */
class HandleRedirects
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->isMethod('GET') || $request->is('admin*', 'livewire*', 'storage/*', 'build/*')) {
            return $next($request);
        }
        try {
            $path = '/'.ltrim($request->path(), '/');
            foreach (Redirect::active() as $r) {
                $target = null;
                if ($r->is_regex) {
                    $pattern = '#'.str_replace('#', '\#', $r->from_path).'#';
                    if (@preg_match($pattern, $path)) {
                        $target = preg_replace($pattern, $r->to_url, $path);
                    }
                } elseif (rtrim($r->from_path, '/') === rtrim($path, '/')) {
                    $target = $r->to_url;
                }
                if ($target) {
                    Redirect::whereKey($r->id)->update(['hits' => \DB::raw('hits + 1'), 'last_hit_at' => now()]);
                    if ((int) $r->status_code === 410) {
                        abort(410);
                    }
                    return redirect($target, (int) $r->status_code ?: 301);
                }
            }
        } catch (\Illuminate\Database\QueryException) {
            // tables not migrated yet
        }
        return $next($request);
    }
}
