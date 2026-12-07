

<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-journal-text"></i> <?php echo e($title); ?></h2>
        <a href="<?php echo e(route('courses.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة مادة
        </a>
    </div>

    
    <form method="GET" action="<?php echo e(route('courses.index')); ?>" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="ابحث باسم المادة أو الكود..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100" type="submit"><i class="bi bi-search"></i> بحث</button>
            </div>
        </div>
    </form>

    
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="bi bi-book"></i> <?php echo e($course->course_name); ?>

                        </h5>
                        <p class="card-text mt-3">
                            <strong>الكود:</strong> <?php echo e($course->course_code); ?><br>
                            <strong>الساعات:</strong> <?php echo e($course->credit_hours); ?><br>
                            <strong>القسم:</strong> <?php echo e($course->department->department_name ?? 'غير محدد'); ?><br>
                            <strong>الفصل:</strong> <?php echo e($course->semester->semester_name ?? 'غير محدد'); ?><br>
                            <strong>المدرس:</strong> <?php echo e($course->instructor->name ?? 'غير محدد'); ?><br>
                            <strong>السنة:</strong> <?php echo e($course->academic_year ?? 'غير محدد'); ?>

                        </p>
                        
                        
                        <span class="badge <?php echo e($course->status == 'active' ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e($course->status == 'active' ? 'مفعلة' : 'معطلة'); ?>

                        </span>
                    </div>
                    
                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        
                        <a href="<?php echo e(route('courses.show', $course->id)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> عرض
                        </a>

                        
                        <?php if(session('role') == 'manager' || session('role') == 'employee'): ?>
                            <a href="<?php echo e(route('courses.edit', $course->id)); ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> تعديل
                            </a>
                        <?php endif; ?>

                        
                        <?php if(session('role') == 'manager'): ?>
                            <form action="<?php echo e(route('courses.status', $course->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-arrow-repeat"></i> الحالة
                                </button>
                            </form>
                         <form action="<?php echo e(route('courses.destroy', $course->id)); ?>" method="POST" class="d-inline">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="submit" class="btn btn-sm btn-outline-danger">
        <i class="bi bi-trash"></i> حذف
    </button>
</form>
                           
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">لا توجد مواد مضافة حالياً.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\usb\Desktop\AttendanceTrack\resources\views/courses/index.blade.php ENDPATH**/ ?>