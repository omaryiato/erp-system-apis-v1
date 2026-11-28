<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DataValidation
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach ($request->except(['password', 'password_confirmation', 'current_password']) as $key => $value) {
            if (! is_string($value)) {
                continue;
            }

            if (preg_match('/<script\b[^>]*>(.*?)<\/script>|<iframe|<embed|<object/is', $value)) {
                return ResponseHelper::error(
                    ResponseHelper::message('api.invalid_data'),
                    (object) ['field' => $key],
                    400
                );
            }
        }

        return $next($request);
    }
}
