@extends('admin.layout')
@section('title', __('الطلبيات'))
@section('content')
<main class="container pb-5">
    <h1 class="h4 mb-3">{{ __('الطلبيات') }}</h1>
    <form method="GET" class="book-card p-3 mb-3 row g-2 mx-0">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">{{ __('كل الحالات') }}</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ __($label) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="payment" class="form-select">
                <option value="">{{ __('كل حالات الدفع') }}</option>
                <option value="paid" @selected(request('payment') === 'paid')>{{ __('مدفوع') }}</option>
                <option value="unpaid" @selected(request('payment') === 'unpaid')>{{ __('غير مدفوع') }}</option>
            </select>
        </div>
        <div class="col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-library flex-fill">{{ __('بحث') }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">{{ __('إلغاء') }}</a>
        </div>
    </form>
    <div class="book-card p-3 table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('رقم') }}</th><th>{{ __('المستعير') }}</th><th>{{ __('التاريخ') }}</th><th>{{ __('الحالة') }}</th><th>{{ __('الدفع') }}</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a class="btn btn-sm btn-library" href="{{ route('admin.orders.show', $order) }}">{{ __('عرض #') }}{{ $order->id }}</a></td>
                    <td>{{ $order->user?->name }}</td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    <td><span class="badge rounded-pill {{ ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'returned' => 'text-bg-secondary'][$order->status] ?? 'text-bg-danger' }}">{{ __($statuses[$order->status] ?? $order->status) }}</span></td>
                    <td><span class="badge rounded-pill {{ $order->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-danger' }}">{{ $order->payment_status === 'paid' ? __('مدفوع') : __('غير مدفوع') }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
</main>
@endsection
