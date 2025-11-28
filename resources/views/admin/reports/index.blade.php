@extends('layouts.dashboard')

@section('title', 'Báo cáo & Thống kê - KTX')
@section('header-title', 'Báo cáo & Thống kê')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tổng doanh thu</p>
                <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalRevenue) }} VNĐ</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-chart-line text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tỷ lệ lấp đầy</p>
                <p class="text-2xl font-semibold text-gray-900">{{ number_format($roomOccupancyRate, 1) }}%</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-user-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Chờ duyệt</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $pendingRegistrations }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-bed text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Phòng bảo trì</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $maintenanceRooms ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Registrations -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Đăng ký mới nhất</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentRegistrations as $user)
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            @if($user->avatar)
                                <img class="h-10 w-10 rounded-full" src="{{ $user->avatar_url }}" alt="">
                            @else
                                <div class="h-10 w-10 bg-blue-500 rounded-full flex items-center justify-center text-white">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">{{ $user->full_name }}</div>
                            <div class="text-sm text-gray-500">{{ $user->student_id }}</div>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $user->created_at->format('d/m') }}
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-users text-3xl mb-3"></i>
                <p>Chưa có đăng ký mới</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- System Status -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Trạng thái hệ thống</h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Tổng người dùng</span>
                <span class="font-semibold">{{ $totalUsers ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Tổng phòng</span>
                <span class="font-semibold">{{ $totalRooms ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Phòng đang sử dụng</span>
                <span class="font-semibold">{{ $occupiedRooms ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Phòng trống</span>
                <span class="font-semibold text-green-600">{{ $availableRooms ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Hệ thống</span>
                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <i class="fas fa-circle text-green-500 mr-1 text-xs"></i>
                    Hoạt động tốt
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="mt-6 bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Xuất báo cáo</h3>
    <div class="flex space-x-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-file-excel mr-2"></i>Excel
        </button>
        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            <i class="fas fa-file-pdf mr-2"></i>PDF
        </button>
        <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            <i class="fas fa-print mr-2"></i>In báo cáo
        </button>
    </div>
</div>
@endsection