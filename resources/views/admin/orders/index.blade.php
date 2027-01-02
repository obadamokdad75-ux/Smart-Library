@extends('admin.layout')
@section('title', __('الطلبيات'))

@section('content')
<div class="container pb-5">
    <div class="page-head">
        <div>
            <h1>{{ __('الطلبيات') }}</h1>
            <p>{{ app()->getLocale() === 'ar' ? 'عدد النتائج:' : 'Results:' }} {{ $orders->total() }}</p>
        </div>
    </div>

    <div class="book-card dash-card">
    <form method="GET" class="toolbar row g-2 mx-0">
        <div class="col-md-3">
            <label class="filter-label">{{ __('الحالة') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('كل الحالات') }}</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ __($label) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="filter-label">{{ __('الدفع') }}</label>
            <select name="payment" class="form-select">
                <option value="">{{ __('كل حالات الدفع') }}</option>
                <option value="paid" @selected(request('payment') === 'paid')>{{ __('مدفوع') }}</option>
                <option value="unpaid" @selected(request('payment') === 'unpaid')>{{ __('غير مدفوع') }}</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="filter-label">{{ __('التاريخ') }}</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex gap-2 align-items-end">
            <button class="btn btn-library flex-fill">{{ __('بحث') }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">{{ app()->getLocale() === 'ar' ? 'مسح' : 'Clear' }}</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('رقم') }}</th>
                    <th>{{ __('المستعير') }}</th>
                    <th>{{ __('التاريخ') }}</th>
                    <th>{{ __('المبلغ') }}</th>
                    <th>{{ __('طريقة الدفع') }}</th>
                    <th>{{ __('الحالة') }}</th>
                    <th>{{ __('الدفع') }}</th>
                    <th>{{ __('الإجراءات') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr data-href="{{ route('admin.orders.show', $order) }}">
                    <td class="fw-semibold">#{{ $order->id }}</td>
                    <td>{{ $order->user?->name }}</td>
                    <td class="text-nowrap">{{ $order->created_at->format('Y-m-d') }}</td>
                    <td class="text-nowrap">{{ number_format($order->items->sum(fn ($item) => $item->quantity * $item->unit_price)) }} {{ __('ل.س') }}</td>
                    <td>{{ $order->payment_method === 'wallet' ? __('محفظة') : __('كاش') }}</td>
                    <td><span class="badge {{ ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'returned' => 'text-bg-secondary'][$order->status] ?? 'text-bg-danger' }}">● {{ __($statuses[$order->status] ?? $order->status) }}</span></td>
                    <td><span class="badge {{ $order->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $order->payment_status === 'paid' ? __('مدفوع') : __('غير مدفوع') }}</span></td>
                    <td>
                        <a class="icon-btn" href="{{ route('admin.orders.show', $order) }}" title="{{ __('عرض') }}" aria-label="{{ __('عرض') }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 15a3 3 0 100-6 3 3 0 000 6z"/></svg>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    </div>

    <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
