<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function sendCode(Request $request)
    {
        $phone = $request->validate(['phone' => ['required', 'digits:10', 'starts_with:09']])['phone'];

        // الانتظار قبل فحص الرقم، حتى ما ينكشف إذا كان مسجّلاً
        Otp::cooldown('password', $phone);

        if (User::where('phone', $phone)->exists()) {
            try {
                Otp::send('password', $phone);
            } catch (\RuntimeException $e) {
                report($e);
            }
        }

        // نفس الرد سواء الرقم موجود أو لا
        return response()->json(['message' => 'If the number is registered, a code has been sent']);
    }

    public function verifyCode(Request $request)
    {
        $this->check($request);

        return response()->json(['message' => 'Code is valid']);
    }

    public function reset(Request $request)
    {
        $request->validate(['password' => ['required', 'string', 'min:8', 'confirmed']]);
        $phone = $this->check($request);

        $user = User::where('phone', $phone)->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);
        $user->tokens()->delete();
        Otp::forget('password', $phone);

        return response()->json(['message' => 'Password updated']);
    }

    private function check(Request $request): string
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'code'  => ['required', 'digits:6'],
        ]);
        Otp::check('password', $data['phone'], $data['code']);

        return $data['phone'];
    }
}
