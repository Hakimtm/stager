<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // تحقق من وجود الـ 'test' في query string
        if ($request->has('test')) {
            return $next($request);  // السماح بالمرور
        }

        // إذا لم تكن موجودة، قم بإعادة التوجيه مع رسالة خطأ
        return redirect('/')->with('error', 'لا يوجد اختبار!');
    }
}
