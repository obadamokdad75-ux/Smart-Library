<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public const STATUSES = [
        'preparing' => 'قيد التحضير',
        'shipped'   => 'تم الإرسال',
        'delivered' => 'مستلمة',
         'returned'  => 'مرجعة',
        'cancelled' => 'ملغاة',
    ];

    // الانتقالات المسموحة، حتى ما تنقص الكمية مرتين
    public const NEXT = [
        'preparing' => ['shipped', 'cancelled'],
        'delivered'=>['returned'],
        'shipped'   => ['delivered'],
    ];

    public function index(Request $request)
    {
        return view('admin.orders.index', [
            'orders'   => Order::with('user')
                ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
                ->when($request->query('payment'), fn ($q, $payment) => $q->where('payment_status', $payment))
                ->when($request->query('date'), fn ($q, $date) => $q->whereDate('created_at', $date))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', [
            'order'    => $order->load('user', 'items.book'),
            'statuses' => self::STATUSES,
            'next'     => self::NEXT[$order->status] ?? [],
        ]);
    }

    public function status(Request $request, Order $order)
    {
        $status = $request->validate(['status' => ['required', 'string']])['status'];

        DB::transaction(function () use ($order, $status) {
            $order->refresh();

            if (! in_array($status, self::NEXT[$order->status] ?? [], true)) {
                throw ValidationException::withMessages(['status' => 'لا يمكن الانتقال إلى هذه الحالة.']);
            }

          if ($status === 'shipped') {
                foreach ($order->items as $item) {
                    // الإنقاص بيتم فقط إذا الكمية كافية، وأي فشل بيلغي كل العملية
                    $done = Book::whereKey($item->book_id)
                        ->where('quantity', '>=', $item->quantity)
                        ->decrement('quantity', $item->quantity);

                    if (! $done) {
                        throw ValidationException::withMessages(['status' => __('الكمية غير كافية:') . ' ' . $item->book->title]);
                    }
                }
            }
         if ($status === 'returned') {
        foreach ($order->items as $item) {
        Book::whereKey($item->book_id)->increment('quantity', $item->quantity);
            }
            }

            $order->update(['status' => $status]);

            // إلغاء طلبية مدفوعة من المحفظة يعيد المبلغ
            if ($status === 'cancelled' && $order->payment_method === 'wallet') {
                $total = $order->items->sum(fn ($item) => $item->quantity * $item->unit_price);
                $order->user()->increment('wallet', $total);
                $order->update(['payment_status' => 'unpaid']);
            }

            $order->notifications()->create([
                'user_id' => $order->user_id,
                'title'   => 'تحديث الطلبية #' . $order->id,
                'message' => 'حالة طلبيتك الآن: ' . self::STATUSES[$status],
                'is_read' => false,
            ]);
        });

        return back()->with('success', 'تم تحديث حالة الطلبية.');
    }

    public function payment(Request $request, Order $order)
    {
        if ($order->payment_method === 'wallet') {
            return back()->withErrors(['payment' => 'طلبية المحفظة تتحدّث تلقائياً.']);
        }

        $order->update($request->validate(['payment_status' => ['required', 'in:paid,unpaid']]));

        return back()->with('success', 'تم تحديث حالة الدفع.');
    }
}
