@extends('admin.layout')
@section('title', $book->exists ? __('تعديل كتاب') : __('إضافة كتاب'))

@section('content')
<div class="container pb-5" style="max-width: 900px">
    <h1 class="h4 mb-3">{{ $book->exists ? __('تعديل كتاب') : __('إضافة كتاب') }}</h1>

    @include('admin.messages')

    <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($book->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-8">
                <div class="book-card p-4">
                    <div class="row g-3">
                        @foreach ([
                            'title' => [__('العنوان'), 'text'],
                            'author' => [__('المؤلف'), 'text'],
                            'quantity' => [__('الكمية'), 'number'],
                            'price' => [__('السعر'), 'number']
                        ] as $name => [$label, $type])
                            <div class="col-sm-6">
                                <label class="form-label" for="{{ $name }}">{{ $label }}</label>
                                <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $book->$name) }}" class="form-control" required
                                    @if ($type === 'number') min="0" step="{{ $name === 'price' ? '0.01' : '1' }}" @endif>
                            </div>
                        @endforeach

                        <div class="col-12">
                            <label class="form-label" for="category_id">{{ __('التصنيف') }}</label>
                            <select id="category_id" name="category_id" class="form-select" required>
                                <option value="">{{ __('اختر تصنيفاً') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="description">{{ __('الوصف (اختياري)') }}</label>
                            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $book->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="book-card p-3">
                    <label class="form-label" for="cover_image">{{ __('صورة غلاف الكتاب') }}</label>
                    <input type="file" name="cover_image" id="cover_image" class="form-control mb-3" accept="image/jpeg,image/png,image/webp">
                    <div class="text-center" id="image-preview-container" style="{{ $book->cover_image ? '' : 'display: none;' }}">
                        <p class="form-label">{{ __('معاينة الغلاف') }}</p>
                        <img id="image-preview" src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}" alt="{{ __('غلاف الكتاب') }}" style="width: 150px; height: 200px; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-library px-4">{{ __('حفظ') }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.books.index') }}">{{ __('إلغاء') }}</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('cover_image').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('image-preview');
        const container = document.getElementById('image-preview-container');

        if (file) {
            if (!file.type.startsWith('image/')) {
                alert(@json(__('الرجاء اختيار ملف صورة صحيح.')));
                event.target.value = '';
                return;
            }

            preview.src = URL.createObjectURL(file);
            container.style.display = 'block';
        }
    });
</script>
@endsection
