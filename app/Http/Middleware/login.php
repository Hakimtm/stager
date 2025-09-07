<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class login
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // تحقق من وجود معلومات المستخدم في الجلسة
        if (!session()->has('user') && !session()->has('teacher') && !session()->has('admin')) {
            // إذا لم يكن موجودًا، نرجعه لصفحة تسجيل الدخول
            return redirect()->route('loginchild.create')->with('error', 'يجب تسجيل الدخول أولاً');
        }

        return $next($request); // إذا كان موجودًا، يتم متابعة الطلب
}
}
