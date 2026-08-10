<?php

use App\Models\PageStructure;
use App\Services\DynamicBlockLoader;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Return JSON errors for API paths and for any request that asks for JSON
        // (e.g. the quote-form fetch), so validation comes back as 422, not a redirect.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Render the CMS-managed 404 page (identifier 'error-404') for missing
        // public GET pages, when one has been created. Admin/JSON fall through.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->isMethod('GET') && ! $request->is('admin/*') && ! $request->expectsJson()) {
                $page = PageStructure::where('is_active', true)->where('page_identifier', 'error-404')->first();

                if ($page) {
                    return response()->view('pages.show', [
                        'page' => $page,
                        'blocks' => app(DynamicBlockLoader::class)->render($page),
                    ], 404);
                }
            }
        });
    })->create();
