@extends('admin.layout')
@section('title', __('الرئيسية'))

@section('content')
<main class="container py-5">
    <div class="book-card p-4">
        <h1 class="h4">{{ __('أهلاً') }} {{ auth()->user()->name }}</h1>
        <p class="text-secondary">{{ __('تم تسجيل الدخول. أقسام التصنيفات والكتب والطلبيات ستضاف هنا.') }}</p>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-outline-secondary">{{ __('تسجيل الخروج') }}</button>
        </form>
    </div>
</main>
@endsection
