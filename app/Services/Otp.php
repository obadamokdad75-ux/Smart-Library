<?php

namespace App\Services;

use App\Models\TelegramChat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class Otp
{
    // كود واحد كل 60 ثانية لكل رقم
    public static function cooldown(string $purpose, string $phone): void
    {
        abort_unless(Cache::add("otp-wait:$purpose:$phone", true, 60), 429, 'Please wait a minute before requesting a new code');
    }

    public static function send(string $purpose, string $phone, ?string $email = null): void
    {
        $code = (string) random_int(100000, 999999);
        $expires = now()->addMinutes(10);
        Cache::put("otp:$purpose:$phone", ['hash' => Hash::make($code), 'attempts' => 0, 'expires' => $expires, 'email' => $email], $expires);

        $text = "رمز التحقق في Smart Library: $code\nصالح لمدة 10 دقائق. لا تشاركه مع أحد.";

        if ($email) {
            try {
                Mail::raw($text, fn ($message) => $message->to($email)->subject('Smart Library'));
            } catch (\Throwable $e) {
                throw new \RuntimeException('Mail failed: ' . $e->getMessage());
            }

            return;
        }

        if (config('otp.driver') === 'telegram') {
            $chat = TelegramChat::where('phone', $phone)->first();

            if (! $chat) {
                throw new \RuntimeException('No Telegram chat for this number');
            }

            Telegram::call('sendMessage', ['chat_id' => $chat->chat_id, 'text' => $text]);

            return;
        }

        if (config('otp.driver') === 'textbee') {
            try {
                Http::timeout(8)
                    ->withHeaders(['x-api-key' => config('otp.textbee_key')])
                    ->post('https://api.textbee.dev/api/v1/gateway/send-sms', [
                        'recipients' => ['+963' . substr($phone, 1)],
                        'message' => "Smart Library code: $code",
                    ])->throw();
            } catch (\Throwable $e) {
                throw new \RuntimeException('SMS failed: ' . $e->getMessage());
            }

            return;
        }

        // للتطوير فقط: الكود بينكتب بملف storage/logs
        if (! app()->environment('local')) {
            throw new \RuntimeException('No OTP driver configured');
        }

        Log::info("OTP code for $phone ($purpose): $code");
    }

    // الإيميل اللي انبعت عليه الكود، حتى ما يتسجّل غيره
    public static function email(string $purpose, string $phone): ?string
    {
        return Cache::get("otp:$purpose:$phone")['email'] ?? null;
    }

    public static function check(string $purpose, string $phone, string $code): void
    {
        $key = "otp:$purpose:$phone";
        $record = Cache::get($key);

        if ($record && $record['attempts'] < 5 && Hash::check($code, $record['hash'])) {
            return;
        }

        if ($record) {
            $record['attempts']++;
            Cache::put($key, $record, $record['expires']);
        }

        throw ValidationException::withMessages(['code' => __('Invalid or expired code')]);
    }

    public static function forget(string $purpose, string $phone): void
    {
        Cache::forget("otp:$purpose:$phone");
    }
}
