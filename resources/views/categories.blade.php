@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">التصنيفات</h2>
        <p class="text-muted">
            اختاري التصنيف واستعرضي المنتجات
        </p>
    </div>

    <div class="row g-4">

        @foreach($data as $group)

            <div class="col-6 col-md-4 col-lg-3">

                <a href="{{ route('showproduct', $group->id) }}"
                   class="text-decoration-none">

                    <div class="card h-100 border-0 shadow-sm text-center p-4">

                        <div class="mb-3">
                            <i class="bi bi-flower2 display-4"></i>
                        </div>

                        <h5 class="fw-bold text-dark">
                            {{ $group->itemgroupname }}
                        </h5>

                        <span class="text-muted small">
                            عرض المنتجات
                        </span>

                    </div>

                </a>

            </div>

        @endforeach

    </div>

</div>

@endsection