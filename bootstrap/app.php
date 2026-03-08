<?php

use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . "/../routes/web.php",
        commands: __DIR__ . "/../routes/console.php",
        health: "/up",
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Not Found Endpoints
        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Endpoint not found",
                ],
                404,
            );
        });

        // Unsupported HTTP Method
        $exceptions->renderable(function (MethodNotAllowedHttpException $e, Request $request) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "HTTP Method not allowed",
                ],
                405,
            );
        });

        // Validation errors (avoid redirects)
        $exceptions->renderable(function (ValidationException $e, Request $request) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Validation failed",
                    "errors" => $e->errors(),
                ],
                422,
            );
        });

        // Database errors: shorten message in non-debug
        $exceptions->renderable(function (QueryException $e, Request $request) {
            $debug = (bool) config("app.debug");

            return response()->json(
                [
                    "success" => false,
                    "message" => $debug ? $e->getMessage() : "Database error",
                ],
                500,
            );
        });

        // Model not found (findOrFail, etc)
        $exceptions->renderable(function (ModelNotFoundException $e, Request $request) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Data not found",
                ],
                404,
            );
        });

        // Fallback custom error handler (including throw new Exception)
        $exceptions->renderable(function (\Throwable $e, Request $request) {
            $debug = (bool) config("app.debug");

            return response()->json(
                [
                    "success" => false,
                    "message" => $debug ? $e->getMessage() : "Internal server error",
                ],
                500,
            );
        });
    })
    ->create();
