@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h1 class="fw-bold">500</h1>
    <p class="text-muted">حدث خطأ غير متوقع. حاول مرة أخرى لاحقًا.</p>

    <a href="{{ route('welcome') }}" class="btn btn-dark">
        العودة للرئيسية
    </a>
</div>
@endsection