@extends('layouts.admin')

@section('admin_content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold text-dark mb-4 text-center">تعديل مجموعة الأصناف</h5>
<form action="{{ route('admin.groups.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')                    @csrf
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">اسم المجموعة</label>
                        <input type="text" class="form-control rounded-2" name="itemgroupname" value="{{ $item->itemgroupname }}" required>
                    </div>
                    <button class="btn text-white fw-bold w-100 rounded-pill py-2" style="background-color: var(--protea-primary);" type="submit">حفظ التعديلات</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection