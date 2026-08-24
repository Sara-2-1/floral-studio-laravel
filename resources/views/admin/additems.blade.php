@extends('layouts.admin')

@section('admin_content')

<div class="container-fluid py-4">

    {{-- ========================================= --}}
    {{-- رسائل النجاح --}}
    {{-- ========================================= --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif


    {{-- ========================================= --}}
    {{-- نموذج إضافة منتج --}}
    {{-- ========================================= --}}

    <div class="card border-0 shadow-sm p-4 mb-4">

        <h5 class="fw-bold mb-4 text-dark">
            إضافة صنف جديد 🌸
        </h5>


        <form
            action="{{ route('admin.items.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- اسم المنتج --}}
            <div class="mb-3">

                <label class="form-label fw-bold">
                    اسم المنتج
                </label>

                <input
                    type="text"
                    name="itemname"
                    class="form-control @error('itemname') is-invalid @enderror"
                    value="{{ old('itemname') }}"
                >

                @error('itemname')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- السعر --}}
            <div class="mb-3">

                <label class="form-label fw-bold">
                    السعر
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="price"
                    class="form-control @error('price') is-invalid @enderror"
                    value="{{ old('price') }}"
                >

                @error('price')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- الكمية --}}
            <div class="mb-3">

                <label class="form-label fw-bold">
                    الكمية
                </label>

                <input
                    type="number"
                    name="qty"
                    class="form-control @error('qty') is-invalid @enderror"
                    value="{{ old('qty') }}"
                >

                @error('qty')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- اللون --}}
            <div class="mb-3">

                <label class="form-label fw-bold">
                    اللون
                </label>

                <input
                    type="text"
                    name="color"
                    class="form-control @error('color') is-invalid @enderror"
                    value="{{ old('color') }}"
                >

                @error('color')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- التصنيف --}}
            <div class="mb-3">

                <label class="form-label fw-bold">
                    رقم التصنيف
                </label>

                <input
                    type="number"
                    name="itemgroupno"
                    class="form-control @error('itemgroupno') is-invalid @enderror"
                    value="{{ old('itemgroupno') }}"
                >

                @error('itemgroupno')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- الصورة --}}
            <div class="mb-3">

                <label class="form-label fw-bold">
                    صورة المنتج
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control @error('image') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                @error('image')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- زر الإضافة --}}
            <button
                type="submit"
                class="btn btn-primary"
            >
                إضافة المنتج
            </button>

        </form>

    </div>


    {{-- ========================================= --}}
    {{-- جدول المنتجات --}}
    {{-- ========================================= --}}

    <div class="card border-0 shadow-sm p-4">

        <h5 class="fw-bold mb-3 text-dark">
            الأصناف الحالية
        </h5>


        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>الصورة</th>

                        <th>الاسم</th>

                        <th>السعر</th>

                        <th>الكمية</th>

                        <th>اللون</th>

                        <th>إجراءات</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($data as $item)

                        <tr>

                            {{-- ID --}}
                            <td>
                                {{ $item->id }}
                            </td>


                            {{-- الصورة --}}
                            <td>

                                <img
                                    src="{{ asset('image/' . ($item->image ?? 'flower.jpg')) }}"
                                    width="60"
                                    height="60"
                                    class="rounded"
                                    style="object-fit: cover;"
                                    alt="{{ $item->itemname }}"
                                >

                            </td>


                            {{-- الاسم --}}
                            <td>
                                {{ $item->itemname }}
                            </td>


                            {{-- السعر --}}
                            <td>
                                {{ number_format($item->price, 2) }} ر.س
                            </td>


                            {{-- الكمية --}}
                            <td>
                                {{ $item->qty }}
                            </td>


                            {{-- اللون --}}
                            <td>
                                {{ $item->color ?? '-' }}
                            </td>


                            {{-- الإجراءات --}}
                            <td>

                                <div class="d-flex gap-2">

                                    {{-- تعديل --}}
                                    <a
                                        href="{{ route('admin.items.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        تعديل
                                    </a>


                                    {{-- حذف --}}
                                    <form
                                        action="{{ route('admin.items.destroy', $item->id) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('هل أنت متأكد من حذف المنتج؟')"
                                        >
                                            حذف
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center text-muted py-4"
                            >
                                لا توجد منتجات حالياً
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="mt-4">

                {{ $data->links() }}

            </div>

        </div>

    </div>

</div>

@endsection
