<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | معدات المختبر</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>

<body>
    <div class="crud">
        <div class="head">
            <h2>معدات المختبر</h2>
            <p>نظام إدارة وإعارة المعدات</p>
        </div>

        @auth
            <nav>
                <button type="button" onclick="location.href='{{ route('dashboard') }}'">الرئيسية</button>
                <button type="button" onclick="location.href='{{ route('devices.index') }}'">المعدات</button>
                <button type="button" onclick="location.href='{{ route('loans.index') }}'">الإعارات</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">تسجيل الخروج</button>
                </form>
            </nav>
        @endauth

        <h3>@yield('title')</h3>

        @if (session('success'))
            <p class="message success">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="message error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>
</body>

</html>
