@extends('admin.layout')
@section('title', __('الرئيسية'))

@section('content')
<div class="container py-4">
    <div class="hero mb-4 d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1 class="h3 fw-bold">{{ __('أهلاً') }} {{ auth()->user()->name }}</h1>
            <p class="mb-0 opacity-75">{{ __('نظرة سريعة على مكتبتك.') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-light" href="{{ route('admin.books.create') }}">+ {{ __('إضافة كتاب') }}</a>
            <a class="btn btn-outline-light" href="{{ route('admin.categories.index') }}">{{ __('التصنيفات') }}</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-6 col-lg-4">
                <div class="book-card p-3 stat">
                    <div class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ [
                        'M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15',
                        'M3 3h8l10 10-8 8L3 11zM7.5 7.5h.01',
                        'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M17 4a4 4 0 010 7M18 15a7 7 0 014 6',
                        'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6',
                        'M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2',
                        'M3 6h18v12H3zM3 10h18',
                    ][$loop->index] }}"/></svg></div>
                    <div>
                        <div class="text-secondary small">{{ __($label) }}</div>
                        <div class="fs-2 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="book-card p-3 h-100">
                <h2 class="h6">{{ __('آخر الطلبيات') }}</h2>
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('رقم') }}</th><th>{{ __('المستعير') }}</th><th>{{ __('المبلغ') }}</th><th>{{ __('الحالة') }}</th></tr></thead>
                    @forelse ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->user?->name }}</td>
                            <td>{{ number_format($order->items->sum(fn ($item) => $item->quantity * $item->unit_price)) }} {{ __('ل.س') }}</td>
                            <td><span class="badge {{ ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'cancelled' => 'text-bg-danger'][$order->status] ?? 'text-bg-secondary' }}">● {{ __($statuses[$order->status] ?? $order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="book-card p-3 h-100">
                <h2 class="h6">{{ __('كتب قاربت على النفاد') }}</h2>
                <table class="table align-middle mb-0">
                    @forelse ($lowStock as $book)
                        <tr>
                            <td><a href="{{ route('admin.books.show', $book) }}">{{ $book->title }}</a></td>
                            <td class="text-end"><span class="badge text-bg-warning">{{ $book->quantity }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="text-secondary">{{ __('لا توجد بيانات.') }}</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
