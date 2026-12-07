<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // السماح بتنفيذ طلب تسجيل الدخول
    public function authorize(): bool
    {
        return true;
    }

    // قواعد التحقق من بيانات تسجيل الدخول
    public function rules(): array
    {
        return [
            'username' => 'required',
            'password' => 'required',
        ];
    }
}
