<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if current path is login page to prevent loop
        if ($request->route()->getName() === 'admin.login.index') {
            return $next($request);
        }

        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role == '2' || $user->role == '3') {
                return $next($request);
            } else {
                Auth::logout();
                $request->session()->forget('url.intended');
                toastr()->error('Tài khoản này không có quyền truy cập!');
                return redirect()->route('admin.login.index');
            }
        }

        // Store intended URL before redirect
        $request->session()->put('url.intended', $request->url());
        return redirect()->route('admin.login.index')
            ->with('error', 'Vui lòng đăng nhập để sử dụng!');
    }
}
