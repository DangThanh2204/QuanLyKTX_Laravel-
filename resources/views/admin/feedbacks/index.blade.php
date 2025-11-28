@extends('layouts.dashboard')

@section('title', 'Phản ánh & Hỗ trợ - KTX')
@section('header-title', 'Phản ánh & Hỗ trợ')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Quản lý phản ánh & hỗ trợ</h2>
            <p class="text-gray-600">Tiếp nhận và xử lý các phản ánh từ sinh viên</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-comments text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tổng phản ánh</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $feedbacks->total() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Đang chờ xử lý</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $pendingCount }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Khẩn cấp</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $urgentCount }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Đã giải quyết</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        {{ $feedbacks->where('status', 'resolved')->count() + $feedbacks->where('status', 'closed')->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <div class="flex flex-wrap gap-4">
        <select id="statusFilter" class="border rounded px-3 py-2">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Đang xử lý</option>
            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Đã giải quyết</option>
            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Đã đóng</option>
        </select>
        
        <select id="priorityFilter" class="border rounded px-3 py-2">
            <option value="">Tất cả mức độ</option>
            <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Khẩn cấp</option>
            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Cao</option>
            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Trung bình</option>
            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Thấp</option>
        </select>
        
        <select id="categoryFilter" class="border rounded px-3 py-2">
            <option value="">Tất cả danh mục</option>
            <option value="equipment" {{ request('category') == 'equipment' ? 'selected' : '' }}>Thiết bị hỏng</option>
            <option value="cleaning" {{ request('category') == 'cleaning' ? 'selected' : '' }}>Vệ sinh</option>
            <option value="security" {{ request('category') == 'security' ? 'selected' : '' }}>An ninh</option>
            <option value="other" {{ request('category') == 'other' ? 'selected' : '' }}>Khác</option>
        </select>
    </div>
</div>

<!-- Feedbacks Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phản ánh</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sinh viên</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Danh mục</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mức độ</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày gửi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($feedbacks as $feedback)
                <tr class="hover:bg-gray-50 
                    @if($feedback->priority == 'urgent') bg-red-50 
                    @elseif($feedback->priority == 'high') bg-orange-50 
                    @endif">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $feedback->title }}</div>
                        <div class="text-sm text-gray-500 mt-1 line-clamp-2">{{ Str::limit($feedback->description, 100) }}</div>
                        <div class="text-xs text-gray-400 mt-1">
                            Phòng {{ $feedback->room->room_number }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $feedback->user->full_name }}</div>
                        <div class="text-sm text-gray-500">{{ $feedback->user->student_id }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($feedback->category == 'equipment') bg-blue-100 text-blue-800
                            @elseif($feedback->category == 'cleaning') bg-green-100 text-green-800
                            @elseif($feedback->category == 'security') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $feedback->category_name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($feedback->priority == 'urgent') bg-red-100 text-red-800
                            @elseif($feedback->priority == 'high') bg-orange-100 text-orange-800
                            @elseif($feedback->priority == 'medium') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $feedback->priority_name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($feedback->status == 'resolved') bg-green-100 text-green-800
                            @elseif($feedback->status == 'closed') bg-gray-100 text-gray-800
                            @elseif($feedback->status == 'in_progress') bg-blue-100 text-blue-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ $feedback->status_name }}
                        </span>
                        @if($feedback->assignedTo)
                        <div class="text-xs text-gray-500 mt-1">Giao cho: {{ $feedback->assignedTo->full_name }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $feedback->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.feedbacks.show', $feedback) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-eye"></i> Xem
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-comments text-3xl mb-3 text-gray-400"></i>
                        <p>Chưa có phản ánh nào</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($feedbacks->hasPages())
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $feedbacks->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.getElementById('statusFilter').addEventListener('change', function() {
        filterFeedbacks();
    });
    
    document.getElementById('priorityFilter').addEventListener('change', function() {
        filterFeedbacks();
    });
    
    document.getElementById('categoryFilter').addEventListener('change', function() {
        filterFeedbacks();
    });
    
    function filterFeedbacks() {
        const status = document.getElementById('statusFilter').value;
        const priority = document.getElementById('priorityFilter').value;
        const category = document.getElementById('categoryFilter').value;
        
        let url = new URL(window.location.href);
        
        if (status) url.searchParams.set('status', status);
        else url.searchParams.delete('status');
        
        if (priority) url.searchParams.set('priority', priority);
        else url.searchParams.delete('priority');
        
        if (category) url.searchParams.set('category', category);
        else url.searchParams.delete('category');
        
        window.location.href = url.toString();
    }
</script>
@endpush
@endsection