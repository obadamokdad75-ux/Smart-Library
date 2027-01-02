<?php

namespace App\Services;

use App\Models\TelegramChat;
use Illuminate\Support\Facades\Http;

class Telegram
{
    public static function call(string $method, array $data = [], int $timeout = 10): array
    {
        $token = config('services.telegram.bot_token');

        try {
            return Http::timeout($timeout)
                ->post("https://api.telegram.org/bot$token/$method", $data)
                ->throw()
                ->json('result') ?? [];
        } catch (\Throwable $e) {
            // رسالة الخطأ ممكن يكون فيها الـ token، فمنخفيه
            $message = $token ? str_replace($token, '***', $e->getMessage()) : $e->getMessage();

            throw new \RuntimeException($message);
        }
    }

    // +963912345678 => 0912345678
    public static function localPhone(string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone);
        $digits = preg_replace('/^(00)?963/', '0', $digits);

        return preg_match('/^09\d{8}$/', $digits) ? $digits : null;
    }

    public static function handle(array $update): void
    {
        $message = $update['message'] ?? null;

        if (! $message || ($message['chat']['type'] ?? '') !== 'private') {
            return;
        }

        $chatId = (string) $message['chat']['id'];
        $contact = $message['contact'] ?? null;

        if (! $contact) {
            self::call('sendMessage', [
                'chat_id' => $chatId,
                'text' => 'أهلاً بك في Smart Library. اضغط الزر لمشاركة رقمك.',
                'reply_markup' => [
                    'keyboard' => [[['text' => 'مشاركة رقمي', 'request_contact' => true]]],
                    'resize_keyboard' => true,
                    'one_time_keyboard' => true,
                ],
            ]);

            return;
        }

        // لازم يكون رقم المرسل نفسه، مو جهة اتصال لشخص تاني
        $own = ($contact['user_id'] ?? null) === ($message['from']['id'] ?? false);
        $phone = $own ? self::localPhone($contact['phone_number'] ?? '') : null;

        if (! $phone) {
            self::call('sendMessage', [
                'chat_id' => $chatId,
                'text' => 'شارك رقمك السوري أنت من خلال الزر.',
            ]);

            return;
        }

        TelegramChat::where('chat_id', $chatId)->where('phone', '!=', $phone)->delete();
        TelegramChat::updateOrCreate(['phone' => $phone], ['chat_id' => $chatId]);

        self::call('sendMessage', [
            'chat_id' => $chatId,
            'text' => "تم ربط الرقم $phone. ارجع إلى التطبيق.",
            'reply_markup' => ['remove_keyboard' => true],
        ]);
    }
}
