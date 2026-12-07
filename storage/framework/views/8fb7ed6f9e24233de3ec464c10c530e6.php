

<?php $__env->startSection('title', 'Students'); ?>

<?php $__env->startSection('content'); ?>


    <h1>Students List</h1>

    <?php if(session('success')): ?>
        <p style="color: green;"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <p style="color: red;"><?php echo e(session('error')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p style="color: red;"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <a href="<?php echo e(route('students.create')); ?>">Add New Student</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>University ID</th>
                <th>National ID</th>
                <th>Department</th>
                <th>Phone</th>
                <th>Academic Year</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php if($students->isEmpty()): ?>
                <tr>
                    <td colspan="8">No students found.</td>
                </tr>
            <?php else: ?>

                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($student->full_name); ?></td>
                        <td><?php echo e($student->university_id); ?></td>
                        <td><?php echo e($student->national_id); ?></td>
                        <td><?php echo e($student->department?->department_name ?? 'N/A'); ?></td>
                        <td><?php echo e($student->phone); ?></td>
                        <td><?php echo e($student->academic_year); ?></td>
                        <td><?php echo e($student->status); ?></td>

                        <td>
                            <a href="<?php echo e(route('students.show', $student->id)); ?>">View</a>

                            <a href="<?php echo e(route('students.edit', $student->id)); ?>">Edit</a>
                <?php if(auth()->user()->role === 'manager'): ?>
                            <form action="<?php echo e(route('students.destroy', $student->id)); ?>"
                                    method="POST"
                                    style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this student?')">
                                    Delete
                                </button>
                            </form>
                <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php endif; ?>
        </tbody>
    </table>

    


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wp2\AttendanceTrack\resources\views/students/index.blade.php ENDPATH**/ ?>