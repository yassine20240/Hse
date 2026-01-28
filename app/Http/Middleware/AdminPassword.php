<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminPassword
{
    public function handle(Request $request, Closure $next)
    {
        // تحقق إذا تم إدخال كلمة المرور في الجلسة
        if (!$request->session()->has('admin_authenticated')) {
            return redirect()->route('admin.adminLogin'); // أرسل للفورم
        }
        return $next($request);
    }
}
