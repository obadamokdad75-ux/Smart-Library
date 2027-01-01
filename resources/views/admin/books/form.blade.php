@extends('admin.layout')
@section('title', $book->exists ? 'تعديل كتاب' : 'إضافة كتاب')
@section('content')
<main class="container pb-5" style="max-width: 640px">
    <h1 class="h4 mb-3">{{ $book->exists ? 'تعديل كتاب' : 'إضافة كتاب' }}</h1>
    @include('admin.messages')

    <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" class="book-card p-4">
        @csrf
        @if ($book->exists) @method('PUT') @endif

        @foreach (['title' => ['العنوان', 'text'], 'author' => ['المؤلف', 'text'], 'quantity' => ['الكمية', 'number'], 'price' => ['السعر', 'number']] as $name => [$label, $type])
            <label class="form-label" for="{{ $name }}">{{ $label }}</label>
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $book->$name) }}" class="form-control mb-3" required
                   @if ($type === 'number') min="0" step="{{ $name === 'price' ? '0.01' : '1' }}" @endif>
        @endforeach

        <label class="form-label" for="category_id">التصنيف</label>
        <select id="category_id" name="category_id" class="form-select mb-3" required>
            <option value="">اختر تصنيفاً</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="form-label" for="description">الوصف (اختياري)</label>
        <textarea id="description" name="description" rows="4" class="form-control mb-3">{{ old('description', $book->description) }}</textarea>

        <button class="btn btn-library">حفظ</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.books.index') }}">إلغاء</a>
    </form>
</main>
@endsection
