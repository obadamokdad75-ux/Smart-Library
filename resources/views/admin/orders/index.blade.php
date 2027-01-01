@extends('admin.layout')
@section('title', 'الطلبيات')
@section('content')
<main class="container pb-5">
    <h1 class="h4 mb-3">الطلبيات</h1>
    <div class="book-card p-3 table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>رقم</th><th>المستعير</th><th>التاريخ</th><th>الحالة</th><th>الدفع</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a class="btn btn-sm btn-library" href="{{ route('admin.orders.show', $order) }}">عرض #{{ $order->id }}</a></td>
                    <td>{{ $order->user?->name }}</td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    <td>{{ $statuses[$order->status] ?? $order->status }}</td>
                    <td>{{ $order->payment_status === 'paid' ? 'مدفوع' : 'غير مدفوع' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-secondary">لا توجد طلبيات بعد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
</main>
@endsection
