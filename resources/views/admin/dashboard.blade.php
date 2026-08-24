@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid">
    <h4 class="fw-bold mb-4">نظرة عامة على المتجر</h4>

    <!-- بطاقات الإحصائيات -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="admin-card p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small d-block mb-1">إجمالي المجموعات</span>
                    <h3 class="fw-bold mb-0">{{ $groupsCount ?? 0 }}</h3>
                </div>
                <div class="rounded-circle p-3" style="background-color: rgba(74, 32, 64, 0.1); color: var(--admin-primary);">
                    <i class="bi bi-folder2-open fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small d-block mb-1">إجمالي الأصناف</span>
                    <h3 class="fw-bold mb-0">{{ $itemsCount ?? 0 }}</h3>
                </div>
                <div class="rounded-circle p-3 bg-success-subtle text-success">
                    <i class="bi bi-flower2 fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small d-block mb-1">الطلبات الجديدة</span>
<h3 class="fw-bold mb-0">
    {{ $ordersCount ?? 0 }}
</h3>                </div>
                <div class="rounded-circle p-3 bg-info-subtle text-info">
                    <i class="bi bi-bag-check fs-3"></i>
                </div>
            </div>
        </div>
    </div>

   <!-- إجراءات سريعة -->
<div class="admin-card p-4">
    <h6 class="fw-bold mb-3">إجراءات سريعة</h6>

    <div class="d-flex gap-2">

        <a href="{{ route('admin.additem') }}" class="sidebar-link">
    <i class="bi bi-flower2"></i> إدارة الأصناف
</a>

        <a href="{{ route('admin.additem') }}"
           class="btn btn-outline-dark fw-bold px-4">
            + إضافة صنف جديد
        </a>

    </div>
</div>
</div>
@endsection