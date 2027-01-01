
@extends('admin.layout')

@section('title', $book->title)

@section('content')
<main class="container pb-5" style="max-width: 800px">

    @include('admin.messages')

    <div class="book-card p-4">

        <div class="row g-4 align-items-start">

            {{-- صورة غلاف الكتاب --}}
            <div class="col-md-4 text-center">
                @if ($book->cover_image)
                    <img
                        src="{{ asset('storage/' . $book->cover_image) }}"
                        alt="{{ $book->title }}"
                        class="img-fluid rounded shadow-sm"
                        style="width: 100%; max-width: 220px; height: 300px; object-fit: cover;"
                    >
                @else
                    <div
                        class="d-flex align-items-center justify-content-center bg-light text-secondary rounded"
                        style="width: 100%; max-width: 220px; height: 300px; margin: auto;"
                    >
                        {{ __('لا توجد صورة للغلاف') }}
                    </div>
                @endif
            </div>

            {{-- معلومات الكتاب --}}
            <div class="col-md-8">

                <h1 class="h4 mb-2">{{ $book->title }}</h1>

                <p class="text-secondary mb-4">
                    {{ $book->author }}
                </p>

                <dl class="row">

                    <dt class="col-4">{{ __('التصنيف') }}</dt>
                    <dd class="col-8">{{ $book->category?->name }}</dd>

                    <dt class="col-4">{{ __('الكمية') }}</dt>
                    <dd class="col-8">{{ $book->quantity }}</dd>

                    <dt class="col-4">{{ __('السعر') }}</dt>
                    <dd class="col-8">{{ $book->price }}</dd>

                    <dt class="col-4">{{ __('الوصف') }}</dt>
                    <dd class="col-8">
                        {{ $book->description ?: __('لا يوجد وصف') }}
                    </dd>

                </dl>

            </div>
        </div>

        <hr class="my-4">

        {{-- أزرار التحكم --}}
        <div class="d-flex gap-2">

            <a
                class="btn btn-library"
                href="{{ route('admin.books.edit', $book) }}"
            >
                {{ __('تعديل') }}
            </a>

            <form
                method="POST"
                action="{{ route('admin.books.destroy', $book) }}"
                onsubmit="return confirm('{{ __('متأكد من حذف الكتاب؟') }}')"
            >
                @csrf
                @method('DELETE')

                <button class="btn btn-outline-danger">
                    {{ __('حذف') }}
                </button>
            </form>

            <a
                class="btn btn-outline-secondary ms-auto"
                href="{{ route('admin.books.index') }}"
            >
                {{ __('العودة للكتب') }}
            </a>

        </div>

    </div>

</main>
@endsection
