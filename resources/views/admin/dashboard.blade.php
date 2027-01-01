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
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-outline-light">{{ __('تسجيل الخروج') }}</button>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-6 col-lg-4">
                <div class="book-card p-3 stat">
                    <div class="stat-icon">{{ ['📚', '🏷', '👥', '🧾', '⏳', '💳'][$loop->index] }}</div>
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
                    @forelse ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->user?->name }}</td>
                            <td><span class="badge text-bg-light">{{ __($statuses[$order->status] ?? $order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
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
