


<?php $__env->startSection('title', 'Sections'); ?>

<?php $__env->startSection('content'); ?>


    <h1>Section Details</h1>

    
    <?php if(session('success')): ?>
        <p style="color: green;"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    
    <h2>Basic Information</h2>

    <p>
        <strong>Section Name:</strong>
        <?php echo e($sectionData->section_name); ?>

    </p>

    <p>
        <strong>Course ID:</strong>
        <?php echo e($sectionData->course_id); ?>

    </p>

    <p>
        <strong>Instructor ID:</strong>
        <?php echo e($sectionData->instructor_id); ?>

    </p>

    <p>
        <strong>Semester ID:</strong>
        <?php echo e($sectionData->semester_id); ?>

    </p>

    <p>
        <strong>Capacity:</strong>
        <?php echo e($sectionData->capacity); ?>

    </p>

    
    <h2>Registered Students</h2>

    <?php if($sectionData->students->isEmpty()): ?>

        <p>No students registered in this section.</p>

    <?php else: ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>University ID</th>
                    <th>Registration Date</th>
                </tr>
            </thead>

            <tbody>

                
                <?php $__currentLoopData = $sectionData->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <tr>
                        <td><?php echo e($student->full_name); ?></td>
                        <td><?php echo e($student->university_id); ?></td>
                        <td><?php echo e($student->pivot->registration_date); ?></td>
                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>

        </table>

    <?php endif; ?>

    <br>

    
    <a href="<?php echo e(route('sections.edit', $sectionData->id)); ?>">
        Edit Section
    </a>

    <br><br>

    
    <a href="<?php echo e(route('sections.index')); ?>">
        Back to Sections
    </a>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wp2\AttendanceTrack\resources\views/sections/show.blade.php ENDPATH**/ ?>