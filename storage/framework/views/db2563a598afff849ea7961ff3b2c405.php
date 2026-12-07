<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'AttendanceTrack'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>

    <header>
        <h1>AttendanceTrack</h1>

        <nav>
            <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a> |
            <a href="<?php echo e(route('students.index')); ?>">Students</a> |
            <a href="<?php echo e(route('sections.index')); ?>">Sections</a>
        </nav>
    </header>

    <hr>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

</body>
</html><?php /**PATH C:\wp2\AttendanceTrack\resources\views/layouts/app.blade.php ENDPATH**/ ?>