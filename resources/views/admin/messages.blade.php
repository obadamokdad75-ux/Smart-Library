@if (session('success'))
    <div class="alert alert-success" role="status">{{ __(session('success')) }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger" role="alert">{{ __($errors->first()) }}</div>
@endif
