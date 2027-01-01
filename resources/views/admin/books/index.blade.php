
@extends('admin.layout')

@section('title', __('الكتب'))

@section('content')
<main class="container pb-5">

    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">{{ __('الكتب') }}</h1>

        <a class="btn btn-library" href="{{ route('admin.books.create') }}">
            {{ __('إضافة كتاب') }}
        </a>
    </div>

    @include('admin.messages')

    <form class="row g-2 mb-4" autocomplete="off">
        <div class="col-md-6">
            <input
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="{{ __('ابحث بالعنوان أو المؤلف') }}"
                aria-label="{{ __('بحث') }}"
            >
        </div>

        <div class="col-md-4">
            <select name="category" class="form-select" aria-label="{{ __('التصنيف') }}">
                <option value="">{{ __('كل التصنيفات') }}</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(request('category') == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100">
                {{ __('بحث') }}
            </button>
        </div>
    </form>

    <div class="book-card p-3 table-responsive">
        <table class="table align-middle mb-0">

            <thead>
                <tr>
                    <th>{{ __('الغلاف') }}</th>
                    <th>{{ __('العنوان') }}</th>
                    <th>{{ __('المؤلف') }}</th>
                    <th>{{ __('التصنيف') }}</th>
                    <th>{{ __('الكمية') }}</th>
                    <th>{{ __('السعر') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($books as $book)
                    <tr>

                        <td>
                            @if ($book->cover_image)
                                <img
                                    src="{{ asset('storage/' . $book->cover_image) }}"
                                    alt="{{ $book->title }}"
                                    style="width: 55px; height: 75px; object-fit: cover; border-radius: 6px;"
                                >
                            @else
                                <div
                                    class="d-flex align-items-center justify-content-center bg-light text-secondary"
                                    style="width: 55px; height: 75px; border-radius: 6px; font-size: 11px;"
                                >
                                    {{ __('لا توجد صورة') }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <a
                                class="btn btn-sm btn-library"
                                href="{{ route('admin.books.show', $book) }}"
                            >
                                {{ $book->title }}
                            </a>
                        </td>

                        <td>{{ $book->author }}</td>

                        <td>{{ $book->category?->name }}</td>

                        <td>{{ $book->quantity }}</td>

                        <td>{{ $book->price }}</td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-secondary">
                            {{ __('لا توجد كتب مطابقة.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-4">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>

</main>
@endsection
