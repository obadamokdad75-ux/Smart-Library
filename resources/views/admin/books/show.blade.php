@extends('admin.layout')
@section('title', $book->title)

@section('content')
<div class="container pb-5" style="max-width: 900px">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
        <h1 class="h4 text-break">{{ $book->title }}</h1>
        <a class="btn btn-outline-secondary text-nowrap" href="{{ route('admin.books.index') }}">{{ __('العودة للكتب') }}</a>
    </div>

    @include('admin.messages')

    <div class="row g-3">
        <div class="col-md-4">
            <div class="book-card p-3 text-center">
                @if ($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="img-fluid rounded" style="width: 100%; max-width: 220px; height: 300px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary rounded mx-auto" style="max-width: 220px; height: 300px;">{{ __('لا توجد صورة للغلاف') }}</div>
                @endif
            </div>
        </div>
        <div class="col-md-8">
            <div class="book-card p-4">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">{{ $book->author }}</span>
                    <span class="badge {{ $book->quantity > 0 ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $book->quantity > 0 ? __('متوفر') : __('نفد') }}</span>
                </div>
                <dl class="row">
                    <dt class="col-4">{{ __('التصنيف') }}</dt>
                    <dd class="col-8">{{ $book->category?->name }}</dd>
                    <dt class="col-4">{{ __('الكمية') }}</dt>
                    <dd class="col-8">{{ $book->quantity }}</dd>
                    <dt class="col-4">{{ __('السعر') }}</dt>
                    <dd class="col-8">{{ number_format($book->price) }} {{ __('ل.س') }}</dd>
                    <dt class="col-4">{{ __('الوصف') }}</dt>
                    <dd class="col-8 text-break">{{ $book->description ?: __('لا يوجد وصف') }}</dd>
                </dl>
                <div class="d-flex gap-2 border-top pt-3">
                    <a class="btn btn-library" href="{{ route('admin.books.edit', $book) }}">{{ __('تعديل') }}</a>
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
