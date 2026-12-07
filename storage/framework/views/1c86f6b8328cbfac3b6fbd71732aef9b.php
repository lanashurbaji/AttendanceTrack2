

<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-info-circle"></i> <?php echo e($title); ?></h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">اسم المادة</th>
                            <td><?php echo e($course->course_name); ?></td>
                        </tr>
                        <tr>
                            <th>رمز المادة</th>
                            <td><?php echo e($course->course_code); ?></td>
                        </tr>
                        <tr>
                            <th>عدد الساعات</th>
                            <td><?php echo e($course->credit_hours); ?></td>
                        </tr>
                        <tr>
                            <th>القسم</th>
                            <td><?php echo e($course->department->department_name ?? 'غير محدد'); ?></td>
                        </tr>
                        <tr>
                            <th>الفصل</th>
                            <!-- التعديل هنا: استخدام السهم -> والعمود الصحيح -->
                            <td><?php echo e($course->semester->semester_name ?? 'غير محدد'); ?></td>
                        </tr>
                        <tr>
                            <th>المدرس</th>
                            <!-- التعديل هنا: استخدام السهم -> والعمود الصحيح -->
                            <td><?php echo e($course->instructor->name ?? 'غير محدد'); ?></td>
                        </tr>
                        <tr>
                            <th>السنة الدراسية</th>
                            <td><?php echo e($course->academic_year ?? 'غير محدد'); ?></td>
                        </tr>
                        <tr>
                            <th>الوصف</th>
                            <td><?php echo e($course->description ?? 'لا يوجد وصف'); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> العودة للقائمة</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\usb\Desktop\AttendanceTrack\resources\views/courses/show.blade.php ENDPATH**/ ?>