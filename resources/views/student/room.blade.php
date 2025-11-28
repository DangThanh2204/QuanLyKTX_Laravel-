@extends('layouts.student')

@section('title', 'Thông tin phòng - KTX')
@section('header-title', 'Thông tin phòng')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Thông tin phòng -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-green-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Thông tin phòng {{ $room->room_number }}</h2>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Số phòng</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $room->room_number }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Loại phòng</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $room->room_type_name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Số giường</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $room->bed_count }} giường</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Giá phòng</label>
                            <p class="text-lg font-semibold text-green-600">{{ number_format($room->price) }} VNĐ/tháng</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Trạng thái</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                @if($room->status == 'available') bg-green-100 text-green-800
                                @elseif($room->status == 'full') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $room->status_name }}
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Giường trống</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $room->available_beds }} giường</p>
                        </div>
                    </div>
                </div>
                
                @if($room->description)
                <div class="mt-6 pt-6 border-t">
                    <label class="block text-sm font-medium text-gray-500 mb-2">Mô tả phòng</label>
                    <p class="text-gray-700">{{ $room->description }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Tiện ích phòng -->
        <div class="bg-white rounded-lg shadow-md mt-6">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Tiện ích phòng</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 border rounded-lg hover:bg-green-50 transition">
                        <i class="fas fa-wifi text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">WiFi</p>
                    </div>
                    <div class="text-center p-4 border rounded-lg hover:bg-green-50 transition">
                        <i class="fas fa-tv text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Tivi</p>
                    </div>
                    <div class="text-center p-4 border rounded-lg hover:bg-green-50 transition">
                        <i class="fas fa-snowflake text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Máy lạnh</p>
                    </div>
                    <div class="text-center p-4 border rounded-lg hover:bg-green-50 transition">
                        <i class="fas fa-tshirt text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Máy giặt</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bạn cùng phòng -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">Bạn cùng phòng</h3>
            </div>
            
            <div class="p-4">
                @if($roommates->count() > 0)
                <div class="space-y-4">
                    @foreach($roommates as $roommate)
                    <div class="flex items-center p-3 border rounded-lg hover:bg-gray-50 transition">
                        <div class="flex-shrink-0">
                            @if($roommate->avatar)
                                <img src="{{ $roommate->avatar_url }}" alt="Avatar" class="w-10 h-10 rounded-full">
                            @else
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    {{ strtoupper(substr($roommate->full_name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $roommate->full_name }}</p>
                            <p class="text-xs text-gray-500">{{ $roommate->student_id }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-users text-3xl mb-3 text-gray-300"></i>
                    <p class="text-sm">Chưa có bạn cùng phòng</p>
                </div>
                @endif
                
                <!-- Thông tin liên hệ -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-800 text-sm mb-2">Liên hệ quản lý</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center text-blue-700">
                            <i class="fas fa-phone mr-2 text-xs"></i>
                            <span>0123 456 789</span>
                        </div>
                        <div class="flex items-center text-blue-700">
                            <i class="fas fa-envelope mr-2 text-xs"></i>
                            <span>qlktx@school.edu.vn</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Thống kê nhanh -->
        <div class="bg-white rounded-lg shadow-md mt-6">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Thống kê</h3>
            </div>
            <div class="p-4">
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Số người ở:</span>
                        <span class="font-semibold">{{ $room->bed_count - $room->available_beds }}/{{ $room->bed_count }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Đã ở:</span>
                        <span class="font-semibold">{{ $user->created_at->diffInDays(now()) }} ngày</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Tiền phòng tháng:</span>
                        <span class="font-semibold text-green-600">{{ number_format($room->price) }} VNĐ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection