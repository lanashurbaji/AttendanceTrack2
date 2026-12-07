<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    // السماح بتنفيذ الطلب، لأن صلاحيات الوصول محمية عبر Middleware
    public function authorize(): bool
    {
        return true;
    }

    // قواعد التحقق عند إضافة طالب جديد
    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:100',
            'university_id' => 'required|string|max:20|unique:students,university_id',
            'national_id' => 'required|string|max:20|unique:students,national_id',
            'birth_date' => 'required|date|before_or_equal:' . now()->subYears(17)->toDateString(),
            'phone' => 'required|string|max:15',
            'email' => 'nullable|email|max:100|unique:students,email',
            'department_id' => 'required|exists:departments,id',
            'academic_year' => 'required|in:1,2,3,4',
            'photo' => 'nullable|string|max:255',
        ];
    }
}
