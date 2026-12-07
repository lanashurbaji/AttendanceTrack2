<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\AuthController;

// المسارات التي لا تحتاج تسجيل دخول
Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

//     Route::get('/', function () {
//     return redirect()->route('login');
// });
// المسارات التي تحتاج تسجيل دخول
Route::middleware(['auth'])->group(function () {
Route::get('/dashboard', function (\Illuminate\Http\Request $request) {

    // التحقق من وجود بيانات المستخدم في الجلسة
    if (
        !$request->session()->has('user_id') ||
        !$request->session()->has('user_role')
    ) {
        // إعادة المستخدم إلى تسجيل الدخول إذا كانت بيانات الجلسة غير موجودة
        return redirect()->route('login');
    }

    // عرض لوحة التحكم إذا كانت الجلسة موجودة
    return view('dashboard');

})->name('dashboard');
// صلاحيات الموظف والمدير
Route::middleware(['role:employee,manager'])->group(function () {
// عرض جميع الطلاب
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

// عرض صفحة إضافة طالب
Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

// حفظ طالب جديد
Route::post('/students', [StudentController::class, 'store'])
    ->name('students.store');

// عرض تفاصيل طالب
Route::get('/students/{student}', [StudentController::class, 'show'])
    ->name('students.show');

// عرض صفحة تعديل طالب
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
    ->name('students.edit');

// حفظ التعديلات
Route::put('/students/{student}', [StudentController::class, 'update'])
    ->name('students.update');
    // تسجيل الطالب في شعبة
Route::post('/students/{student}/sections', [StudentController::class, 'enrollInSection'])
    ->name('students.enroll');
// كل مسارات الشعب
    Route::resource('sections', SectionController::class);
    });

// صلاحيات المدير فقط
Route::middleware(['role:manager'])->group(function () {
// حذف طالب
Route::delete('/students/{student}', [StudentController::class, 'destroy'])
    ->name('students.destroy');
    // تغيير حالة الطالب
Route::put('/students/{student}/status', [StudentController::class, 'updateStatus'])
    ->name('students.updateStatus');
});

});