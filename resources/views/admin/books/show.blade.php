@extends('admin.layout')
@section('title', $book->title)

@section('content')
@php
    $ar = app()->getLocale() === 'ar';
    $available = $book->quantity > 0;
@endphp
<div class="container pb-5" style="max-width: 980px">
    <div class="page-head flex-nowrap align-items-start">
        <div class="text-break">
            <h1>{{ $book->title }}</h1>
            <p>{{ $book->author }}</p>
        </div>
        <a class="btn btn-outline-secondary text-nowrap" href="{{ route('admin.books.index') }}">{{ __('العودة للكتب') }}</a>
    </div>

    @include('admin.messages')

    <div class="row g-3">
        <div class="col-md-4">
            <div class="book-card card-pad h-100">
                <div class="cover-view">
                    @if ($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                    @else
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15"/></svg>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="book-card dash-card h-100">
                <div class="dash-head">
                    <h2>{{ $ar ? 'بيانات الكتاب' : 'Book details' }}</h2>
                    <span class="badge {{ $available ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $available ? __('متوفر') : __('نفد') }}</span>
                </div>
                <div class="card-pad">
                    <dl class="info-list">
                        <div><dt>{{ __('التصنيف') }}</dt><dd>{{ $book->category?->name }}</dd></div>
                        <div><dt>{{ __('الكمية') }}</dt><dd>{{ $book->quantity }}</dd></div>
                        <div><dt>{{ __('السعر') }}</dt><dd>{{ number_format($book->price) }} {{ __('ل.س') }}</dd></div>
                        <div><dt>{{ __('التقييم') }}</dt><dd>{{ $book->ratings()->exists() ? '★ ' . number_format($book->ratings()->avg('stars'), 1) . ' (' . $book->ratings()->count() . ')' : __('لا يوجد تقييم') }}</dd></div>
                    </dl>
                    <h3 class="sub-title">{{ __('الوصف') }}</h3>
                    <p class="text-break mb-0">{{ $book->description ?: __('لا يوجد وصف') }}</p>
                </div>
                <div class="card-actions">
                    <a class="btn btn-library px-4" href="{{ route('admin.books.edit', $book) }}">{{ __('تعديل') }}</a>
                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('{{ __('متأكد من حذف الكتاب؟') }}')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger">{{ __('حذف') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
