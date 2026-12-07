<?php

namespace App\Http\Controllers;

// استدعاء الكلاسات اللازمة
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Department;
use App\Models\Semester;
use App\Models\User;

class CourseController extends Controller
{
    /**
     * دالة مساعدة (Helper Function) لجلب البيانات للقوائم المنسدلة (Dropdowns).
     * نستخدمها في صفحات الإضافة والتعديل حتى لا نكرر الكود.
     */
    private function lists()
    {
        return [
            'departments' => Department::pluck('department_name', 'id'), // جلب الأقسام (الاسم، المعرف)
            'semesters' => Semester::pluck('semester_name', 'id'), // جلب الفصول (لاحظ أن الاسم في قاعدة البيانات هو name)
            'instructors' => User::pluck('name', 'id'), // جلب المدرسين (لاحظ أن الاسم في قاعدة البيانات هو full_name)
            'allCourses' => Course::pluck('course_name', 'id'), // جلب المواد لاستخدامها في (المتطلب السابق)
        ];
    }

    /**
     * قواعد التحقق (Validation Rules) من المدخلات.
     * نمرر المتغير $id (اختياري) لتجاهل المادة الحالية عند التعديل.
     */
    private function rules($id = null)
    {
        return [
            'course_name' => 'required|string|min:3|max:100', // إجباري، نص، بين 3 و 100 حرف
            // إجباري، وفريد في جدول courses (إلا إذا كنا نعدل المادة نفسها)
            'course_code' => 'required|string|unique:courses,course_code' . ($id ? ',' . $id : ''),
            'credit_hours' => 'required|integer|min:1|max:6', // إجباري، رقم صحيح، بين 1 و 6
            'department_id' => 'required|exists:departments,id', // إجباري، ويجب أن يكون موجوداً في جدول الأقسام
            'semester_id' => 'required|exists:semesters,id', // إجباري، ويجب أن يكون موجوداً في جدول الفصول
            'instructor_id' => 'required|exists:users,id', // إجباري، ويجب أن يكون موجوداً في جدول المستخدمين
            'academic_year' => 'required|integer|min:1|max:4', // إجباري، رقم بين 1 و 4
            'prerequisite_id' => 'nullable|exists:courses,id', // اختياري (يمكن أن يكون فارغاً)، وإذا تم اختياره يجب أن يكون مادة موجودة
            'description' => 'nullable|string|max:500', // اختياري، نص، لا يزيد عن 500 حرف
        ];
    }

    /**
     * 1. عرض قائمة المواد (مع إمكانية البحث).
     */
    public function index(Request $request)
    {
        // استخدام with() لجلب العلاقات (القسم، الفصل) مسبقاً لتجنب مشكلة N+1
        $query = Course::with(['department', 'semester']);

        // إذا كان هناك كلمة بحث، نقوم بفلترة النتائج
        if ($request->filled('search')) {
            $query->where('course_name', 'like', '%' . $request->search . '%')
                  ->orWhere('course_code', 'like', '%' . $request->search . '%');
        }

        $courses = $query->get(); // تنفيذ الاستعلام وجلب النتائج
        $title = 'قائمة المواد'; // عنوان الصفحة

        // تمرير البيانات للواجهة باستخدام compact() ودمجها مع القوائم المنسدلة
        return view('courses.index', array_merge(compact('courses', 'title'), $this->lists()));
    }

    /**
     * 2. عرض نموذج إضافة مادة جديدة.
     */
    public function create()
    {
        $title = 'إضافة مادة';
        // نمرر فقط القوائم المنسدلة لأننا لا نحتاج بيانات مادة حالية
        return view('courses.create', array_merge(compact('title'), $this->lists()));
    }

    /**
     * 3. حفظ المادة الجديدة في قاعدة البيانات.
     */
    public function store(Request $request)
    {
        // 1. التحقق من صحة البيانات المدخلة
        $request->validate($this->rules());

        // 2. إنشاء سجل جديد في جدول المواد
        Course::create([
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'credit_hours' => $request->credit_hours,
            'department_id' => $request->department_id,
            'semester_id' => $request->semester_id,
            'instructor_id' => $request->instructor_id,
            'academic_year' => $request->academic_year,
            'prerequisite_id' => $request->prerequisite_id,
            'description' => $request->description,
        ]);
// 3. إعادة التوجيه لصفحة القائمة مع رسالة نجاح
        return redirect()->route('courses.index')->with('success', 'تم إضافة المادة بنجاح');
    }

    /**
     * 4. عرض تفاصيل مادة واحدة.
     */
    public function show($id)
    {
        // جلب المادة مع كافة العلاقات المرتبطة بها (القسم، الفصل، المدرس، المتطلب السابق)
        $course = Course::with(['department', 'semester', 'instructor', 'prerequisite'])->findOrFail($id);
        $title = 'تفاصيل المادة: ' . $course->course_name;

        // نمرر المتغير $course للواجهة
        return view('courses.show', array_merge(compact('course', 'title'), $this->lists()));
    }

    /**
     * 5. عرض نموذج تعديل بيانات مادة.
     */
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $title = 'تعديل المادة: ' . $course->course_name;

        return view('courses.edit', array_merge(compact('course', 'title'), $this->lists()));
    }

    /**
     * 6. تحديث بيانات المادة في قاعدة البيانات.
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        
        // نمرر الـ $id لقواعد التحقق لتتجاهل المادة الحالية عند التحقق من رمز المادة (course_code)
        $request->validate($this->rules($id));

        // تحديث البيانات
        $course->update([
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'credit_hours' => $request->credit_hours,
            'department_id' => $request->department_id,
            'semester_id' => $request->semester_id,
            'instructor_id' => $request->instructor_id,
            'academic_year' => $request->academic_year,
            'prerequisite_id' => $request->prerequisite_id,
            'description' => $request->description,
        ]);

        return redirect()->route('courses.show', $id)->with('success', 'تم تحديث المادة بنجاح');
    }

    /**
     * 7. حذف المادة من قاعدة البيانات.
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        
        return redirect()->route('courses.index')->with('success', 'تم حذف المادة بنجاح');
    }

    /**
     * 8. تغيير حالة المادة (مفعلة / معطلة).
     */
    public function toggleStatus($id)
{
    $course = Course::findOrFail($id);
    
    // التعديل هنا: استخدام شرط صريح بدلاً من علامة النفي
    $newStatus = ($course->status == 'active') ? 'inactive' : 'active';
    
    $course->update(['status' => $newStatus]); 
    
    return redirect()->back()->with('success', 'تم تغيير حالة المادة بنجاح');
}
}




// بداية كود الوظيفة الأولى

    // بيانات وهمية: 5 مواد
   /* private $courses = [
        ['id'=>1,'course_name'=>'برمجة الويب 2','course_code'=>'CS301','credit_hours'=>3,'department_id'=>1,'instructor_id'=>2,'semester_id'=>1,'academic_year'=>3,'description'=>'تطوير تطبيقات الويب بـ Laravel','prerequisite_id'=>2,'status'=>'active'],
        ['id'=>2,'course_name'=>'قواعد البيانات','course_code'=>'CS201','credit_hours'=>3,'department_id'=>1,'instructor_id'=>3,'semester_id'=>1,'academic_year'=>2,'description'=>'أساسيات SQL','prerequisite_id'=>null,'status'=>'active'],
        ['id'=>3,'course_name'=>'هياكل المعطيات','course_code'=>'CS202','credit_hours'=>4,'department_id'=>3,'instructor_id'=>2,'semester_id'=>2,'academic_year'=>2,'description'=>null,'prerequisite_id'=>null,'status'=>'active'],
        ['id'=>4,'course_name'=>'الشبكات','course_code'=>'NE301','credit_hours'=>3,'department_id'=>2,'instructor_id'=>3,'semester_id'=>2,'academic_year'=>3,'description'=>'مقدمة في الشبكات','prerequisite_id'=>null,'status'=>'inactive'],
        ['id'=>5,'course_name'=>'هندسة البرمجيات','course_code'=>'SE401','credit_hours'=>2,'department_id'=>1,'instructor_id'=>2,'semester_id'=>3,'academic_year'=>4,'description'=>null,'prerequisite_id'=>1,'status'=>'active'],
    ];

    private function departments() { return [1=>'هندسة معلوماتية', 2=>'هندسة اتصالات', 3=>'علوم حاسوب']; }
    private function semesters()   { return [1=>'أول', 2=>'ثاني', 3=>'صيفي']; }
    private function instructors() { return [2=>'د. أحمد', 3=>'د. سارة']; }

    // بيانات القوائم المنسدلة
    private function lists()
    {
        return [
            'departments' => $this->departments(),
            'semesters'   => $this->semesters(),
            'instructors' => $this->instructors(),
            'allCourses'  => collect($this->courses)->pluck('course_name', 'id'),
        ];
    }

    // قواعد التحقق
    private function rules()
    {
        return [
            'course_name'     => 'required|string|min:3|max:100',
            'course_code'     => ['required', 'regex:/^[A-Z]{2,4}[0-9]{3}$/'],
            'credit_hours'    => 'required|integer|min:1|max:6',
            'department_id'   => 'required|in:1,2,3',
            'instructor_id'   => 'required|in:2,3',
            'semester_id'     => 'required|in:1,2,3',
            'academic_year'   => 'required|integer|min:1',
            'description'     => 'nullable|string|max:500',
            'prerequisite_id' => 'nullable|in:1,2,3,4,5',
        ];
    }

    private function findOrAbort($id)
    {
        $course = collect($this->courses)->firstWhere('id', (int)$id);
        if (!$course) abort(404, 'المادة غير موجودة');
        return $course;
    }

    // عرض القائمة مع الفلاتر
    public function index(Request $request)
    {
        $courses = collect($this->courses)
            ->when($request->department_id, fn($c, $v) => $c->where('department_id', (int)$v))
            ->when($request->semester_id,   fn($c, $v) => $c->where('semester_id', (int)$v))
            ->when($request->instructor_id, fn($c, $v) => $c->where('instructor_id', (int)$v))
            ->when($request->academic_year, fn($c, $v) => $c->where('academic_year', (int)$v));

        $title = 'قائمة المواد';
        return view('courses.index', array_merge(compact('courses', 'title'), $this->lists()));
    }

    public function create()
    {
        $title = 'إضافة مادة';
        return view('courses.create', array_merge(compact('title'), $this->lists()));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules());
        // لاحقاً: Course::create($validated);
        return redirect()->route('courses.index')->with('success', 'تمت إضافة المادة بنجاح');
    }public function show($id)
    {
        $course = $this->findOrAbort($id);
        $sections = ['شعبة 1', 'شعبة 2']; // شعب وهمية
        $title = 'تفاصيل: ' . $course['course_name'];
        return view('courses.show', array_merge(compact('course', 'sections', 'title'), $this->lists()));
    }

    public function edit($id)
    {
        $course = $this->findOrAbort($id);
        $title = 'تعديل: ' . $course['course_name'];
        return view('courses.edit', array_merge(compact('course', 'title'), $this->lists()));
    }

    public function update(Request $request, $id)
    {
        $this->findOrAbort($id);
        $request->validate($this->rules());
        // لاحقاً: Course::find($id)->update($validated);
        return redirect()->route('courses.show', $id)->with('success', 'تم تحديث المادة بنجاح');
    }

    // تغيير الحالة (للمدير)
    public function toggleStatus($id)
    {
        $this->findOrAbort($id);
        return back()->with('success', 'تم تغيير حالة المادة');
    }

    // حذف (للمدير) بشرط عدم الارتباط بشعبة أو محاضرة
    public function destroy($id)
    {
        $this->findOrAbort($id);
        $hasLinks = in_array((int)$id, [1, 2]); // محاكاة: المادتان 1 و2 مرتبطتان بشعب
        if ($hasLinks) {
            return back()->withErrors('لا يمكن حذف مادة مرتبطة بشعبة أو محاضرة');
        }
        return redirect()->route('courses.index')->with('success', 'تم حذف المادة بنجاح');
    }}*/
