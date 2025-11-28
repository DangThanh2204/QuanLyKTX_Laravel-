@extends('layouts.dashboard')

@section('title', 'Quản lý phòng - KTX')
@section('header-title', 'Quản lý phòng')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Danh sách phòng</h2>
        <p class="text-gray-600">Quản lý tất cả phòng trong ký túc xá</p>
    </div>
    <a href="{{ route('admin.rooms.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus mr-2"></i>Thêm phòng mới
    </a>
</div>

<!-- Rooms Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($rooms as $room)
    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
        <div class="p-4 border-b">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">Phòng {{ $room->room_number }}</h3>
                    <span class="text-sm text-gray-600">
                        {{ $room->room_type == 'vip' ? 'Phòng VIP' : 'Phòng Tiêu Chuẩn' }}
                    </span>
                </div>
                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                    @if($room->status == 'available') bg-green-100 text-green-800
                    @elseif($room->status == 'full') bg-red-100 text-red-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    @if($room->status == 'available') Còn trống
                    @elseif($room->status == 'full') Đã đầy
                    @else Bảo trì @endif
                </span>
            </div>
        </div>
        
        <div class="p-4">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">Số giường:</span>
                    <span class="font-medium">{{ $room->bed_count }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Giường trống:</span>
                    <span class="font-medium {{ $room->available_beds > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $room->available_beds }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Giá phòng:</span>
                    <span class="font-medium text-green-600">{{ number_format($room->price) }} VNĐ</span>
                </div>
            </div>
            
            @if($room->description)
            <p class="text-sm text-gray-600 mb-4">{{ Str::limit($room->description, 100) }}</p>
            @endif
            
            <div class="flex space-x-2">
                <a href="{{ route('admin.rooms.edit', $room) }}" 
                   class="flex-1 bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 text-sm">
                    <i class="fas fa-edit mr-1"></i>Sửa
                </a>
                <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="flex-1" 
                      onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700 text-sm">
                        <i class="fas fa-trash mr-1"></i>Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-12">
        <i class="fas fa-bed text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900">Chưa có phòng nào</h3>
        <p class="text-gray-600 mt-2">Hãy thêm phòng mới để bắt đầu quản lý</p>
        <a href="{{ route('admin.rooms.create') }}" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Thêm phòng đầu tiên
        </a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($rooms->hasPages())
<div class="mt-6 bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
    {{ $rooms->links() }}
</div>
@endif
@endsection