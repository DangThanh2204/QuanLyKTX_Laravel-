@extends('layouts.dashboard')

@section('title', 'Chi tiết người dùng - KTX')
@section('header-title', 'Chi tiết người dùng')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Thông tin người dùng</h2>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin cơ bản</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Họ và tên:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->full_name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Tên đăng nhập:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->username }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Số điện thoại:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->phone ?? 'Chưa cập nhật' }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Account Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin tài khoản</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Mã sinh viên:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->student_id }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Vai trò:</label>
                        <span class="mt-1 inline-flex px-2 text-xs font-semibold rounded-full 
                            @if($user->role == 'admin') bg-purple-100 text-purple-800
                            @elseif($user->role == 'manager') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            @if($user->role == 'admin') Quản trị viên
                            @elseif($user->role == 'manager') Quản lý
                            @else Sinh viên @endif
                        </span>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Trạng thái:</label>
                        <span class="mt-1 inline-flex px-2 text-xs font-semibold rounded-full 
                            @if($user->status == 'active') bg-green-100 text-green-800
                            @elseif($user->status == 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($user->status == 'active') Đã kích hoạt
                            @elseif($user->status == 'pending') Chờ duyệt
                            @else Đã khóa @endif
                        </span>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Ngày đăng ký:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Thao tác</h3>
            <div class="flex space-x-3">
                @if($user->status == 'pending')
                <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        <i class="fas fa-check mr-2"></i>Duyệt tài khoản
                    </button>
                </form>
                @endif
                
                <form action="{{ route('admin.users.updateStatus', $user) }}" method="POST">
                    @csrf
                    <select name="status" class="border rounded px-3 py-2 mr-2" onchange="this.form.submit()">
                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Kích hoạt</option>
                        <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Khóa</option>
                        <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    </select>
                </form>
                
                <a href="{{ route('admin.users.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    <i class="fas fa-arrow-left mr-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>
</div>
@endsection