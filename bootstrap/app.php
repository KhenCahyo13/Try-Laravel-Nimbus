<?php

use Illuminate\Database\QueryException;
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
    })
    ->create();
