<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra xem đã đăng nhập chưa và có phải role = 1 (Admin) không
        if (Auth::check() && Auth::user()->role == 1) {
            return $next($request); // Cho phép đi tiếp vào trang Admin
        }

        // Nếu không phải Admin thì đẩy về trang chủ
        return redirect('/')->with('error', 'Bạn không có quyền truy cập trang quản trị!');
    }
}
