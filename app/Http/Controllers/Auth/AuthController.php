<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // ----- Google Login -----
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


    // ----- Login -----
    public function showLoginForm()
    {
        // Nếu chưa login thì show form
        if (!Auth::check()) {
            return view('auth.login');
        }
    
        // Nếu đã login mà là admin thì không cần login lại
        if (Auth::user()->role >= 2) {
            return redirect()->route('admin');
        }
    
        // Nếu đã login nhưng là user thường thì vẫn show form để login tk khác
        return view('auth.login');
    }
    


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            switch ($role) {
                case 3:
                case 2:
                    return redirect()->intended('/admin')->with('success', 'Đăng nhập thành công!');
                case 1:
                default:
                    return redirect()->intended('/')->with('success', 'Đăng nhập thành công!');
            }
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đăng xuất thành công!');
    }

    // ----- Register -----
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 1,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/login');
    }
}
