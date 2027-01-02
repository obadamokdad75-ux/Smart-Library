@extends('admin.layout')
@section('title', __('التصنيفات'))

@section('content')
<div class="container pb-5">
    <div class="page-head">
        <div>
            <h1>{{ __('التصنيفات') }}</h1>
            <p>{{ app()->getLocale() === 'ar' ? 'عدد التصنيفات:' : 'Categories:' }} {{ $categories->count() }}</p>
        </div>
    </div>

    @include('admin.messages')

    <div class="book-card dash-card">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="toolbar d-flex gap-2">
        @csrf
        <input name="name" class="form-control" placeholder="{{ __('اسم التصنيف الجديد') }}" aria-label="{{ __('اسم التصنيف الجديد') }}" required maxlength="255">
        <button class="btn btn-library text-nowrap">+ {{ __('إضافة') }}</button>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('رقم') }}</th>
                    <th>{{ __('اسم التصنيف') }}</th>
                    <th>{{ __('الكتب') }}</th>
                    <th>{{ __('الإجراءات') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <input form="edit-{{ $category->id }}" name="name" value="{{ $category->name }}" class="form-control cat-input" aria-label="{{ __('اسم التصنيف') }}" required maxlength="255">
                        </td>
                        <td><a class="count-pill" href="{{ route('admin.books.index', ['category' => $category->id]) }}">{{ $category->books_count }}</a></td>
                        <td>
                            <div class="d-flex gap-2">
                                <form id="edit-{{ $category->id }}" method="POST" action="{{ route('admin.categories.update', $category) }}">
                                    @csrf @method('PUT')
                                    <button class="icon-btn" title="{{ __('حفظ') }}" aria-label="{{ __('حفظ') }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('{{ __('متأكد من حذف التصنيف؟') }}')">
                                    @csrf @method('DELETE')
                                    <button class="icon-btn danger" title="{{ __('حذف') }}" aria-label="{{ __('حذف') }}" @disabled($category->books_count)>
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-secondary">{{ __('لا توجد تصنيفات بعد. أضف أول تصنيف من الحقل أعلاه.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
    <p class="small text-secondary mt-2">{{ app()->getLocale() === 'ar' ? 'التصنيف اللي فيه كتب ما بينحذف.' : 'A category that has books cannot be deleted.' }}</p>
</div>
@endsection
