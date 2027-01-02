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

        // بينكتب فوق أي قيمة بعتها التطبيق
        $request->merge(['verified_email' => Otp::email('register', $data['phone'])]);

        $response = $next($request);

        if ($response->isSuccessful()) {
            Otp::forget('register', $data['phone']);
        }

        return $response;
    }
}
