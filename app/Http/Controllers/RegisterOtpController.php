<?php

namespace App\Http\Controllers;

use App\Services\Otp;
use Illuminate\Http\Request;

class RegisterOtpController extends Controller
{
    public function send(Request $request)
    {
        $phone = $request->validate(['phone' => ['required', 'digits:10', 'starts_with:09', 'unique:users,phone']])['phone'];
        $code = Otp::send('register', $phone);

        return response()->json(['message' => 'Code sent'] + ($code ? ['notification' => "Smart Library code: $code", 'code' => $code] : []));
    }

    public function verify(Request $request)
    {
        $data = $request->validate(['phone' => ['required', 'string'], 'code' => ['required', 'digits:6']]);
        Otp::check('register', $data['phone'], $data['code']);

        return response()->json(['message' => 'Code is valid']);
    }
}
