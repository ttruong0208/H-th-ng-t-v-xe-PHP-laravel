<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $roleRequired
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ?string $roleRequired = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập!');
        }

        $user = Auth::user();

        // Kiểm tra nếu vai trò của người dùng >= 2 (manager hoặc admin)
        if ($user->role < 2) {  // Cập nhật kiểm tra role >= 2
            return redirect()->route('login')->with('error', 'Bạn không có quyền truy cập vào trang này!');
        }

        return $next($request);
    }
}
