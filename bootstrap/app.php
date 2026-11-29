<?php

use App\Exceptions\PartyHasCashTransactionsException;
use App\Helpers\ApiValidationMessages;
use App\Helpers\ResponseHelper;
use App\Http\Middleware\DataValidation;
use App\Http\Middleware\UserAccessibility;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(
            fn (Request $request): ?string => $request->is('api/*') ? null : route('login')
        );

        $middleware->api(append: [DataValidation::class]);
        $middleware->prependToPriorityList(SubstituteBindings::class, UserAccessibility::class);
        $middleware->appendToPriorityList(ThrottleRequests::class, DataValidation::class);
        $middleware->alias(['admin.access' => UserAccessibility::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $exception): bool => $request->is('api', 'api/*') || $request->expectsJson()
        );

        $exceptions->render(function (Throwable $exception, Request $request) {
            if (! $request->is('api', 'api/*') || $exception instanceof HttpResponseException) {
                return null;
            }

            if ($exception instanceof ValidationException) {
                return ResponseHelper::error(
                    ResponseHelper::message('api.validation_failed'),
                    (object) ApiValidationMessages::forException($exception),
                    $exception->status,
                );
            }

            if ($exception instanceof PartyHasCashTransactionsException) {
                return ResponseHelper::error(
                    ResponseHelper::message('business.party_has_cash_transactions'),
                    (object) ['code' => 'PARTY_HAS_CASH_TRANSACTIONS'],
                    409,
                );
            }

            $status = match (true) {
                $exception instanceof AuthenticationException => 401,
                $exception instanceof UniqueConstraintViolationException => 409,
                $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
                default => 500,
            };

            if ($status >= 500) {
                return null;
            }

            [$key, $code] = match ($status) {
                400 => ['bad_request', 'BAD_REQUEST'],
                401 => ['authentication_required', 'UNAUTHENTICATED'],
                403 => ['access_denied', 'FORBIDDEN'],
                404 => ['not_found', 'NOT_FOUND'],
                405 => ['method_not_allowed', 'METHOD_NOT_ALLOWED'],
                409 => ['conflict', 'CONFLICT'],
                413 => ['payload_too_large', 'PAYLOAD_TOO_LARGE'],
                422 => ['validation_failed', 'VALIDATION_ERROR'],
                429 => ['too_many_requests', 'RATE_LIMIT_EXCEEDED'],
                default => ['http_error', 'HTTP_ERROR'],
            };

            $message = ResponseHelper::message('api.'.$key);
            $details = $status === 404 ? (object) $message : (object) ['code' => $code];
            $headers = $exception instanceof HttpExceptionInterface ? $exception->getHeaders() : [];

            return ResponseHelper::error($message, $details, $status)->withHeaders($headers);
        });
    })->create();
