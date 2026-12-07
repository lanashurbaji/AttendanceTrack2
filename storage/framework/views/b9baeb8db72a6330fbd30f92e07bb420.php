
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AttendanceTrack - Login</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body class="login-page">

    <div class="login-card">

        <div class="login-icon">AT</div>

        <h1>AttendanceTrack</h1>
        <p class="login-subtitle">University Attendance Management System</p>

        <?php if($errors->any()): ?>
            <p class="error"><?php echo e($errors->first()); ?></p>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.submit')); ?>">
            <?php echo csrf_field(); ?>

            <label>Username</label>
            <input type="text" name="username"
                    value="<?php echo e(old('username')); ?>" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="login-button">Sign In</button>
        </form>

        <p class="login-footer">AttendanceTrack © 2026</p>

    </div>

</body>
</html>
<?php /**PATH C:\wp2\AttendanceTrack\resources\views/auth/login.blade.php ENDPATH**/ ?>