<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Constructor với middleware
    public function __construct()
    {
        // Áp dụng middleware 'guest' cho các method showLoginForm, showRegisterForm, login, register
        $this->middleware('guest')->except('logout');
    }

    // Hiển thị form đăng nhập
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        // Validate dữ liệu đầu vào
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Xác định loại đăng nhập (username hoặc email)
        $loginType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        $credentials = [
            $loginType => $request->username,
            'password' => $request->password
        ];

        // Thực hiện đăng nhập
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Kiểm tra trạng thái tài khoản
            if (!$user->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Tài khoản của bạn chưa được kích hoạt. Vui lòng chờ quản lý duyệt.'
                ])->withInput();
            }

            // Chuyển hướng theo role
            return redirect()->intended($this->redirectTo());
        }

        return back()->withErrors([
            'username' => 'Thông tin đăng nhập không chính xác.',
        ])->withInput();
    }

    // Xác định đường dẫn chuyển hướng sau khi đăng nhập
    protected function redirectTo()
	{
		$user = Auth::user();
		if ($user->isAdmin()) {
			return '/admin/dashboard';
		} elseif ($user->isManager()) {
			return '/manager/dashboard';
		}
		return '/student/dashboard';
	}

    // Hiển thị form đăng ký
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|unique:users|min:3|max:50|regex:/^[a-zA-Z0-9_]+$/',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:15|regex:/^[0-9+\-\s]+$/',
            'student_id' => 'required|string|unique:users|max:20',
        ], [
            'username.regex' => 'Tên đăng nhập chỉ được chứa chữ cái, số và dấu gạch dưới.',
            'phone.regex' => 'Số điện thoại không hợp lệ.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'student_id.unique' => 'Mã số sinh viên đã tồn tại trong hệ thống.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Tạo user mới
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'student_id' => $request->student_id,
            'role' => 'student',
            'status' => 'pending', // Chờ duyệt từ quản lý
        ]);

        return redirect()->route('login')
            ->with('success', 'Đăng ký thành công! Vui lòng chờ quản lý duyệt tài khoản. Bạn sẽ nhận được email thông báo khi tài khoản được kích hoạt.');
    }

    // Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}