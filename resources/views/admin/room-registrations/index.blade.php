@extends('layouts.dashboard')

@section('title', 'Quản lý đăng ký phòng - KTX')
@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Quản lý đăng ký phòng</h1>
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-2 rounded">
            <span class="font-semibold">{{ $pendingRegistrationsCount }}</span> đăng ký đang chờ duyệt
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số phòng</label>
                <input type="text" name="room_number" value="{{ request('room_number') }}" 
                       class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Số phòng">
            </div>
            <div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Lọc
                </button>
                <a href="{{ route('admin.room-registrations.index') }}" 
                   class="ml-2 bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Danh sách đăng ký -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($registrations->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Sinh viên
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Phòng đăng ký
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ngày đăng ký
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Trạng thái
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Thao tác
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($registrations as $registration)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $registration->user->full_name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $registration->user->student_id }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $registration->user->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    Phòng {{ $registration->room->room_number }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $registration->room->room_type_name }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $registration->room->available_beds }}/{{ $registration->room->bed_count }} giường trống
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $registration->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Đang chờ
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <form action="{{ route('admin.room-registrations.approve', $registration->id) }}" 
                                      method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 mr-2"
                                            onclick="return confirm('Xác nhận duyệt đăng ký này?')">
                                        Duyệt
                                    </button>
                                </form>
                                
                                <button type="button" 
                                        class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700"
                                        onclick="showRejectModal({{ $registration->id }})">
                                    Từ chối
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $registrations->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-check-circle text-4xl text-green-500 mb-3"></i>
                <p class="text-lg font-medium text-gray-900">Không có đăng ký phòng nào đang chờ duyệt</p>
                <p class="text-gray-500 mt-1">Tất cả đăng ký đã được xử lý</p>
            </div>
        @endif
    </div>
</div>

<!-- Modal từ chối -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Lý do từ chối</h3>
            <form id="rejectForm" method="POST">
                @csrf
                <textarea name="rejection_reason" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Nhập lý do từ chối đăng ký phòng..."
                          required></textarea>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" 
                            onclick="closeRejectModal()"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                        Hủy
                    </button>
                    <button type="submit" 
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Xác nhận từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRejectModal(registrationId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/room-registrations/${registrationId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Đóng modal khi click outside
window.onclick = function(event) {
    const modal = document.getElementById('rejectModal');
    if (event.target === modal) {
        closeRejectModal();
    }
}
</script>
@endsection