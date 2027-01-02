@extends('admin.layout')
@section('title', __('الكتب'))

@section('content')
<div class="container pb-5">
    <div class="page-head">
        <div>
            <h1>{{ __('الكتب') }}</h1>
            <p>{{ app()->getLocale() === 'ar' ? 'عدد النتائج:' : 'Results:' }} {{ $books->total() }}</p>
        </div>
        <a class="btn btn-library" href="{{ route('admin.books.create') }}">+ {{ __('إضافة كتاب') }}</a>
    </div>

    @include('admin.messages')

    <div class="book-card dash-card">
    <form class="toolbar row g-2 mx-0" autocomplete="off">
        <div class="col-md-6">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ابحث بالعنوان أو المؤلف') }}" aria-label="{{ __('بحث') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select" aria-label="{{ __('التصنيف') }}">
                <option value="">{{ __('كل التصنيفات') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-library w-100">{{ __('بحث') }}</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('الغلاف') }}</th>
                    <th>{{ __('العنوان') }}</th>
                    <th>{{ __('المؤلف') }}</th>
                    <th>{{ __('التصنيف') }}</th>
                    <th>{{ __('الكمية') }}</th>
                    <th>{{ __('السعر') }}</th>
                    <th>{{ __('الحالة') }}</th>
                    <th>{{ __('الإجراءات') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr data-href="{{ route('admin.books.show', $book) }}">
                        <td>
                            @if ($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="stock-cover">
                            @else
                                <span class="stock-cover cover-empty" title="{{ __('لا توجد صورة') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15"/></svg></span>
                            @endif
                        </td>
                        <td><a class="book-title" href="{{ route('admin.books.show', $book) }}">{{ $book->title }}</a></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category?->name }}</td>
                        <td>{{ $book->quantity }}</td>
                        <td>{{ number_format($book->price) }} {{ __('ل.س') }}</td>
                        <td>
                            <span class="badge {{ $book->quantity > 0 ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $book->quantity > 0 ? __('متوفر') : __('نفد') }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="icon-btn" href="{{ route('admin.books.edit', $book) }}" title="{{ __('تعديل') }}" aria-label="{{ __('تعديل') }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16zM13.5 6.5l4 4"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('{{ __('متأكد من حذف الكتاب؟') }}')">
                                    @csrf @method('DELETE')
                                    <button class="icon-btn danger" title="{{ __('حذف') }}" aria-label="{{ __('حذف') }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-secondary">{{ __('لا توجد كتب مطابقة.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>

    <div class="mt-4">{{ $books->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
