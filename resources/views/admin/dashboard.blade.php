@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - KTX')
@section('header-title', 'Quản trị hệ thống')

@section('sidebar-content')
@include('admin.partials.sidebar')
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
                <p class="text-sm font-medium text-gray-600">Tổng sinh viên</p>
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
                <p class="text-sm font-medium text-gray-600">Tổng phòng</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['totalRooms'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-door-open text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Phòng trống</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['availableRooms'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Chờ duyệt</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['pendingRegistrations'] }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Hành động nhanh</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.users.index') }}?status=pending" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-user-plus text-blue-600 mr-3"></i>
                <span>Duyệt đăng ký mới ({{ $stats['pendingRegistrations'] }})</span>
            </a>
            <a href="{{ route('admin.rooms.create') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-plus-circle text-green-600 mr-3"></i>
                <span>Thêm phòng mới</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                <i class="fas fa-chart-line text-purple-600 mr-3"></i>
                <span>Xem báo cáo</span>
            </a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Hoạt động gần đây</h3>
        <div class="space-y-3">
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-circle text-green-500 mr-2 text-xs"></i>
                <span>Hệ thống hoạt động bình thường</span>
            </div>
            @if($pendingUsers->count() > 0)
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-user-check text-blue-500 mr-2"></i>
                <span>{{ $pendingUsers->count() }} đăng ký mới cần duyệt</span>
            </div>
            @endif
            @if($maintenanceRooms->count() > 0)
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-bed text-orange-500 mr-2"></i>
                <span>{{ $maintenanceRooms->count() }} phòng cần bảo trì</span>
            </div>
            @endif
        </div>
    </div>
    <!-- Thêm sau phần Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- Recent Feedbacks -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Phản ánh mới nhất</h3>
        <div class="space-y-3">
            @forelse($recentFeedbacks as $feedback)
            <div class="flex items-start p-3 border rounded-lg hover:bg-gray-50">
                <div class="flex-shrink-0 mt-1">
                    <i class="fas fa-comment text-blue-500"></i>
                </div>
                <div class="ml-3 flex-1">
                    <div class="flex justify-between items-start">
                        <h4 class="text-sm font-medium text-gray-900">{{ $feedback->title }}</h4>
                        <span class="text-xs px-2 py-1 rounded-full 
                            @if($feedback->priority == 'urgent') bg-red-100 text-red-800
                            @elseif($feedback->priority == 'high') bg-orange-100 text-orange-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ $feedback->priority_name }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Phòng {{ $feedback->room->room_number }} • {{ $feedback->user->full_name }}</p>
                    <p class="text-xs text-gray-600 mt-2 line-clamp-2">{{ Str::limit($feedback->description, 80) }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-4 text-gray-500">
                <i class="fas fa-comments text-2xl mb-2"></i>
                <p class="text-sm">Chưa có phản ánh nào</p>
            </div>
            @endforelse
        </div>
        @if($recentFeedbacks->count() > 0)
        <div class="mt-4 text-center">
            <a href="{{ route('admin.feedbacks.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Xem tất cả phản ánh →
            </a>
        </div>
        @endif
    </div>

    <!-- System Overview -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Tổng quan hệ thống</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Phản ánh đang chờ:</span>
                <span class="font-semibold {{ $stats['pendingFeedbacks'] > 0 ? 'text-yellow-600' : 'text-gray-600' }}">
                    {{ $stats['pendingFeedbacks'] }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Phản ánh khẩn cấp:</span>
                <span class="font-semibold {{ $stats['urgentFeedbacks'] > 0 ? 'text-red-600' : 'text-gray-600' }}">
                    {{ $stats['urgentFeedbacks'] }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Thanh toán chờ xử lý:</span>
                <span class="font-semibold {{ $stats['pendingPayments'] > 0 ? 'text-yellow-600' : 'text-gray-600' }}">
                    {{ $stats['pendingPayments'] }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Đăng ký chờ duyệt:</span>
                <span class="font-semibold {{ $stats['pendingRegistrations'] > 0 ? 'text-blue-600' : 'text-gray-600' }}">
                    {{ $stats['pendingRegistrations'] }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection