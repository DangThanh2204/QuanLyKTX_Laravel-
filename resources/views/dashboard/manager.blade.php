@extends('layouts.dashboard')

@section('title', 'Manager Dashboard - KTX')
@section('header-title', 'Quản lý ký túc xá')

@section('sidebar-content')
<a href="{{ route('manager.dashboard') }}" class="flex items-center px-4 py-2 bg-blue-700 text-white">
    <i class="fas fa-tachometer-alt mr-3"></i>
    <span>Dashboard</span>
</a>
<a href="{{ route('manager.rooms') }}" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-bed mr-3"></i>
    <span>Quản lý phòng</span>
</a>
<a href="{{ route('manager.students') }}" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-users mr-3"></i>
    <span>Quản lý sinh viên</span>
</a>
<a href="{{ route('manager.payments') }}" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-money-bill-wave mr-3"></i>
    <span>Quản lý thanh toán</span>
</a>
<a href="{{ route('manager.issues') }}" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-tools mr-3"></i>
    <span>Xử lý sự cố</span>
</a>
<a href="{{ route('manager.notifications') }}" class="flex items-center px-4 py-2 text-blue-200 hover:bg-blue-700">
    <i class="fas fa-bell mr-3"></i>
    <span>Thông báo</span>
</a>
@endsection

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Sinh viên</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['totalStudents'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-bed text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Phòng đã thuê</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['occupiedRooms'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-tools text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Phòng bảo trì</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['maintenanceRooms'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Yêu cầu chờ</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['pendingRequests'] }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Manager Sections -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Quản lý nhanh</h3>
        <div class="space-y-3">
            <a href="{{ route('manager.rooms') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-bed text-blue-600 mr-3"></i>
                <span>Phân phòng</span>
            </a>
            <a href="{{ route('manager.payments') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-money-check text-green-600 mr-3"></i>
                <span>Xác nhận thanh toán</span>
            </a>
            <a href="{{ route('manager.issues') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-tools text-orange-600 mr-3"></i>
                <span>Xử lý sự cố</span>
            </a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thông báo quan trọng</h3>
        <div class="space-y-4">
            <div class="border-l-4 border-blue-500 pl-4">
                <p class="font-medium">Lịch cúp điện</p>
                <p class="text-sm text-gray-600">Từ 8:00 - 12:00 ngày 15/12</p>
            </div>
            <div class="border-l-4 border-green-500 pl-4">
                <p class="font-medium">Hạn đóng tiền phòng</p>
                <p class="text-sm text-gray-600">Hạn chót: 25/12/2024</p>
            </div>
            <div class="border-l-4 border-red-500 pl-4">
                <p class="font-medium">Kiểm tra phòng</p>
                <p class="text-sm text-gray-600">Từ 25-30/12/2024</p>
            </div>
        </div>
    </div>
</div>
@endsection