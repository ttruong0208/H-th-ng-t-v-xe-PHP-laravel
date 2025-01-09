<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            // Lấy thông tin người dùng từ Google
            $user = Socialite::driver('google')->user();

            // Kiểm tra xem người dùng đã tồn tại trong database chưa
            $findUser = User::where('google_id', $user->id)->orWhere('email', $user->email)->first();
            if ($findUser) {
                $token = $findUser->createToken('api_token')->plainTextToken;
                // Cập nhật avatar nếu chưa có
                if (empty($findUser->avatar)) {
                    $findUser->avatar = $user->avatar;
                    $findUser->save();
                }

                // Update user_id cho bookings
                Booking::where('customer_email', $findUser->email)->update(['user_id' => $findUser->id]);

                // Nếu đã tồn tại, đăng nhập và chuyển hướng
                Auth::login($findUser);
                $redirectUrl = $request->session()->pull('redirect_url', '/');
                return redirect($redirectUrl)->cookie('api_token', $token, 60 * 24); // Lưu token vào cookie // Lưu token vào cookie
            } else {
                // Nếu chưa tồn tại, tạo người dùng mới
                $newUser = User::updateOrCreate(
                    [
                        'email' => $user->email
                    ],
                    [
                        'name' => $user->name,
                        'role' => config('apps.common.role.user'),
                        'google_id' => $user->id,
                        'avatar' => $user->avatar,
                        'password' => bcrypt('12345678')
                    ]
                );
                $newUser->credit()->create([
                    'credit' => 1,
                    'expire' => now()->addWeeks(),
                ]);

                $token = $newUser->createToken('api_token')->plainTextToken;

                // Đăng nhập người dùng vừa tạo
                Auth::login($newUser);
                $redirectUrl = $request->session()->pull('redirect_url', '/');
                return redirect($redirectUrl)->cookie('api_token', $token, 60 * 24);
            }
        } catch (Exception $e) {
            // Log lỗi chi tiết vào file logs
            Log::error('Google login error: ' . $e->getMessage());

            // Chuyển hướng người dùng về trang login với thông báo lỗi
            return redirect('/')->with('error', 'Đăng nhập bằng Google thất bại. Vui lòng thử lại sau.');
        }
    }
}
