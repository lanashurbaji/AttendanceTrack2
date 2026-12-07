<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
{
    // السماح بتنفيذ عملية التحقق
    public function authorize(): bool
    {
        return true;
    }

    // قواعد التحقق من البيانات
    public function rules(): array
    {
        return [
            'section_name' => 'required|string|max:50',
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'required|exists:users,id',
            'semester_id' => 'required|exists:semesters,id',
            'capacity' => 'required|integer|min:1',
        ];
    }
}