
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'AttendanceTrack')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header>
        <h1>AttendanceTrack</h1>

        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a> |
            <a href="{{ route('students.index') }}">Students</a> |
            <a href="{{ route('sections.index') }}">Sections</a>
        </nav>

        {{-- عرض معلومات المستخدم المسجل دخوله --}}
        @auth
            <div>
                <p>
                    Welcome, {{ Auth::user()->name }}
                    | Role: {{ Auth::user()->role }}
                </p>

                {{-- تسجيل الخروج وإنهاء الجلسة --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        @endauth
    </header>

    <hr>

    <main>
        @yield('content')
    </main>

</body>
</html>
