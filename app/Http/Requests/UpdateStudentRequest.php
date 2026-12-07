<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    // السماح بتنفيذ الطلب، لأن صلاحيات الوصول محمية عبر Middleware
    public function authorize(): bool
    {
        return true;
    }

    // قواعد التحقق عند تعديل بيانات الطالب
    public function rules(): array
    {
        // الحصول على رقم الطالب من المسار
        $studentId = $this->route('student');

        return [
            'full_name' => 'required|string|max:100',

            // استثناء الطالب الحالي من فحص التكرار
            'university_id' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'university_id')->ignore($studentId),
            ],

            'national_id' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'national_id')->ignore($studentId),
            ],

            'birth_date' => 'required|date|before_or_equal:' . now()->subYears(17)->toDateString(),
            'phone' => 'required|string|max:15',

            // البريد اختياري، ويجب ألا يكون مستخدماً عند طالب آخر
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('students', 'email')->ignore($studentId),
            ],

            'department_id' => 'required|exists:departments,id',
            'academic_year' => 'required|in:1,2,3,4',
            'photo' => 'nullable|string|max:255',
        ];
    }
}
