<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();
\Illuminate\Support\Facades\Artisan::command('reminders:send', function () {
    $items = \App\Models\Order_item::with('order', 'book')
        ->whereHas('order', fn ($q) => $q->whereIn('status', ['shipped', 'delivered']))
        ->get();

    foreach ($items as $item) {
        $days = (int) today()->diffInDays($item->return_date, false);

        \App\Models\Notification::firstOrCreate([
            'user_id'  => $item->order->user_id,
            'order_id' => $item->order_id,
            'title'    => 'تذكير بإرجاع: ' . $item->book->title,
            'message'  => $days >= 0 ? "الأيام المتبقية: $days" : 'انتهى موعد الإرجاع',
        ], ['is_read' => false]);
    }
});

\Illuminate\Support\Facades\Schedule::command('reminders:send')->daily();
