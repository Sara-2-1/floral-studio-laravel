@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm p-4">

                <div class="text-center mb-4">

                    <div class="display-4 mb-3">
                        ✅
                    </div>

                    <h2 class="fw-bold text-dark">
                        تم استلام طلبك بنجاح
                    </h2>

                    <p class="text-muted">
                        شكرًا لك، تم تسجيل الطلب وسيتم مراجعته قريبًا.
                    </p>

                </div>


                <!-- معلومات الطلب -->

                <div class="border rounded p-3 mb-4">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">رقم الطلب</span>

                        <strong>
                            #{{ $order->id }}
                        </strong>
                    </div>


                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">حالة الطلب</span>

                        <span class="badge bg-warning text-dark">
                            {{ $order->status }}
                        </span>
                    </div>


                    <div class="d-flex justify-content-between">
                        <span class="text-muted">إجمالي الطلب</span>

                        <strong>
                            {{ number_format($order->total, 2) }} ر.س
                        </strong>
                    </div>

                </div>


                <!-- المنتجات -->

                <h5 class="fw-bold mb-3">
                    تفاصيل المنتجات
                </h5>

                @foreach($order->orderItems as $row)

                    <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                        <div>

                            <h6 class="fw-bold mb-1">
                                {{ $row->product->itemname }}
                            </h6>

                            <span class="text-muted small">
                                الكمية:
                                {{ $row->quantity }}
                            </span>

                        </div>

                        <div class="text-end">

                            <div>
                                {{ number_format($row->price, 2) }} ر.س
                            </div>

                            <strong>
                                {{ number_format($row->price * $row->quantity, 2) }}
                                ر.س
                            </strong>

                        </div>

                    </div>

                @endforeach


                <div class="text-center mt-4">

                    <a
                        href="{{ route('welcome') }}"
                        class="btn btn-dark rounded-pill px-4"
                    >
                        العودة للمتجر
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection