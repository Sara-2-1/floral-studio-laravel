@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h3 class="fw-bold text-dark mb-4 text-center">
        سلة المشتريات 🌸
    </h3>

    @if($cartitems->count() > 0)

        <div class="row g-4">

            <!-- ============================= -->
            <!-- المنتجات -->
            <!-- ============================= -->

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm p-4">

                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        المنتجات المضافة
                    </h5>

                    @foreach($cartitems as $row)

                        @if($row->product)

                            <div class="d-flex align-items-center justify-content-between py-3 border-bottom">

                                <div class="d-flex align-items-center gap-3">

                                    <!-- صورة المنتج -->

                                    <img
                                        src="{{ asset('image/' . ($row->product->image ?? 'flower.jpg')) }}"
                                        class="rounded"
                                        style="width: 60px; height: 60px; object-fit: cover;"
                                    >


                                    <div>

                                        <!-- اسم المنتج -->

                                        <h6 class="fw-bold text-dark mb-1">
                                            {{ $row->product->itemname }}
                                        </h6>


                                        <!-- السعر -->

                                        <span class="text-muted small d-block">

                                            السعر:

                                            {{ $row->product->price }} ر.س

                                        </span>


                                        <!-- التحكم بالكمية -->

                                        <div class="d-flex align-items-center gap-2 mt-2">


                                            <!-- تقليل -->

                                            <form
                                                action="{{ route('cart.decrease', $row->id) }}"
                                                method="POST"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-secondary"
                                                >
                                                    -
                                                </button>

                                            </form>


                                            <!-- الكمية -->

                                            <span class="fw-bold px-2">

                                                {{ $row->quantity }}

                                            </span>


                                            <!-- زيادة -->

                                            <form
                                                action="{{ route('cart.increase', $row->id) }}"
                                                method="POST"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-secondary"
                                                >
                                                    +
                                                </button>

                                            </form>


                                            <!-- حذف -->

                                            <form
                                                action="{{ route('cart.remove', $row->id) }}"
                                                method="POST"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger ms-2"
                                                    onclick="return confirm('هل أنت متأكد من حذف المنتج من السلة؟')"
                                                >
                                                    حذف
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>


                                <!-- إجمالي هذا المنتج -->

                                <span class="fw-bold text-dark">

                                    {{ number_format(
                                        $row->product->price * $row->quantity,
                                        2
                                    ) }}

                                    ر.س

                                </span>

                            </div>

                        @endif

                    @endforeach

                </div>

            </div>


            <!-- ============================= -->
            <!-- ملخص الطلب -->
            <!-- ============================= -->

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm p-4">

                    <h5 class="fw-bold mb-3">
                        ملخص الطلب
                    </h5>


                    <!-- عدد القطع -->

                    <div class="d-flex justify-content-between mb-2">

                        <span>
                            عدد القطع
                        </span>

                        <strong>
                            {{ $cartitems->sum('quantity') }}
                        </strong>

                    </div>


                    <!-- الإجمالي -->

                    <div class="d-flex justify-content-between border-top pt-3 mt-3">

                        <span class="fw-bold">
                            الإجمالي
                        </span>

                        <strong>
                            {{ number_format($total, 2) }} ر.س
                        </strong>

                    </div>


                    <!-- إتمام الطلب -->

                    <form
                        action="{{ route('order.store') }}"
                        method="POST"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn w-100 rounded-pill py-2 fw-bold text-white mt-4"
                            style="background-color: var(--protea-primary);"
                            onclick="return confirm('هل تريد تأكيد الطلب؟')"
                        >
                            تأكيد وإتمام الطلب
                        </button>

                    </form>

                </div>

            </div>

        </div>


    @else

        <!-- السلة فارغة -->

        <div class="text-center py-5">

            <i class="bi bi-bag-x display-1 text-muted"></i>

            <p class="fs-5 text-muted mt-3">
                سلة التسوق فارغة حالياً
            </p>

            <a
                href="{{ route('welcome') }}"
                class="btn btn-outline-dark rounded-pill px-4 mt-2"
            >
                تصفح التشكيلة
            </a>

        </div>

    @endif

</div>

@endsection