
<?php $__env->startSection('title', 'Sections'); ?>

<?php $__env->startSection('content'); ?>

<h1>Edit Section</h1>


<?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p style="color: red;"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>


<form action="<?php echo e(route('sections.update', $sectionData->id)); ?>"
        method="POST">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <label>Section Name:</label>
        <input type="text"
                name="section_name"
                value="<?php echo e(old('section_name', $sectionData->section_name)); ?>"
                required>
        <br><br>

        
        <label>Course ID:</label>
        <input type="number"
                name="course_id"
                value="<?php echo e(old('course_id', $sectionData->course_id)); ?>"
                min="1"
                required>
        <br><br>

        
        <label>Instructor ID:</label>
        <input type="number"
                name="instructor_id"
                value="<?php echo e(old('instructor_id', $sectionData->instructor_id)); ?>"
                min="1"
                required>
        <br><br>

        
        <label>Semester ID:</label>
        <input type="number"
                name="semester_id"
                value="<?php echo e(old('semester_id', $sectionData->semester_id)); ?>"
                min="1"
                required>
        <br><br>

        
        <label>Capacity:</label>
        <input type="number"
                name="capacity"
                value="<?php echo e(old('capacity', $sectionData->capacity)); ?>"
                min="1"
                required>
        <br><br>

        
        <button type="submit">Update Section</button>
        </form>

        <br>

<a href="<?php echo e(route('sections.index')); ?>">Back to Sections</a>
<?php $__env->stopSection(); ?>>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wp2\AttendanceTrack\resources\views/sections/edit.blade.php ENDPATH**/ ?>