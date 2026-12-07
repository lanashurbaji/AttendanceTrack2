<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollStudentInSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'section_id' => 'required|exists:sections,id',
        ];
    }
}
