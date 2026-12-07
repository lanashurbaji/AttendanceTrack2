<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLogin()
    {
         // إذا كان المستخدم مسجل الدخول، ننتقل مباشرة إلى Dashboard
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
        return view('auth.login');
    }

    // التحقق من اسم المستخدم وكلمة المرور
    public function login(LoginRequest $request)
    {
        // استرجاع البيانات التي اجتازت التحقق فقط
$credentials = $request->validated();
//Auth::attempt() تتحقق من بيانات الدخول
        if (Auth::attempt($credentials)) {

    // إعادة إنشاء معرف الجلسة لمنع Session Fixation
    $request->session()->regenerate();

    // تخزين معرف المستخدم في الجلسة
    session(['user_id' => Auth::id()]);

    // تخزين دور المستخدم في الجلسة
    session(['user_role' => Auth::user()->role]);

    return redirect()->route('dashboard');
}
// إظهار رسالة عند فشل تسجيل الدخول
        return back()->withErrors([
            'username' => 'Username or password is incorrect.',
        ])->onlyInput('username');
    }

    // تسجيل الخروج
    
public function logout(Request $request)
{
    // تسجيل خروج المستخدم من نظام المصادقة
    Auth::logout();

    // حذف جميع بيانات الجلسة
    $request->session()->invalidate();

    // إنشاء رمز CSRF جديد
    $request->session()->regenerateToken();

    // العودة إلى صفحة تسجيل الدخول مع رسالة وميضية
    return redirect()->route('login')
        ->with('success', 'You have been logged out successfully.');
}

}
