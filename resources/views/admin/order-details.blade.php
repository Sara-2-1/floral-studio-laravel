@extends('layouts.admin')

@section('admin_content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold">
                تفاصيل الطلب #{{ $order->id }}
            </h4>

            <p class="text-muted mb-0">
                العميل:
                {{ $order->user->name ?? 'غير معروف' }}
            </p>

        </div>

        <a
            href="{{ route('admin.orders') }}"
            class="btn btn-outline-secondary"
        >
            العودة للطلبات
        </a>

    </div>


    <div class="row g-4">

        <!-- تفاصيل المنتجات -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm p-4">

                <h5 class="fw-bold mb-3">
                    المنتجات
                </h5>

                @foreach($order->orderItems as $row)

                    <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                        <div class="d-flex align-items-center gap-3">

                            @if($row->product)

                                <img
                                    src="{{ asset('image/' . ($row->product->image ?? 'flower.jpg')) }}"
                                    width="60"
                                    height="60"
                                    class="rounded"
                                    style="object-fit: cover;"
                                >

                            @endif


                            <div>

                                <h6 class="fw-bold mb-1">

                                    {{ $row->product->itemname ?? 'منتج محذوف' }}

                                </h6>

                                <span class="text-muted small">

                                    الكمية:
                                    {{ $row->quantity }}

                                </span>

                            </div>

                        </div>


                        <div class="text-end">

                            <div>
                                {{ number_format($row->price, 2) }} ر.س
                            </div>

                            <strong>
                                {{ number_format($row->price * $row->quantity, 2) }} ر.س
                            </strong>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>


        <!-- معلومات الطلب -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm p-4">

                <h5 class="fw-bold mb-3">
                    معلومات الطلب
                </h5>


                <div class="d-flex justify-content-between mb-3">

                    <span>الإجمالي</span>

                    <strong>
                        {{ number_format($order->total, 2) }} ر.س
                    </strong>

                </div>


                <div class="d-flex justify-content-between mb-4">

                    <span>التاريخ</span>

                    <span>
                        {{ $order->created_at->format('Y-m-d') }}
                    </span>

                </div>


                <form
                    action="{{ route('admin.orders.status', $order->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    <label class="form-label fw-bold">
                        حالة الطلب
                    </label>


                    <select
                        name="status"
                        class="form-select mb-3"
                    >

                        <option value="pending"
                            {{ $order->status === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="processing"
                            {{ $order->status === 'processing' ? 'selected' : '' }}>
                            Processing
                        </option>

                        <option value="shipped"
                            {{ $order->status === 'shipped' ? 'selected' : '' }}>
                            Shipped
                        </option>

                        <option value="completed"
                            {{ $order->status === 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="cancelled"
                            {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>

                    </select>


                    <button
                        type="submit"
                        class="btn btn-dark w-100"
                    >
                        تحديث الحالة
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection