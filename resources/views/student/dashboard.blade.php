@extends('layouts.student')

@section('title', 'Student Dashboard - KTX')
@section('header-title', 'Dashboard Sinh Viên')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-door-open text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Phòng hiện tại</p>
                <p class="text-2xl font-semibold text-gray-900">
                    @if($room)
                        {{ $room->room_number }}
                    @else
                        Chưa có
                    @endif
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Thanh toán chờ</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['pendingPayments'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-exclamation-circle text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Sự cố đang xử lý</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['activeIssues'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-bell text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Thông báo mới</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['unreadNotifications'] }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Hành động nhanh</h3>
        <div class="space-y-3">
            @if(!$room)
            <a href="{{ route('student.room-registration') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-bed text-green-600 mr-3"></i>
                <span>Đăng ký phòng mới</span>
            </a>
            @else
            <a href="{{ route('student.room') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                <span>Xem thông tin phòng</span>
            </a>
            @endif
            
            <a href="{{ route('student.issues') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-comment-medical text-orange-600 mr-3"></i>
                <span>Gửi phản ánh mới</span>
            </a>
            
            <a href="{{ route('student.payments') }}" class="flex items-center p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-credit-card text-purple-600 mr-3"></i>
                <span>Xem lịch sử thanh toán</span>
            </a>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Hoạt động gần đây</h3>
        <div class="space-y-4">
            @if($room)
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                <span>Đã đăng ký phòng {{ $room->room_number }}</span>
            </div>
            @endif
            
            @if($stats['pendingPayments'] > 0)
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-clock text-yellow-500 mr-2"></i>
                <span>{{ $stats['pendingPayments'] }} thanh toán đang chờ</span>
            </div>
            @endif
            
            @if($stats['activeIssues'] > 0)
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-tools text-orange-500 mr-2"></i>
                <span>{{ $stats['activeIssues'] }} sự cố đang xử lý</span>
            </div>
            @endif
            
            @if($stats['unreadNotifications'] > 0)
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-bell text-purple-500 mr-2"></i>
                <span>{{ $stats['unreadNotifications'] }} thông báo mới</span>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Recent Sections -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <!-- Recent Payments -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thanh toán gần đây</h3>
        <div class="space-y-3">
            @forelse($recentPayments as $payment)
            <div class="flex items-center justify-between p-3 border rounded-lg">
                <div>
                    <p class="font-medium text-sm">{{ $payment->payment_type_name }}</p>
                    <p class="text-xs text-gray-500">{{ $payment->month }}</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-sm">{{ number_format($payment->amount) }} VNĐ</p>
                    <span class="text-xs px-2 py-1 rounded-full 
                        @if($payment->status == 'paid') bg-green-100 text-green-800
                        @elseif($payment->status == 'overdue') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ $payment->status_name }}
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center py-4 text-gray-500">
                <i class="fas fa-money-bill-wave text-2xl mb-2"></i>
                <p class="text-sm">Chưa có thanh toán nào</p>
            </div>
            @endforelse
        </div>
        @if($recentPayments->count() > 0)
        <div class="mt-4 text-center">
            <a href="{{ route('student.payments') }}" class="text-green-600 hover:text-green-800 text-sm">
                Xem tất cả thanh toán →
            </a>
        </div>
        @endif
    </div>

    <!-- Recent Feedbacks -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Phản ánh gần đây</h3>
        <div class="space-y-3">
            @forelse($recentFeedbacks as $feedback)
            <div class="p-3 border rounded-lg">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-sm font-medium text-gray-900">{{ Str::limit($feedback->title, 30) }}</h4>
                    <span class="text-xs px-2 py-1 rounded-full 
                        @if($feedback->priority == 'urgent') bg-red-100 text-red-800
                        @elseif($feedback->priority == 'high') bg-orange-100 text-orange-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ $feedback->priority_name }}
                    </span>
                </div>
                <p class="text-xs text-gray-600 mb-2">{{ Str::limit($feedback->description, 50) }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">{{ $feedback->created_at->format('d/m') }}</span>
                    <span class="text-xs px-2 py-1 rounded-full 
                        @if($feedback->status == 'resolved') bg-green-100 text-green-800
                        @elseif($feedback->status == 'in_progress') bg-blue-100 text-blue-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ $feedback->status_name }}
                    </span>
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
            <a href="{{ route('student.issues') }}" class="text-green-600 hover:text-green-800 text-sm">
                Xem tất cả phản ánh →
            </a>
        </div>
        @endif
    </div>

    <!-- Recent Notifications -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Thông báo mới</h3>
        <div class="space-y-3">
            @forelse($notifications as $notification)
            <div class="p-3 border rounded-lg">
                <div class="flex items-start mb-2">
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium mr-2">
                        {{ $notification->type_name }}
                    </span>
                    <span class="text-xs text-gray-500">{{ $notification->created_at->format('d/m H:i') }}</span>
                </div>
                <h4 class="text-sm font-medium text-gray-900 mb-1">{{ $notification->title }}</h4>
                <p class="text-xs text-gray-600">{{ Str::limit($notification->content, 60) }}</p>
            </div>
            @empty
            <div class="text-center py-4 text-gray-500">
                <i class="fas fa-bell-slash text-2xl mb-2"></i>
                <p class="text-sm">Không có thông báo mới</p>
            </div>
            @endforelse
        </div>
        @if($notifications->count() > 0)
        <div class="mt-4 text-center">
            <a href="{{ route('student.notifications') }}" class="text-green-600 hover:text-green-800 text-sm">
                Xem tất cả thông báo →
            </a>
        </div>
        @endif
    </div>
</div>
@endsection