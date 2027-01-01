@extends('admin.layout')
@section('title', $book->title)
@section('content')
<main class="container pb-5" style="max-width: 640px">
    @include('admin.messages')
    <div class="book-card p-4">
        <h1 class="h4">{{ $book->title }}</h1>
        <p class="text-secondary">{{ $book->author }}</p>
        <dl class="row">
            <dt class="col-4">{{ __('التصنيف') }}</dt><dd class="col-8">{{ $book->category?->name }}</dd>
            <dt class="col-4">{{ __('الكمية') }}</dt><dd class="col-8">{{ $book->quantity }}</dd>
            <dt class="col-4">{{ __('السعر') }}</dt><dd class="col-8">{{ $book->price }}</dd>
            <dt class="col-4">{{ __('الوصف') }}</dt><dd class="col-8">{{ $book->description ?: __('لا يوجد وصف') }}</dd>
        </dl>
        <div class="d-flex gap-2">
            <a class="btn btn-library" href="{{ route('admin.books.edit', $book) }}">{{ __('تعديل') }}</a>
            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('{{ __('متأكد من حذف الكتاب؟') }}')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">{{ __('حذف') }}</button>
            </form>
        </div>
    </div>
</main>
@endsection
