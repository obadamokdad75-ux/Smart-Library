@extends('admin.layout')
@section('title', $book->exists ? __('تعديل كتاب') : __('إضافة كتاب'))

@section('content')
@php $ar = app()->getLocale() === 'ar'; @endphp
<div class="container pb-5" style="max-width: 980px">
    <div class="page-head">
        <div>
            <h1>{{ $book->exists ? __('تعديل كتاب') : __('إضافة كتاب') }}</h1>
            <p>{{ $book->exists ? $book->title : ($ar ? 'عبّي بيانات الكتاب الجديد.' : 'Fill in the new book details.') }}</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('admin.books.index') }}">{{ __('العودة للكتب') }}</a>
    </div>

    @include('admin.messages')

    <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($book->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-8">
                <div class="book-card dash-card h-100">
                    <div class="dash-head"><h2>{{ $ar ? 'بيانات الكتاب' : 'Book details' }}</h2></div>
                    <div class="card-pad">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="title">{{ __('العنوان') }}</label>
                                <input id="title" name="title" value="{{ old('title', $book->title) }}" class="form-control" required maxlength="255">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="author">{{ __('المؤلف') }}</label>
                                <input id="author" name="author" value="{{ old('author', $book->author) }}" class="form-control" required maxlength="255">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="category_id">{{ __('التصنيف') }}</label>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <option value="">{{ __('اختر تصنيفاً') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="quantity">{{ __('الكمية') }}</label>
                                <input id="quantity" name="quantity" type="number" min="0" step="1" value="{{ old('quantity', $book->quantity) }}" class="form-control" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="price">{{ __('السعر') }}</label>
                                <div class="input-group">
                                    <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $book->price) }}" class="form-control" required>
                                    <span class="input-group-text">{{ __('ل.س') }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="description">{{ __('الوصف (اختياري)') }}</label>
                                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $book->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="book-card dash-card">
                    <div class="dash-head"><h2>{{ __('صورة غلاف الكتاب') }}</h2></div>
                    <div class="card-pad">
                        <label class="cover-drop" for="cover_image">
                            <img id="image-preview" src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}" alt="{{ __('غلاف الكتاب') }}" @if (! $book->cover_image) hidden @endif>
                            <span id="cover-placeholder" @if ($book->cover_image) hidden @endif>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V5M7 10l5-5 5 5M4 19h16"/></svg>
                                {{ $ar ? 'اختيار صورة' : 'Choose an image' }}
                            </span>
                        </label>
                        <input type="file" name="cover_image" id="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPG, PNG, WEBP · 5MB</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <a class="btn btn-outline-secondary" href="{{ route('admin.books.index') }}">{{ __('إلغاء') }}</a>
            <button class="btn btn-library px-5">{{ __('حفظ') }}</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('cover_image').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (! file) return;

        if (! file.type.startsWith('image/')) {
            alert(@json(__('الرجاء اختيار ملف صورة صحيح.')));
            event.target.value = '';
            return;
        }

        const preview = document.getElementById('image-preview');
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        document.getElementById('cover-placeholder').hidden = true;
    });
</script>
@endsection
