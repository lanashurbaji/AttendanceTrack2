

<?php $__env->startSection('title', 'Students'); ?>

<?php $__env->startSection('content'); ?>

    <h1>Student Details</h1>

    

    
<p><strong>Full Name:</strong> <?php echo e($studentData->full_name); ?></p>

<p><strong>University ID:</strong> <?php echo e($studentData->university_id); ?></p>

<p><strong>National ID:</strong> <?php echo e($studentData->national_id); ?></p>



<p><strong>Birth Date:</strong> <?php echo e($studentData->birth_date); ?></p>

<p><strong>Phone:</strong> <?php echo e($studentData->phone); ?></p>

<p><strong>Email:</strong> <?php echo e($studentData->email); ?></p>

<p><strong>Academic Year:</strong> <?php echo e($studentData->academic_year); ?></p>

<p><strong>Status:</strong> <?php echo e($studentData->status); ?></p>

<p><strong>Department:</strong> <?php echo e($studentData->department?->department_name ?? 'N/A'); ?></p>

    

    
<a href="<?php echo e(route('students.edit', $studentData->id)); ?>">Edit Student</a>
    <br><br>

    <a href="<?php echo e(route('students.index')); ?>">Back to Students</a>
<hr>

<h3>Registered Sections</h3>

<?php if($studentData->sections->count() > 0): ?>
    <?php $__currentLoopData = $studentData->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p><?php echo e($section->section_name); ?></p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <p>Student is not registered in any section.</p>
<?php endif; ?>

<hr>

<h3>Register Student in a Section</h3>

<?php if(session('success')): ?>
    <p style="color: green;"><?php echo e(session('success')); ?></p>
<?php endif; ?>

<?php if(session('error')): ?>
    <p style="color: red;"><?php echo e(session('error')); ?></p>
<?php endif; ?>

<form action="<?php echo e(route('students.enroll', $studentData->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <label>Select Section:</label>

    <select name="section_id" required>
        <option value="">Choose a Section</option>

        <?php $__currentLoopData = \App\Models\Section::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($section->id); ?>">
                <?php echo e($section->section_name); ?> - Capacity: <?php echo e($section->capacity); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <button type="submit">Register Student</button>
</form>

<?php $__errorArgs = ['section_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <p style="color: red;"><?php echo e($message); ?></p>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


<hr>

<?php if(auth()->user()->role === 'manager'): ?>
<h3>Update Student Status</h3>
<form action="<?php echo e(route('students.updateStatus', $studentData->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <select name="status">
        <option value="active" <?php echo e($studentData->status == 'active' ? 'selected' : ''); ?>>
            Active - مستمر
        </option>

        <option value="suspended" <?php echo e($studentData->status == 'suspended' ? 'selected' : ''); ?>>
            Suspended - منقطع
        </option>

        <option value="graduated" <?php echo e($studentData->status == 'graduated' ? 'selected' : ''); ?>>
            Graduated - متخرج
        </option>
    </select>

    <button type="submit">Update Status</button>
</form>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wp2\AttendanceTrack\resources\views/students/show.blade.php ENDPATH**/ ?>