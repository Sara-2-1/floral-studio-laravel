@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">تشكيلة المنتجات 🌸</h3>
            <p class="text-muted small mb-0">اختر من مجموعتنا المميزة لأجمل الورود الهدايا</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($data as $row)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 p-3 border-0 shadow-sm text-center">
                <div class="rounded-3 py-3 mb-3 d-flex align-items-center justify-content-center overflow-hidden" style="height: 180px; background-color: #F8F5F0;">
                    <img src="{{ asset('image/' . ($row->image ?? 'flower.jpg')) }}" class="img-fluid rounded" alt="{{ $row->itemname }}" style="max-height: 100%; object-fit: cover;">
                </div>
                
                <h6 class="fw-bold text-dark mb-1">{{ $row->itemname }}</h6>
                <p class="text-muted small mb-2">اللون: {{ $row->color ?? 'طبيعي' }}</p>
                
                <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
                    <span class="fw-bold" style="color: var(--protea-primary, #4A2040);">{{ $row->price }} ر.س</span>
                    <a href="{{ route('addtocart', ['id' => $row->id]) }}" class="btn rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 36px; height: 36px; background-color: var(--protea-primary, #4A2040); color: #FFF;" title="إضافة للسلة">
                        <i class="bi bi-bag-plus"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-flower1 display-3 text-muted mb-3 d-block"></i>
            <p class="fs-5 text-muted">لا توجد منتجات متوفرة حالياً.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection