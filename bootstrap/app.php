<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['locale' => \App\Http\Middleware\SetLocale::class]);
        $middleware->web(prepend: [\App\Http\Middleware\HandleRedirects::class]);
        $middleware->validateCsrfTokens(except: ['payments/midtrans/notify']);
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if ($request->is('admin*', 'livewire*')) {
                return null;
            }
            // 404 monitor: log missing URLs so editors can create redirects from the CMS
            try {
                if (! $request->is('build/*', '*.map', 'favicon.ico', '.well-known/*', 'storage/*')) {
                    $log = \App\Models\NotFoundLog::firstOrNew(['path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 250)]);
                    $log->hits = $log->exists ? $log->hits + 1 : 1;
                    $log->referer = mb_substr((string) $request->headers->get('referer'), 0, 250) ?: $log->referer;
                    $log->last_seen_at = now();
                    $log->is_resolved = false;
                    $log->save();
                }
            } catch (\Throwable) {
            }
            $seg = $request->segment(1);
            app()->setLocale($seg === 'id' ? 'id' : 'en');
            app(\App\Support\Seo\Seo::class)->set(['title' => __('site.not_found_title'), 'noindex' => true]);
            return response()->view('site.404', [], 404);
        });
    })->create();
