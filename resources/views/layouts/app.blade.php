<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'الرئيسية') - CourseHub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
          onerror="this.onerror=null;this.href='{{ asset('bootstrap.rtl.min.css') }}'">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">CourseHub</a>
            <div class="navbar-nav flex-row flex-wrap gap-3">
                <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>الرئيسية</a>
                <a href="{{ route('courses.index') }}" @class(['nav-link', 'active' => request()->routeIs('courses.*')])>الدورات</a>
                <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>من نحن</a>
                <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>تواصل معنا</a>
                <a href="{{ route('faq') }}" @class(['nav-link', 'active' => request()->routeIs('faq')])>الأسئلة الشائعة</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-center bg-light border-top py-3">
        جميع الحقوق محفوظة &copy; CourseHub {{ date('Y') }}
    </footer>
</body>
</html>
