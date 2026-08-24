@extends('layouts.app')

@section('content')

<!-- بانر رئيسي عريض يغطي العرض بأسلوب استوديو الورد (Full Width Banner) -->
<div class="position-relative overflow-hidden text-center py-5 mb-5" style="background: linear-gradient(180deg, #F5EFE6 0%, #FCFBF9 100%); min-height: 420px; display: flex; align-items: center; justify-content: center;">
    <div class="container py-4">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: rgba(74, 32, 64, 0.08); color: var(--protea-primary); font-weight: 600; font-size: 0.85rem;">
            تشكيلة الموسم الجديدة 🌸
        </span>
        <h1 class="display-4 fw-bold text-dark mb-3" style="letter-spacing: -1px;">جمال الورد يكتمل بالتفاصيل</h1>
        <p class="lead text-muted max-width-600 mx-auto mb-4 fs-6" style="max-width: 550px;">
            نسقنا لك أجمل البوكيهات والفازات المصممة بعناية فائقة لتصل لمن تحب بأبهى صورة.
        </p>
        <a href="#groups-section" class="btn px-4 py-2 rounded-pill fw-bold shadow-sm" style="background-color: var(--protea-primary); color: #FFFFFF;">
            تصفح التشكيلة
        </a>
    </div>
</div>

<div class="container mb-5" id="groups-section">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">تصنيفات المنتجات</h3>
            <p class="text-muted small mb-0">اختر المجموعة المفضلة لديك</p>
        </div>
    </div>

    <!-- شبكة المجموعات بالطابع الحديث -->
    <div class="row g-4">
        @foreach($data as $group)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('showproduct', ['id' => $group->id]) }}" class="text-decoration-none">
                <div class="card h-100 p-3 text-center border-0 shadow-sm">
                    <div class="rounded-3 py-4 mb-3 d-flex align-items-center justify-content-center" style="height: 150px; background-color: #F8F5F0;">
                        <i class="bi bi-flower2 display-4" style="color: var(--protea-primary);"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">{{ $group->itemgroupname }}</h6>
                    <span class="text-muted small">تصفح المجموعات <i class="bi bi-chevron-left ms-1" style="font-size: 0.75rem;"></i></span>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

@endsection