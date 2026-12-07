

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

    <h2>Dashboard</h2>

    <h3>Students Management</h3>
    <a href="<?php echo e(route('students.index')); ?>">View All Students</a>
    <br>
    <a href="<?php echo e(route('students.create')); ?>">Add New Student</a>

    <hr>

    <h3>Sections Management</h3>
    <a href="<?php echo e(route('sections.index')); ?>">View All Sections</a>
    <br>
    <a href="<?php echo e(route('sections.create')); ?>">Add New Section</a>

    <p>Welcome, <?php echo e(Auth::user()->name); ?></p>
<p>Role: <?php echo e(Auth::user()->role); ?></p>

<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit">Logout</button>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wp2\AttendanceTrack\resources\views/dashboard.blade.php ENDPATH**/ ?>