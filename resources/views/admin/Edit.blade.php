@extends('layouts.admin')

@section('admin_content')

<div class="container py-4">

    <h2 class="mb-4">
        تعديل المنتج
    </h2>

    <form
        action="{{ route('admin.items.update', $item->id) }}"
        method="POST"
        enctype="multipart/form-data" >

        @csrf
        @method('PUT')


        <div class="mb-3">

            <label>اسم المنتج</label>

            <input
                type="text"
                name="itemname"
                class="form-control"
                value="{{ old('itemname', $item->itemname) }}">

        </div>


        <div class="mb-3">

            <label>السعر</label>

            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control"
                value="{{ old('price', $item->price) }}"
            >

        </div>


        <div class="mb-3">

            <label>الكمية</label>

            <input
                type="number"
                name="qty"
                class="form-control"
                value="{{ old('qty', $item->qty) }}"
            >

        </div>


        <div class="mb-3">

            <label>اللون</label>

            <input
                type="text"
                name="color"
                class="form-control"
                value="{{ old('color', $item->color) }}"
            >

        </div>


        <div class="mb-3">

            <label>رقم التصنيف</label>

            <input
                type="number"
                name="itemgroupno"
                class="form-control"
                value="{{ old('itemgroupno', $item->itemgroupno) }}"
            >

        </div>


        <div class="mb-3">

            <label>الصورة الجديدة</label>

            <input
                type="file"
                name="image"
                class="form-control"
            >

        </div>


        <button
            type="submit"
            class="btn btn-success"
        >
            حفظ التعديل
        </button>

    </form>

</div>

@endsection