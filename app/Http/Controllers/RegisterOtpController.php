<?php

namespace App\Http\Controllers;

use App\Models\TelegramChat;
use App\Services\Otp;
use Illuminate\Http\Request;

class RegisterOtpController extends Controller
{
    public function send(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        $data = $request->validate([
            'phone' => ['required', 'digits:10', 'starts_with:09', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
        ]);
        $phone = $data['phone'];
        $email = $data['email'] ?? null;

        if (! $email && config('otp.driver') === 'telegram' && ! TelegramChat::where('phone', $phone)->exists()) {
            return response()->json([
                'message' => 'Open the Telegram bot and share your number first',
                'telegram_url' => config('services.telegram.bot_url'),
            ], 422);
        }

        Otp::cooldown('register', $phone);

        try {
            Otp::send('register', $phone, $email);
        } catch (\RuntimeException $e) {
            report($e);

            return response()->json(['message' => 'Could not send the code, try again later'], 503);
        }

        return response()->json(['message' => 'Code sent']);
    }

    public function verify(Request $request)
    {
        $data = $request->validate(['phone' => ['required', 'string'], 'code' => ['required', 'digits:6']]);
        Otp::check('register', $data['phone'], $data['code']);

        return response()->json(['message' => 'Code is valid']);
    }
}
