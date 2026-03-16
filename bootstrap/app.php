<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function ($request, $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // Agregamos \Throwable antes de $e
        $exceptions->render(function (\Throwable $e, $request) {
            
            if ($e instanceof \Illuminate\Database\QueryException) {
                return response()->json([
                    'message' => 'Error de base de datos',
                    'error' => config('app.debug') ? $e->getMessage() : 'Error interno'
                ], 500);
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return response()->json(['message' => 'Recurso no encontrado'], 404);
            }

            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return response()->json(['message' => 'No autenticado'], 401);
            }
            
            // Es buena práctica dejar que Laravel maneje otras excepciones o retornar algo por defecto
            return null; 
        });
    })->create();
