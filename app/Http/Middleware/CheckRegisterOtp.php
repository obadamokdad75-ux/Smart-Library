<?php

namespace App\Http\Middleware;

use App\Services\Otp;
use Closure;
use Illuminate\Http\Request;

class CheckRegisterOtp
{
    public function handle(Request $request, Closure $next)
    {
        $data = $request->validate(['phone' => ['required', 'string'], 'code' => ['required', 'digits:6']]);
        Otp::check('register', $data['phone'], $data['code']);

        $response = $next($request);

        if ($response->isSuccessful()) {
            Otp::forget('register', $data['phone']);
        }

        return $response;
    }
}
