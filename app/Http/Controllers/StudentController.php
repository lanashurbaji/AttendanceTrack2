<?php
//يحدد مكان ال controller داخل المشروع
namespace App\Http\Controllers;
//بيسمح لنا نستقبل البيانات اللي المستخدم أرسلها من الفورم

//استدعاء موديل الطالب
use App\Models\Student;
use App\Models\Department;
use App\Models\Section;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Requests\UpdateStudentStatusRequest;
use App\Http\Requests\EnrollStudentInSectionRequest;

class StudentController extends Controller
{
      // عرض جميع الطلاب
    /*
public function index()
{
    //عم اطلب يجبلي بيانات الموجودة في ال session
    $students = session('students');
//التحقق ذا في بيانات محفوظةفي session
    if ($students === null) {
        $students = [
            [
                'full_name' => 'Ahmad Ali',
                'university_id' => '1001',
                'national_id' => '123456789',
                'major' => 'Informatics Engineering',
                'year' => '4',
            ],
            [
                'full_name' => 'Sara Mohammad',
                'university_id' => '1002',
                'national_id' => '123456790',
                'major' => 'Informatics Engineering',
                'year' => '3',
            ],
            [
                'full_name' => 'Omar Khaled',
                'university_id' => '1003',
                'national_id' => '123456791',
                'major' => 'Civil Engineering',
                'year' => '2',
            ],
            [
                'full_name' => 'Lina Samer',
                'university_id' => '1004',
                'national_id' => '123456792',
                'major' => 'Architecture',
                'year' => '4',
            ],
            [
                'full_name' => 'Yazan Fadi',
                'university_id' => '1005',
                'national_id' => '123456793',
                'major' => 'Informatics Engineering',
                'year' => '1',
            ],
        ];
//حفظت المصفوفة في ال session
        session(['students' => $students]);
    }
//عرض البيانات في صفحة الطلاب
    return view('students.index', compact('students'));
}
//عرض صفحة الفورم
    public function create()
{
    return view('students.create');
}
//استقبال البيانات من الفورم وحفظها في ال session
public function store(Request $request)
{//التحقق من صحة البيانات المدخلة
    $validated = $request->validate([
        'full_name' => 'required|string',
        'university_id' => 'required|string',
        'national_id' => 'required|string',
        'major' => 'required|string',
        'year' => 'required|string',
    ]);
//  جلب البيانات الموجودة في ال sessionوالا رجع لمصفوفة فارغة
    $students = session('students', []);
//اضافة البيانات الجديدة للمصفوفة
    $students[] = $validated;
//حفظ المصفوفة في ال session
    session(['students' => $students]);
//   students.index اعادة توجيه المستخدم لصفحة عرض الطلاب
    return redirect()->route('students.index');
}
public function show($student)
{
    $students = session('students', []);
//تحويل المصفوفة ل collection
    $studentData = collect($students)->firstWhere
    ('university_id', $student);//البحث عن اول طالب اللي رقم الجامعة تبعه يساوي رقم الجامعة اللي جاي من الرابط

    if ($studentData === null) {
        abort(404);
    }

    return view('students.show', compact('studentData'));
}

public function edit($student)
{
    $students = session('students', []);

    $studentData = collect($students)->firstWhere('university_id', $student);

    if ($studentData === null) {
        abort(404);
    }

    return view('students.edit', compact('studentData'));
}
public function update(Request $request, $student)
{
    $validated = $request->validate([
        'full_name' => 'required|string',
        'university_id' => 'required|string',
        'national_id' => 'required|string',
        'major' => 'required|string',
        'year' => 'required|string',
    ]);

    $students = session('students', []);
//تحديد مكان الطالب داخل المصفوفة
    $index = array_search($student, array_column($students, 'university_id'));

    if ($index === false) {
        abort(404);
    }
//استبدال بيانات الطالب القديم بالبيانات الجديدة
    $students[$index] = $validated;
//حفظ التغييرات
    session(['students' => $students]);

    return redirect()->route('students.index');
}
public function destroy($student)
{
    $students = session('students', []);

    $index = array_search($student, array_column($students, 'university_id'));

    if ($index === false) {
        abort(404);
    }
//حذف الطالب من المصفوفة حسب موقعه
    unset($students[$index]);
//بتعيد ترتيب فهارس المصفوفة
    $students = array_values($students);

    session(['students' => $students]);

    return redirect()->route('students.index');
}
   */

    // عرض جميع الطلاب من قاعدة البيانات
    public function index()
    {
        $students = Student::with('department')->get();

        return view('students.index', compact('students'));
    }

    // عرض صفحة إضافة طالب
    public function create()
    {
        $departments = Department::all();

        return view('students.create', compact('departments'));
    }

    
// استقبال البيانات الصالحة وحفظ طالب جديد
public function store(StoreStudentRequest $request)
{
    // الحصول على البيانات التي اجتازت التحقق فقط
    $validated = $request->validated();

    // إنشاء الطالب
    Student::create($validated);

    // العودة إلى قائمة الطلاب مع رسالة نجاح
    return redirect()->route('students.index')
        ->with('success', 'Student added successfully.');
}


    // عرض تفاصيل طالب محدد
    // عرض تفاصيل الطالب مع القسم والشعب المسجل بها
public function show($student)
{
    $studentData = Student::with([
        'department',
        'sections'
        //البحث عن طالب حسب id
    ])->findOrFail($student);
//ارسال البيانات لصفحة عرض تفاصيل الطالب
    return view('students.show', compact('studentData'));
}

    // عرض صفحة تعديل بيانات الطالب
    public function edit($student)
    {
        
        $studentData = Student::findOrFail($student);
        $departments = Department::all();

        return view('students.edit', compact('studentData', 'departments'));
    }


// استقبال التعديلات والتحقق منها وحفظها
public function update(UpdateStudentRequest $request, $student)
{
    // البحث عن الطالب المطلوب تعديله
    $studentData = Student::findOrFail($student);

    // الحصول على البيانات التي اجتازت التحقق فقط
    $validated = $request->validated();

    // تحديث بيانات الطالب
    $studentData->update($validated);

    // العودة إلى قائمة الطلاب مع رسالة نجاح
    return redirect()->route('students.index')
        ->with('success', 'Student updated successfully.');
}

// تعديل حالة الطالب

public function updateStatus(UpdateStudentStatusRequest $request, $student)
{
    $studentData = Student::findOrFail($student);

    $validated = $request->validated();

    $studentData->update($validated);

    return redirect()->route('students.show', $studentData->id)
        ->with('success', 'Student status updated successfully.');
}


   // حذف الطالب بعد التأكد من عدم تسجيله في أي شعبة
public function destroy($student)
{
    $studentData = Student::findOrFail($student);

    // التحقق من وجود شعب مسجل بها الطالب
    if ($studentData->sections()->exists()) {
        return redirect()->route('students.index')
            ->with('error', 'Cannot delete student because the student is registered in a section.');
    }

    // حذف الطالب إذا لم يكن مسجلاً في أي شعبة
    $studentData->delete();

    return redirect()->route('students.index')
        ->with('success', 'Student deleted successfully.');
}

// تسجيل الطالب في شعبة

public function enrollInSection(EnrollStudentInSectionRequest $request, $student)
{
    $studentData = Student::findOrFail($student);

    $validated = $request->validated();

    $section = Section::findOrFail($validated['section_id']);

    if ($studentData->sections()->where('sections.id', $section->id)->exists()) {
        return back()->with('error', 'Student is already registered in this section.');
    }

    if ($section->students()->count() >= $section->capacity) {
        return back()->with('error', 'Section is full.');
    }

    $studentData->sections()->attach($section->id, [
        'registration_date' => now()->toDateString(),
    ]);

    return redirect()->route('students.show', $studentData->id)
        ->with('success', 'Student registered successfully.');
}

}