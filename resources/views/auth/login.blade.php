
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AttendanceTrack - Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page">

    <div class="login-card">

        {{-- عرض رسالة النجاح المخزنة في Session --}}
@if (session('success'))
    <p class="success">{{ session('success') }}</p>
@endif
        <div class="login-icon">AT</div>

        <h1>AttendanceTrack</h1>
        <p class="login-subtitle">University Attendance Management System</p>

        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label>Username</label>
            <input type="text" name="username"
                    value="{{ old('username') }}" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="login-button">Sign In</button>
        </form>

        <p class="login-footer">AttendanceTrack © 2026</p>

    </div>

</body>
</html>
