


<?php $__env->startSection('title', 'Sections'); ?>

<?php $__env->startSection('content'); ?>


    <h1>Sections List</h1>

    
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

    
    <a href="<?php echo e(route('sections.create')); ?>">Add New Section</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Section Name</th>
                <th>Course ID</th>
                <th>Instructor ID</th>
                <th>Semester ID</th>
                <th>Capacity</th>
                <th>Registered Students</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            
            <?php if($sections->isEmpty()): ?>
                <tr>
                    <td colspan="7">No sections found.</td>
                </tr>
            <?php else: ?>

                
                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($section->section_name); ?></td>
                        <td><?php echo e($section->course_id); ?></td>
                        <td><?php echo e($section->instructor_id); ?></td>
                        <td><?php echo e($section->semester_id); ?></td>
                        <td><?php echo e($section->capacity); ?></td>
                        <td><?php echo e($section->students()->count()); ?></td>

                        <td>
                            
                            <a href="<?php echo e(route('sections.show', $section->id)); ?>">
                                View
                            </a>

                            
                            <a href="<?php echo e(route('sections.edit', $section->id)); ?>">
                                Edit
                            </a>

                            
                            <form action="<?php echo e(route('sections.destroy', $section->id)); ?>"
                                    method="POST"
                                    style="display:inline;">

                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this section?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php endif; ?>

        </tbody>
    </table>

    <br>

    
    <a href="<?php echo e(url('/')); ?>">Back to Home</a>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wp2\AttendanceTrack\resources\views/sections/index.blade.php ENDPATH**/ ?>