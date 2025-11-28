@extends('layouts.dashboard')

@section('title', 'Quản lý thông báo - KTX')
@section('header-title', 'Quản lý thông báo')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Danh sách thông báo</h2>
        <p class="text-gray-600">Quản lý thông báo hệ thống (cúp điện, thanh toán, bảo trì...)</p>
    </div>
    <a href="{{ route('admin.notifications.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus mr-2"></i>Thêm thông báo
    </a>
</div>

<!-- Notifications List -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thông báo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loại</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thời gian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($notifications as $notification)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $notification->title }}</div>
                        <div class="text-sm text-gray-500 mt-1 line-clamp-2">{{ Str::limit($notification->content, 100) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($notification->type == 'electricity') bg-yellow-100 text-yellow-800
                            @elseif($notification->type == 'payment') bg-green-100 text-green-800
                            @elseif($notification->type == 'maintenance') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $notification->type_name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($notification->start_date && $notification->end_date)
                        <div>{{ $notification->start_date->format('d/m/Y H:i') }}</div>
                        <div>đến {{ $notification->end_date->format('d/m/Y H:i') }}</div>
                        @else
                        <div>Không giới hạn</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $notification->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $notification->is_active ? 'Đang hiển thị' : 'Đã ẩn' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.notifications.edit', $notification) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i> Sửa
                        </a>
                        <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" class="inline" 
                              onsubmit="return confirm('Bạn có chắc muốn xóa thông báo này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-bell text-3xl mb-3 text-gray-400"></i>
                        <p>Chưa có thông báo nào</p>
                        <a href="{{ route('admin.notifications.create') }}" class="inline-block mt-2 text-blue-600 hover:text-blue-800">
                            Tạo thông báo đầu tiên
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($notifications->hasPages())
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection