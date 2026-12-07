<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // التحقق من وجود بيانات المستخدم في الجلسة
        if (
            !$request->session()->has('user_id') ||
            !$request->session()->has('user_role')
        ) {
            // إذا لم تكن بيانات الجلسة موجودة، نعيد المستخدم لتسجيل الدخول
            return redirect()->route('login');
        }

        // التحقق من أن المستخدم مسجل دخوله
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // التحقق من أن دور المستخدم مسموح له بالوصول
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Unauthorized action.');
        }

        // إذا اجتاز المستخدم جميع عمليات التحقق، نسمح له بمتابعة الطلب
        return $next($request);
    }
}
