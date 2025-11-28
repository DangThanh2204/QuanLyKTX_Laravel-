@extends('layouts.auth')

@section('title', 'Đăng ký - Hệ Thống Quản Lý KTX')
@section('auth-title', 'Đăng ký tài khoản')
@section('auth-description', 'Tạo tài khoản để sử dụng hệ thống')

@section('auth-content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div>
            <label for="username" class="block text-gray-700 font-semibold mb-2">
                <i class="fas fa-user mr-2"></i>Tên đăng nhập *
            </label>
            <input type="text" 
                   id="username" 
                   name="username" 
                   value="{{ old('username') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   required
                   placeholder="username">
        </div>

        <div>
            <label for="student_id" class="block text-gray-700 font-semibold mb-2">
                <i class="fas fa-id-card mr-2"></i>Mã số sinh viên *
            </label>
            <input type="text" 
                   id="student_id" 
                   name="student_id" 
                   value="{{ old('student_id') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   required
                   placeholder="MSSV">
        </div>
    </div>

    <div class="mb-4">
        <label for="email" class="block text-gray-700 font-semibold mb-2">
            <i class="fas fa-envelope mr-2"></i>Email *
        </label>
        <input type="email" 
               id="email" 
               name="email" 
               value="{{ old('email') }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               required
               placeholder="email@example.com">
    </div>

    <div class="mb-4">
        <label for="full_name" class="block text-gray-700 font-semibold mb-2">
            <i class="fas fa-signature mr-2"></i>Họ và tên *
        </label>
        <input type="text" 
               id="full_name" 
               name="full_name" 
               value="{{ old('full_name') }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               required
               placeholder="Nguyễn Văn A">
    </div>

    <div class="mb-4">
        <label for="phone" class="block text-gray-700 font-semibold mb-2">
            <i class="fas fa-phone mr-2"></i>Số điện thoại
        </label>
        <input type="tel" 
               id="phone" 
               name="phone" 
               value="{{ old('phone') }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="0123 456 789">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label for="password" class="block text-gray-700 font-semibold mb-2">
                <i class="fas fa-lock mr-2"></i>Mật khẩu *
            </label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   required
                   placeholder="Ít nhất 6 ký tự">
        </div>

        <div>
            <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">
                <i class="fas fa-lock mr-2"></i>Xác nhận mật khẩu *
            </label>
            <input type="password" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   required
                   placeholder="Nhập lại mật khẩu">
        </div>
    </div>

    <div class="mb-6">
        <label class="flex items-start">
            <input type="checkbox" name="terms" class="form-checkbox h-4 w-4 text-blue-600 mt-1" required>
            <span class="ml-2 text-gray-700 text-sm">
                Tôi đồng ý với <a href="#" class="text-blue-600 hover:text-blue-700">Điều khoản sử dụng</a> 
                và <a href="#" class="text-blue-600 hover:text-blue-700">Chính sách bảo mật</a>
            </span>
        </label>
    </div>

    <button type="submit" 
            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
        <i class="fas fa-user-plus mr-2"></i>Đăng ký tài khoản
    </button>
</form>

<div class="text-center mt-6">
    <p class="text-gray-600">
        Đã có tài khoản? 
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
            Đăng nhập ngay
        </a>
    </p>
</div>
@endsection