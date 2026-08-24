<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Floral Studio 🌸') }}</title>

    <!-- خط تجوال الأنيق -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --protea-bg: #FCFBF9;          /* خلفية عاجية هادئة جداً */
            --protea-card: #FFFFFF;        /* بطاقات بيضاء ناصعة */
            --protea-primary: #4A2040;     /* العنابي الفاخر لللمسات والأزرار */
            --protea-dark: #1A1A1A;        /* نصوص رئيسية داكنة */
            --protea-muted: #706E6B;       /* نصوص فرعية */
            --protea-border: #EFECE6;      /* حدود خفيفة جداً */
            --header-height: 80px;         /* ارتفاع الهيدر */
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--protea-bg);
            color: var(--protea-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* الهيدر على طراز سلة */
        .navbar-protea {
            height: var(--header-height);
            background-color: #FFFFFF !important;
            border-bottom: 1px solid var(--protea-border);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.02);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--protea-primary) !important;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--protea-dark) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0 15px !important;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--protea-primary) !important;
        }

        /* الأزرار والأيقونات */
        .header-icon-btn {
            color: var(--protea-dark);
            font-size: 1.25rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .header-icon-btn:hover {
            color: var(--protea-primary);
        }

        .cart-badge {
            background-color: var(--protea-primary);
            color: #FFFFFF;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* البطاقات Soft Cards */
        .card {
            background-color: var(--protea-card);
            border: 1px solid var(--protea-border);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.04) !important;
        }

        /* الفوتر المتكامل */
        .footer-protea {
            background-color: #FFFFFF;
            border-top: 1px solid var(--protea-border);
            margin-top: auto;
            padding-top: 50px;
            padding-bottom: 25px;
        }

        .footer-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 20px;
            color: var(--protea-dark);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: var(--protea-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: var(--protea-primary);
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- الهيدر العلوي -->
        <nav class="navbar navbar-expand-lg navbar-protea sticky-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
                    <span class="me-2">🌸</span> Floral Studio
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">

    <!-- الرئيسية -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('welcome') }}">
            الرئيسية
        </a>
    </li>

    <!-- التصنيفات -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('categories') }}">
            التصنيفات
        </a>
    </li>

    <!-- المنتجات -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('products') }}">
            المنتجات
        </a>
    </li>

    <!-- السلة -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('checkout') }}">
            السلة
        </a>
    </li>

</ul>

                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('checkout') }}" class="position-relative header-icon-btn">
                            <i class="bi bi-bag"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle cart-badge">
@if(auth()->check())
    {{ \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') }}
@else
    0
@endif                            </span>
                        </a>

                        <div class="d-flex align-items-center gap-3">

    @guest
        <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill px-4">
            تسجيل الدخول
        </a>
    @else
        <span class="small">
            {{ Auth::user()->name }}
        </span>
<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-outline-dark rounded-pill px-4">
        تسجيل الخروج
    </button>
</form>
            
    @endguest

</div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- المحتوى الرئيسي -->
        <main>
            @yield('content')
        </main>

        <!-- الفوتر المتكامل بنفس نمط متاجر سلة -->
        <footer class="footer-protea">
            <div class="container">
                <div class="row g-4 mb-4">
                    <div class="col-lg-4 col-md-6">
                        <h5 class="fw-bold text-dark mb-3">🌸 Floral Studio</h5>
                        <p class="text-muted small lh-lg mb-3">
                            متجر متخصص في تنسيق الفازات وبوكيهات الورد الطبيعي الفاخرة لجميع مناسباتكم السعيدة.
                        </p>
                        <div class="d-flex gap-3 text-muted fs-5">
                            <a href="#" class="text-secondary"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="text-secondary"><i class="bi bi-tiktok"></i></a>
                            <a href="#" class="text-secondary"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <h6 class="footer-title">روابط مهمة</h6>
                        <ul class="footer-links">
                            <li><a href="{{ route('welcome') }}">الرئيسية</a></li>
                            <li><a href="{{ route('welcome') }}">المجموعات</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <h6 class="footer-title">خدمة العملاء</h6>
                        <ul class="footer-links">
                            <li><a href="#">الشروط والأحكام</a></li>
                            <li><a href="#">سياسة الاستبدال والاسترجاع</a></li>
                            <li><a href="#">الأسئلة الشائعة</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <h6 class="footer-title">تواصل معنا</h6>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i> المملكة العربية السعودية</p>
                        <p class="text-muted small mb-2"><i class="bi bi-envelope me-1"></i> info@floralstudio.sa</p>
                    </div>
                </div>

                <hr style="border-color: var(--protea-border);">

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-2 small text-muted">
                    <p class="mb-2 mb-sm-0">جميع الحقوق محفوظة © {{ date('Y') }} Floral Studio</p>
                    <div class="d-flex gap-3 fs-4 text-secondary opacity-75">
                        <i class="bi bi-credit-card"></i>
                        <i class="bi bi-phone"></i>
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>