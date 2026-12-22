<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <title>@yield('title', 'قهوة الصباح')</title>
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">قهوة الصباح</a>
            <div class="navbar-nav">

                <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                <a @class(['nav-link', 'active' => request()->routeIs('products.index', 'products.show', 'products.category')]) href="{{ route('products.index') }}">القائمة</a>
                <a @class(['nav-link', 'active' => request()->routeIs('page.hours')]) href="{{ route('page.hours') }}">أوقات العمل</a>
                <a @class(['nav-link', 'active' => request()->routeIs('page.about')]) href="{{ route('page.about') }}">من نحن</a>
                <a @class(['nav-link', 'active' => request()->routeIs('page.contact')]) href="{{ route('page.contact') }}">تواصل معنا</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="container text-center text-muted py-4 mt-4 border-top">
        جميع الحقوق محفوظة © {{ date('Y') }} قهوة الصباح
    </footer>
</body>
</html>
