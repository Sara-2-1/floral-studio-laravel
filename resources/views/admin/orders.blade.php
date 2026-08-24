@extends('layouts.admin')

@section('admin_content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">
                الطلبات
            </h4>

            <p class="text-muted mb-0">
                إدارة طلبات المتجر
            </p>
        </div>

    </div>


    <div class="card border-0 shadow-sm p-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>التفاصيل</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr>

                            <td class="fw-bold">
                                #{{ $order->id }}
                            </td>

                            <td>
                                {{ $order->user->name ?? 'غير معروف' }}
                            </td>

                            <td>
                                {{ number_format($order->total, 2) }} ر.س
                            </td>

                            <td>

                                <span class="badge bg-warning text-dark">
                                    {{ $order->status }}
                                </span>

                            </td>

                            <td>
                                {{ $order->created_at->format('Y-m-d H:i') }}
                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.orders.show', $order->id) }}"
                                    class="btn btn-sm btn-outline-dark"
                                >
                                    عرض
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                لا توجد طلبات حتى الآن
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
<div class="mt-4">
    {{ $orders->links() }}
</div>
</div>

@endsection