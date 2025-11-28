@extends('layouts.auth')

@section('title', 'Đăng nhập - Hệ Thống Quản Lý KTX')
@section('auth-title', 'Đăng nhập')
@section('auth-description', 'Đăng nhập vào tài khoản của bạn')

@section('auth-content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <div class="mb-4">
        <label for="username" class="block text-gray-700 font-semibold mb-2">
            <i class="fas fa-user mr-2"></i>Tên đăng nhập hoặc Email
        </label>
        <input type="text" 
               id="username" 
               name="username" 
               value="{{ old('username') }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               required 
               autofocus
               placeholder="Nhập username hoặc email">
    </div>

    <div class="mb-6">
        <label for="password" class="block text-gray-700 font-semibold mb-2">
            <i class="fas fa-lock mr-2"></i>Mật khẩu
        </label>
        <input type="password" 
               id="password" 
               name="password" 
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               required
               placeholder="Nhập mật khẩu">
    </div>

    <div class="flex items-center justify-between mb-6">
        <label class="flex items-center">
            <input type="checkbox" name="remember" class="form-checkbox h-4 w-4 text-blue-600">
            <span class="ml-2 text-gray-700">Ghi nhớ đăng nhập</span>
        </label>
        <a href="#" class="text-blue-600 hover:text-blue-700 text-sm">Quên mật khẩu?</a>
    </div>

    <button type="submit" 
            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
        <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
    </button>
</form>

<div class="text-center mt-6">
    <p class="text-gray-600">
        Chưa có tài khoản? 
        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
            Đăng ký ngay
        </a>
    </p>
</div>
@endsection