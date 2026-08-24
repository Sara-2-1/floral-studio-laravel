<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>لوحة التحكم | Floral Studio 🌸</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --admin-bg: #F4F5F7;
            --admin-sidebar: #1E1E2D;
            --admin-primary: #4A2040;
            --admin-card: #FFFFFF;
            --text-dark: #2B2B2B;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--admin-bg);
            color: var(--text-dark);
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* القائمة الجانبية Sidebar */
        .sidebar {
            width: 260px;
            background-color: var(--admin-sidebar);
            color: #FFFFFF;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px;
            font-size: 1.25rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            text-decoration: none;
            display: block;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 24px;
            color: #A2A3B7;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover, .sidebar-link.active {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.05);
            border-right: 4px solid var(--admin-primary);
        }

        .sidebar-link i {
            font-size: 1.2rem;
            margin-left: 12px;
        }

        /* المحتوى الرئيسي Main Content */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            background-color: var(--admin-card);
            padding: 16px 30px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-card {
            background-color: var(--admin-card);
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
     <aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        🌸 لوحة التحكم
    </a>
    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                <i class="bi bi-grid-1x2"></i> الرئيسية
            </a>
        </li>
        <li>
            <a href="{{ route('addgritem') }}" class="sidebar-link">
                <i class="bi bi-folder2-open"></i> إدارة المجموعات
            </a>
        </li>
        <li>
            <a href="{{ route('admin.additem') }}" class="sidebar-link">
                <i class="bi bi-flower2"></i> إدارة الأصناف
            </a>
        </li>
           <li>
    <a href="{{ route('admin.orders') }}" class="sidebar-link">
        <i class="bi bi-bag-check"></i>
        الطلبات
    </a>
</li>
        <li>
            <a href="{{ route('welcome') }}" target="_blank" class="sidebar-link text-warning mt-4">
                <i class="bi bi-shop"></i> معاينة المتجر
            </a>
        </li>
     
    </ul>
</aside>
        </aside>

        <!-- Main Body -->
        <div class="main-content">
            <header class="admin-header">
                <h5 class="fw-bold mb-0">Floral Studio Admin</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-light text-dark border px-3 py-2">مرحباً بك، الأدمن</span>
<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-link p-0">
        تسجيل الخروج
    </button>
</form>                </div>
            </header>

            <main class="p-4">
                @yield('admin_content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

