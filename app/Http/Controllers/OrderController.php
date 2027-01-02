<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'orders' => $request->user()->orders()->with('items.book')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_info'       => ['required', 'string'],
            'payment_info'        => ['nullable', 'string'],
            'payment_method'      => ['nullable', 'in:cash,wallet'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.book_id'     => ['required', 'integer', 'distinct', 'exists:books,id'],
            'items.*.quantity'    => ['required', 'integer', 'min:1'],
            'items.*.return_date' => ['required', 'date', 'after:today', 'before_or_equal:+30 days'],
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $order = $request->user()->orders()->create([
                'location_info' => $data['location_info'],
                'payment_info'  => $data['payment_info'] ?? '',
            ]);

            foreach ($data['items'] as $item) {
                $book = Book::findOrFail($item['book_id']);


                $reserved = Book::whereKey($book->id)
                    ->where('quantity', '>=', $item['quantity'])
                    ->decrement('quantity', $item['quantity']);

                abort_if(! $reserved, 422, __('Not enough quantity: :title', ['title' => $book->title]));

                $order->items()->create($item + ['unit_price' => $book->price]);
            }

            if (($data['payment_method'] ?? 'cash') === 'wallet') {
                $total = $order->items()->get()->sum(fn ($item) => $item->quantity * $item->unit_price);

                $paid = User::whereKey($request->user()->id)
                    ->where('wallet', '>=', $total)
                    ->decrement('wallet', $total);

                abort_if(! $paid, 422, 'Not enough wallet balance');

                $order->update(['payment_method' => 'wallet', 'payment_status' => 'paid']);
                \App\Models\WalletTransaction::record($request->user()->id, 'payment', -$total, $order->id);
            }

            foreach (User::where('role', 'admin')->get() as $admin) {
                $order->notifications()->create([
                    'user_id' => $admin->id,
                    'title'   => 'طلب استعارة جديد #' . $order->id,
                    'message' => 'من: ' . $request->user()->name,
                    'is_read' => false,
                ]);
            }

            return $order;
        });

        return response()->json(['order' => $order->fresh('items.book')], 201);
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_if($order->user_id != $request->user()->id, 403);

        $status = $request->validate(['status' => ['required', 'in:delivered,cancelled']])['status'];

        DB::transaction(function () use ($request, $order, $status) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($status === 'delivered') {
                abort_if($order->status !== 'shipped', 422, 'Order has not been shipped yet');
                $order->update(['status' => 'delivered']);

                return;
            }

            // الإلغاء مسموح فقط قبل الإرسال
            abort_if($order->status !== 'preparing', 422, 'Only orders being prepared can be cancelled');

            foreach ($order->items as $item) {
                Book::whereKey($item->book_id)->increment('quantity', $item->quantity);
            }

            $order->update(['status' => 'cancelled']);

            if ($order->payment_method === 'wallet') {
                $total = $order->items->sum(fn ($item) => $item->quantity * $item->unit_price);
                $request->user()->newQuery()->whereKey($order->user_id)->increment('wallet', $total);
                \App\Models\WalletTransaction::record($order->user_id, 'refund', $total, $order->id, $order->user_id);
                $order->update(['payment_status' => 'unpaid']);
            }

            foreach (User::where('role', 'admin')->get() as $admin) {
                $order->notifications()->create([
                    'user_id' => $admin->id,
                    'title'   => 'إلغاء طلبية #' . $order->id,
                    'message' => 'ألغاها: ' . $request->user()->name,
                    'is_read' => false,
                ]);
            }
        });

        return response()->json(['order' => $order->fresh('items.book')]);
    }
}
