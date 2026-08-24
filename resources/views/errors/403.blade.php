@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h1 class="fw-bold">403</h1>
    <p class="text-muted">غير مصرح لك بالدخول إلى هذه الصفحة.</p>

    <a href="{{ route('welcome') }}" class="btn btn-dark">
        العودة للرئيسية
    </a>
</div>
@endsection