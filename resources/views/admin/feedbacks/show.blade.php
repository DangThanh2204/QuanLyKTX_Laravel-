@extends('layouts.dashboard')

@section('title', 'Chi tiết phản ánh - KTX')
@section('header-title', 'Chi tiết phản ánh')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Phản ánh #{{ $feedback->id }}</h2>
            <div class="flex space-x-2">
                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full 
                    @if($feedback->priority == 'urgent') bg-red-100 text-red-800
                    @elseif($feedback->priority == 'high') bg-orange-100 text-orange-800
                    @elseif($feedback->priority == 'medium') bg-yellow-100 text-yellow-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ $feedback->priority_name }}
                </span>
                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full 
                    @if($feedback->status == 'resolved') bg-green-100 text-green-800
                    @elseif($feedback->status == 'closed') bg-gray-100 text-gray-800
                    @elseif($feedback->status == 'in_progress') bg-blue-100 text-blue-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    {{ $feedback->status_name }}
                </span>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Feedback Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin phản ánh</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Tiêu đề:</label>
                            <p class="mt-1 text-sm text-gray-900 font-medium">{{ $feedback->title }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Danh mục:</label>
                            <span class="mt-1 inline-flex px-2 text-xs font-semibold rounded-full 
                                @if($feedback->category == 'equipment') bg-blue-100 text-blue-800
                                @elseif($feedback->category == 'cleaning') bg-green-100 text-green-800
                                @elseif($feedback->category == 'security') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $feedback->category_name }}
                            </span>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Ngày gửi:</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $feedback->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @if($feedback->resolved_at)
                        <div>
                            <label class="text-sm font-medium text-gray-500">Ngày giải quyết:</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $feedback->resolved_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin người gửi</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Họ và tên:</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $feedback->user->full_name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Mã sinh viên:</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $feedback->user->student_id }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phòng:</label>
                            <p class="mt-1 text-sm text-gray-900">Phòng {{ $feedback->room->room_number }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Liên hệ:</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $feedback->user->email }}</p>
                            @if($feedback->user->phone)
                            <p class="text-sm text-gray-900">{{ $feedback->user->phone }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Description -->
            <div class="border-t pt-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Mô tả chi tiết</h3>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $feedback->description }}</p>
                </div>
            </div>
            
            <!-- Update Form -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Cập nhật xử lý</h3>
                <form action="{{ route('admin.feedbacks.update', $feedback) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Trạng thái *</label>
                            <select name="status" id="status" required
                                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="pending" {{ old('status', $feedback->status) == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="in_progress" {{ old('status', $feedback->status) == 'in_progress' ? 'selected' : '' }}>Đang xử lý</option>
                                <option value="resolved" {{ old('status', $feedback->status) == 'resolved' ? 'selected' : '' }}>Đã giải quyết</option>
                                <option value="closed" {{ old('status', $feedback->status) == 'closed' ? 'selected' : '' }}>Đã đóng</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700">Mức độ ưu tiên *</label>
                            <select name="priority" id="priority" required
                                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="low" {{ old('priority', $feedback->priority) == 'low' ? 'selected' : '' }}>Thấp</option>
                                <option value="medium" {{ old('priority', $feedback->priority) == 'medium' ? 'selected' : '' }}>Trung bình</option>
                                <option value="high" {{ old('priority', $feedback->priority) == 'high' ? 'selected' : '' }}>Cao</option>
                                <option value="urgent" {{ old('priority', $feedback->priority) == 'urgent' ? 'selected' : '' }}>Khẩn cấp</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700">Phân công xử lý</label>
                        <select name="assigned_to" id="assigned_to"
                                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Chọn người xử lý --</option>
                            @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ old('assigned_to', $feedback->assigned_to) == $manager->id ? 'selected' : '' }}>
                                {{ $manager->full_name }} ({{ $manager->username }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="admin_notes" class="block text-sm font-medium text-gray-700">Ghi chú xử lý</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4"
                                  class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Ghi chú về quá trình xử lý, giải pháp...">{{ old('admin_notes', $feedback->admin_notes) }}</textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.feedbacks.index') }}" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            <i class="fas fa-arrow-left mr-2"></i>Quay lại
                        </a>
                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i>Cập nhật
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Admin Notes History -->
            @if($feedback->admin_notes)
            <div class="border-t pt-6 mt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ghi chú xử lý</h3>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800 whitespace-pre-line">{{ $feedback->admin_notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection