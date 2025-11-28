@extends('layouts.student')

@section('title', 'Thông báo - KTX')
@section('header-title', 'Thông báo hệ thống')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Thông báo từ ban quản lý</h2>
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-500">{{ $notifications->total() }} thông báo</span>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Bộ lọc -->
        <form method="GET" action="{{ route('student.notifications') }}" class="flex flex-wrap gap-4 mb-6">
            <select name="type" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" onchange="this.form.submit()">
                <option value="all" {{ request('type') == 'all' || !request('type') ? 'selected' : '' }}>Tất cả loại</option>
                <option value="electricity" {{ request('type') == 'electricity' ? 'selected' : '' }}>Lịch cúp điện</option>
                <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Thông báo thanh toán</option>
                <option value="maintenance" {{ request('type') == 'maintenance' ? 'selected' : '' }}>Bảo trì</option>
                <option value="general" {{ request('type') == 'general' ? 'selected' : '' }}>Thông báo chung</option>
            </select>
            
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Tất cả trạng thái</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Đã hết hạn</option>
            </select>
            
            <!-- Nút reset bộ lọc -->
            @if(request('type') || request('status'))
            <a href="{{ route('student.notifications') }}" class="px-3 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition text-sm">
                <i class="fas fa-times mr-1"></i>Xóa lọc
            </a>
            @endif
        </form>
        
        <!-- Kết quả lọc -->
        @if(request('type') || request('status'))
        <div class="mb-4 p-3 bg-green-50 rounded-lg">
            <p class="text-sm text-green-700">
                <i class="fas fa-filter mr-2"></i>
                Đang hiển thị: 
                @if(request('type') && request('type') != 'all')
                Loại: <strong>{{ match(request('type')) {
                    'electricity' => 'Lịch cúp điện',
                    'payment' => 'Thông báo thanh toán',
                    'maintenance' => 'Bảo trì',
                    'general' => 'Thông báo chung',
                    default => 'Tất cả'
                } }}</strong>
                @endif
                
                @if(request('status') && request('status') != 'all')
                {{ request('type') && request('type') != 'all' ? '| ' : '' }}
                Trạng thái: <strong>{{ match(request('status')) {
                    'active' => 'Đang hoạt động',
                    'inactive' => 'Đã hết hạn',
                    default => 'Tất cả'
                } }}</strong>
                @endif
            </p>
        </div>
        @endif
        
        <!-- Danh sách thông báo -->
        <div class="space-y-4">
            @forelse($notifications as $notification)
            <div class="border rounded-lg hover:shadow-md transition">
                <div class="p-4">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($notification->type == 'electricity') bg-yellow-100 text-yellow-800
                                @elseif($notification->type == 'payment') bg-green-100 text-green-800
                                @elseif($notification->type == 'maintenance') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800 @endif">
                                <i class="fas 
                                    @if($notification->type == 'electricity') fa-bolt
                                    @elseif($notification->type == 'payment') fa-money-bill-wave
                                    @elseif($notification->type == 'maintenance') fa-tools
                                    @else fa-info-circle @endif mr-2 text-xs">
                                </i>
                                {{ $notification->type_name }}
                            </span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-1 text-xs"></i>
                            {{ $notification->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $notification->title }}</h3>
                    
                    <div class="prose prose-sm max-w-none text-gray-700 mb-4">
                        {!! nl2br(e($notification->content)) !!}
                    </div>
                    
                    @if($notification->start_date || $notification->end_date)
                    <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                        @if($notification->start_date)
                        <div class="flex items-center">
                            <i class="fas fa-play-circle mr-2 text-green-500"></i>
                            <span>Bắt đầu: {{ $notification->start_date->format('d/m/Y H:i') }}</span>
                        </div>
                        @endif
                        
                        @if($notification->end_date)
                        <div class="flex items-center">
                            <i class="fas fa-stop-circle mr-2 text-red-500"></i>
                            <span>Kết thúc: {{ $notification->end_date->format('d/m/Y H:i') }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                    
                    <div class="flex justify-between items-center pt-3 border-t">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-user-shield mr-2 text-xs"></i>
                            Đăng bởi: {{ $notification->creator->full_name }}
                        </div>
                        
                        @php
                            $isActive = $notification->is_active && 
                                       (!$notification->end_date || $notification->end_date->isFuture());
                        @endphp
                        
                        @if(!$isActive)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-ban mr-1"></i>Đã hết hạn
                        </span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Đang hoạt động
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-bell-slash text-4xl mb-4 text-gray-300"></i>
                <p class="text-lg">Không có thông báo nào</p>
                <p class="text-sm mt-1">
                    @if(request('type') || request('status'))
                    Không tìm thấy thông báo phù hợp với bộ lọc. 
                    <a href="{{ route('student.notifications') }}" class="text-green-600 hover:text-green-800">Xem tất cả thông báo</a>
                    @else
                    Tất cả thông báo quan trọng sẽ xuất hiện ở đây
                    @endif
                </p>
            </div>
            @endforelse
        </div>
        
        <!-- Phân trang với giữ nguyên bộ lọc -->
        @if($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Thông báo quan trọng -->
<div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mt-6">
    <div class="flex items-center">
        <i class="fas fa-exclamation-triangle text-orange-500 text-xl mr-3"></i>
        <div>
            <h4 class="font-semibold text-orange-800">Lưu ý quan trọng</h4>
            <p class="text-sm text-orange-700 mt-1">
                Vui lòng thường xuyên kiểm tra thông báo để cập nhật các thông tin mới nhất từ ban quản lý ký túc xá.
                Các thông báo quan trọng về lịch cúp điện, thanh toán sẽ được gửi ở đây.
            </p>
        </div>
    </div>
</div>

<style>
.prose {
    max-width: none;
}
.prose p {
    margin-bottom: 0.5em;
}
.prose p:last-child {
    margin-bottom: 0;
}
</style>
@endsection