@extends('layouts.dashboard')

@section('title', 'Student Dashboard - KTX')
@section('header-title', 'Trang cá nhân')

@section('sidebar-content')
<a href="{{ route('student.dashboard') }}" class="flex items-center px-4 py-2 bg-blue-700 text-white">
    <i class="fas fa-tachometer-alt mr-3"></i>
    <span>Dashboard</span>
</a>
<a href="" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-user mr-3"></i>
    <span>Thông tin cá nhân</span>
</a>
<a href="" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-bed mr-3"></i>
    <span>Thông tin phòng</span>
</a>
<a href="" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-money-bill-wave mr-3"></i>
    <span>Thanh toán</span>
</a>
<a href="" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-tools mr-3"></i>
    <span>Báo cáo sự cố</span>
</a>
<a href="" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-bell mr-3"></i>
    <span>Thông báo</span>
</a>
@endsection

@section('content')
<!-- Student Info -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thông tin cá nhân</h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-600">Họ tên:</span>
                <span class="font-medium">{{ $user->full_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">MSSV:</span>
                <span class="font-medium">{{ $user->student_id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Email:</span>
                <span class="font-medium">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">SĐT:</span>
                <span class="font-medium">{{ $user->phone ?? 'Chưa cập nhật' }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thông tin phòng</h3>
        @if($room)
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-600">Số phòng:</span>
                <span class="font-medium">{{ $room->room_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Loại phòng:</span>
                <span class="font-medium">{{ $room->room_type_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Giá phòng:</span>
                <span class="font-medium">{{ number_format($room->price) }} VNĐ</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Tình trạng:</span>
                <span class="font-medium text-green-600">Đang ở</span>
            </div>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-bed text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-500">Chưa có phòng</p>
            <a href="" class="text-blue-600 hover:text-blue-700 text-sm">
                Đăng ký phòng ngay
            </a>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Tình trạng thanh toán</h3>
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span>Tháng 12/2024</span>
                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Đã thanh toán</span>
            </div>
            <div class="flex justify-between items-center">
                <span>Tháng 1/2025</span>
                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Chờ thanh toán</span>
            </div>
            <div class="pt-2">
                <a href="" class="text-blue-600 hover:text-blue-700 text-sm">
                    Xem chi tiết thanh toán →
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thao tác nhanh</h3>
        <div class="space-y-3">
            <a href="/student/payments" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-money-check text-green-600 mr-3"></i>
                <span>Thanh toán trực tuyến</span>
            </a>
            <a href="/student/issues" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-tools text-orange-600 mr-3"></i>
                <span>Báo cáo sự cố</span>
            </a>
            <a href="/student/profile" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-edit text-blue-600 mr-3"></i>
                <span>Cập nhật thông tin</span>
            </a>
        </div>
    </div>

    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thông báo mới</h3>
        <div class="space-y-3">
            <div class="border-l-4 border-blue-500 pl-4">
                <p class="font-medium text-sm">Lịch cúp điện</p>
                <p class="text-xs text-gray-600">Từ 8:00 - 12:00 ngày 15/12</p>
            </div>
            <div class="border-l-4 border-green-500 pl-4">
                <p class="font-medium text-sm">Hoạt động tập thể</p>
                <p class="text-xs text-gray-600">Thi đua phòng sạch tháng 12</p>
            </div>
            <div class="border-l-4 border-red-500 pl-4">
                <p class="font-medium text-sm">Hạn đóng tiền</p>
                <p class="text-xs text-gray-600">Hạn chót: 25/12/2024</p>
            </div>
        </div>
    </div>
</div>
@endsection