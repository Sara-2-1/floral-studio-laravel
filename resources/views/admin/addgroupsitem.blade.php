@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid py-4">
    <!-- نموذج إضافة مجموعة -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3 text-dark">إضافة مجموعة جديدة 🌸</h5>
        <form action="{{ route('admin.groups.store') }}" method="POST">
    @csrf
            <div class="row g-3 align-items-center">
                <div class="col-md-9">
                    <input type="text" class="form-control rounded-2" name="itemgroupname" placeholder="أدخل اسم المجموعة..." required>
                </div>
                <div class="col-md-3">
                    <button class="btn text-white fw-bold w-100 rounded-2" style="background-color: var(--admin-primary, #4A2040);" type="submit">
                        <i class="bi bi-plus-circle me-1"></i> حفظ المجموعة
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- جدول المجموعات مع خيارات الأدمن -->
    <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-3 text-dark">المجموعات الحالية</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead style="background-color: #F8F5F0;">
                    <tr>
                        <th style="width: 15%;">#</th>
                        <th>اسم المجموعة</th>
                        <th style="width: 20%;">إجراءات الأدمن</th>
                    </tr>
                </thead>
              <tbody>
    @foreach($data as $row)

        <tr>
            <td class="fw-bold">
                {{ $row->id }}
            </td>

            <td class="fw-bold text-dark">
                {{ $row->itemgroupname }}
            </td>

            <td>
                <div class="d-flex justify-content-center gap-2">

                    <!-- تعديل -->
                    <a
                        href="{{ route('admin.groups.edit', $row->id) }}"
                        class="btn btn-sm btn-outline-success rounded-circle"
                        title="تعديل"
                    >
                        <i class="bi bi-pencil"></i>
                    </a>

                    <!-- حذف -->
                    <form
                        action="{{ route('admin.groups.destroy', $row->id) }}"
                        method="POST"
                        onsubmit="return confirm('هل أنت متأكد من حذف هذه المجموعة؟')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-sm btn-outline-danger rounded-circle"
                            title="حذف"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                </div>
            </td>
        </tr>

    @endforeach
</tbody>
            </table>
        </div>
    </div>
</div>
@endsection
