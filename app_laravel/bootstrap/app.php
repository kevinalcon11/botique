<?php

use App\Exceptions\ReglaNegocioException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport([
            ReglaNegocioException::class,
        ]);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $esApi = fn (Request $request): bool => $request->is('api/*') || $request->expectsJson();

        // Problem Details (RFC 7807) para violaciones de reglas SUA (RN-01..RN-05)
        $exceptions->render(function (ReglaNegocioException $e, Request $request) use ($esApi) {
            if (! $esApi($request)) {
                return null;
            }

            return response()->json([
                'type' => 'https://botica-san-rafael.local/errors/'.strtolower($e->codigoRegla),
                'title' => $e->titulo,
                'status' => $e->httpStatus,
                'detail' => $e->getMessage(),
                'instance' => $request->getRequestUri(),
                'code' => $e->codigoRegla,
            ], $e->httpStatus, ['Content-Type' => 'application/problem+json']);
        });

        // Problem Details (RFC 7807) para errores de validación (HTTP 422)
        $exceptions->render(function (ValidationException $e, Request $request) use ($esApi) {
            if (! $esApi($request)) {
                return null;
            }

            return response()->json([
                'type' => 'https://botica-san-rafael.local/errors/validacion',
                'title' => 'Error de validación',
                'status' => 422,
                'detail' => 'Uno o más campos no cumplen las reglas de validación.',
                'instance' => $request->getRequestUri(),
                'errors' => $e->errors(),
            ], 422, ['Content-Type' => 'application/problem+json']);
        });

        // Problem Details (RFC 7807) para recursos inexistentes (HTTP 404)
        $exceptions->render(function (NotFoundHttpException|ModelNotFoundException $e, Request $request) use ($esApi) {
            if (! $esApi($request)) {
                return null;
            }

            return response()->json([
                'type' => 'https://botica-san-rafael.local/errors/no-encontrado',
                'title' => 'Recurso no encontrado',
                'status' => 404,
                'detail' => 'El recurso solicitado no existe.',
                'instance' => $request->getRequestUri(),
            ], 404, ['Content-Type' => 'application/problem+json']);
        });
    })->create();
