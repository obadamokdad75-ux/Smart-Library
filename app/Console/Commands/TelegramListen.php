<?php

namespace App\Console\Commands;

use App\Services\Telegram;
use Illuminate\Console\Command;

class TelegramListen extends Command
{
    protected $signature = 'telegram:listen';

    protected $description = 'Receive Telegram bot messages (long polling)';

    public function handle(): int
    {
        if (! config('services.telegram.bot_token')) {
            $this->error('TELEGRAM_BOT_TOKEN is missing in .env');

            return self::FAILURE;
        }

        $this->info('Listening... press Ctrl+C to stop.');
        $offset = 0;

        while (true) {
            try {
                foreach (Telegram::call('getUpdates', ['offset' => $offset, 'timeout' => 25], 35) as $update) {
                    $offset = $update['update_id'] + 1;
                    Telegram::handle($update);
                    $this->line('Update handled');
                }
            } catch (\Throwable $e) {
                $this->error($e->getMessage());
                sleep(3);
            }
        }
    }
}
