@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h1 class="fw-bold">404</h1>
    <p class="text-muted">الصفحة التي تبحث عنها غير موجودة.</p>

    <a href="{{ route('welcome') }}" class="btn btn-dark">
        العودة للرئيسية
    </a>
</div>
@endsection