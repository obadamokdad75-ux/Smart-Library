@extends('admin.layout')
@section('title', __('التصنيفات'))

@section('content')
<main class="container pb-5" style="max-width: 760px">
    <h1 class="h4 mb-3">{{ __('التصنيفات') }}</h1>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ __(session('success')) }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ __($errors->first()) }}</div>
    @endif

    <form method="POST" action="{{ route('admin.categories.store') }}" class="input-group mb-4">
        @csrf
        <input name="name" class="form-control" placeholder="{{ __('اسم التصنيف الجديد') }}" aria-label="{{ __('اسم التصنيف الجديد') }}" required maxlength="255">
        <button class="btn btn-library">{{ __('إضافة') }}</button>
    </form>

    <div class="book-card p-3">
        @forelse ($categories as $category)
            <div class="d-flex gap-2 align-items-center py-2 border-bottom">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="input-group">
                    @csrf @method('PUT')
                    <input name="name" value="{{ $category->name }}" class="form-control" aria-label="{{ __('اسم التصنيف') }}" required maxlength="255">
                    <button class="btn btn-outline-secondary">{{ __('حفظ') }}</button>
                </form>
                <span class="badge text-bg-light text-nowrap">{{ __('الكتب:') }} {{ $category->books_count }}</span>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                      onsubmit="return confirm('{{ __('متأكد من حذف التصنيف؟') }}')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger" @disabled($category->books_count)>{{ __('حذف') }}</button>
                </form>
            </div>
        @empty
            <p class="text-secondary mb-0">{{ __('لا توجد تصنيفات بعد. أضف أول تصنيف من الحقل أعلاه.') }}</p>
        @endforelse
    </div>
</main>
@endsection
