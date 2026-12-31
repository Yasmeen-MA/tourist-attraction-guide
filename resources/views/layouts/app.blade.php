<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سياحة الأردن</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body {
            font-family: 'Aref Ruqaa', serif;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 bg-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3" dir="rtl">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">سياحة الأردن</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-2 fs-5">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('sites.*') ? 'active fw-bold' : '' }}" href="{{ route('sites.index') }}">الوجهات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('sites.tips') ? 'active fw-bold' : '' }}" href="{{ route('sites.tips') }}">نصائح</a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link" href="{{ route('governorates.index') }}">
        دليل المحافظات
    </a>
</li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-4 mt-5" dir="rtl">
        <div class="container container px-4 px-md-5">
            <div class="row align-items-center">
                <div class="col-md-6 text-end mb-2 mb-md-0">
                    <h5 class="fw-bold mb-1 fs-4">سياحة الأردن</h5>
                    <small class="text-secondary">الفصل الأول 2026-2027</small>
                </div>
                <div class="col-md-6 text-start">
                    <ul class="list-unstyled mb-0 text-light fs-6">
                        <li> ياسمين العوضات</li>
                        <li>مرح الصراوي</li>
                        <li>ماريا الدراوشه</li>
                        <li>رؤى الخطيب</li>
                        <li>بيان العزازمه</li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js
</body>

</html>