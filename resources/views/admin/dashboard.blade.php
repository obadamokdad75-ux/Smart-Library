@extends('admin.layout')
@section('title', __('الرئيسية'))

@section('content')
<div class="container py-4">
    @php $ar = app()->getLocale() === 'ar'; @endphp
    <div class="hero mb-4">
        <span class="hero-badge">{{ $ar ? 'لوحة الإدارة' : 'Admin panel' }}</span>
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h1 class="h3 fw-bold">{{ __('أهلاً') }} {{ auth()->user()->name }}</h1>
                <p class="mb-0 opacity-75">{{ __('نظرة سريعة على مكتبتك.') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-light" href="{{ route('admin.categories.index') }}">{{ __('التصنيفات') }}</a>
                <a class="btn btn-library" href="{{ route('admin.books.create') }}">+ {{ __('إضافة كتاب') }}</a>
                <a class="btn btn-light" href="{{ route('admin.orders.index', ['status' => 'preparing']) }}">{{ $ar ? 'طلبيات قيد التحضير' : 'Orders to prepare' }}</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-6 col-md-4 col-xl-3">
                <a href="{{ [
                        route('admin.books.index'),
                        route('admin.categories.index'),
                        route('admin.wallets'),
                        route('admin.books.index', ['low' => 1]),
                        route('admin.orders.index'),
                        route('admin.orders.index', ['status' => 'preparing']),
                        route('admin.orders.index', ['payment' => 'unpaid']),
                    ][$loop->index] }}" @class(['book-card p-3 stat d-flex h-100 text-decoration-none text-reset', 'stat-warning' => in_array($loop->index, [3, 5]), 'stat-danger' => $loop->index === 6])>
                    <div class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ [
                        'M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15',
                        'M3 3h8l10 10-8 8L3 11zM7.5 7.5h.01',
                        'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M17 4a4 4 0 010 7M18 15a7 7 0 014 6',
                        'M12 3l10 18H2zM12 10v5M12 18h.01',
                        'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6',
                        'M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2',
                        'M3 6h18v12H3zM3 10h18',
                    ][$loop->index] }}"/></svg></div>
                    <div>
                        <div class="text-secondary small">{{ __($label) }}</div>
                        <div class="fs-2 fw-bold">{{ $value }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="book-card dash-card h-100">
                <div class="dash-head">
                    <h2>{{ __('آخر الطلبيات') }}</h2>
                    <a href="{{ route('admin.orders.index') }}">{{ $ar ? 'عرض الكل' : 'View all' }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>{{ __('رقم') }}</th><th>{{ __('المستعير') }}</th><th>{{ __('المبلغ') }}</th><th>{{ __('الحالة') }}</th></tr></thead>
                        @forelse ($orders as $order)
                            <tr data-href="{{ route('admin.orders.show', $order) }}">
                                <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                                <td>{{ $order->user?->name }}</td>
                                <td class="text-nowrap">{{ number_format($order->items->sum(fn ($item) => $item->quantity * $item->unit_price)) }} {{ __('ل.س') }}</td>
                                <td><span class="badge {{ ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'cancelled' => 'text-bg-danger'][$order->status] ?? 'text-bg-secondary' }}">● {{ __($statuses[$order->status] ?? $order->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="book-card dash-card h-100">
                <div class="dash-head">
                    <h2>{{ __('كتب قاربت على النفاد') }}</h2>
                    <a href="{{ route('admin.books.index') }}">{{ $ar ? 'كل الكتب' : 'All books' }}</a>
                </div>
                @forelse ($lowStock as $book)
                    <a class="stock-row" href="{{ route('admin.books.show', $book) }}">
                        @if ($book->cover_image)
                            <img class="stock-cover" src="{{ asset('storage/' . $book->cover_image) }}" alt="">
                        @else
                            <span class="stock-cover"></span>
                        @endif
                        <span class="stock-info">{{ $book->title }}<small>{{ $book->category?->name }}</small></span>
                        <span class="stock-count">{{ $book->quantity }}</span>
                    </a>
                @empty
                    <p class="text-secondary m-0 p-3">{{ __('لا توجد بيانات.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
