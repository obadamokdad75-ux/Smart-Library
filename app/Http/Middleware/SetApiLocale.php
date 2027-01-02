<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SetApiLocale
{
    // العربي هو الافتراضي، و Accept-Language: en بيرجّع الإنكليزي
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale($request->getPreferredLanguage(['ar', 'en']) ?? 'ar');

        $response = $next($request);

        if ($response instanceof JsonResponse && $response->isClientError()) {
            $data = $response->getData();

            if (isset($data->message)) {
                $message = $data->message;

                if ($response->getStatusCode() === 404 && str_starts_with($message, 'No query results')) {
                    $message = 'Not found';
                } elseif ($response->getStatusCode() === 403 && $message === '') {
                    $message = 'This action is unauthorized.';
                }

                $data->message = __($message);
                $response->setData($data);
            }
        }

        return $response;
    }
}
