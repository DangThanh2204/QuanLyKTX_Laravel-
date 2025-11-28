@extends('layouts.student')

@section('title', 'Phản ánh & Sự cố - KTX')
@section('header-title', 'Phản ánh & Sự cố')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-comments text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tổng phản ánh</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $issues->count() }}</p>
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
                <p class="text-2xl font-semibold text-gray-900">{{ $issues->whereIn('status', ['pending', 'in_progress'])->count() }}</p>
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
                <p class="text-2xl font-semibold text-gray-900">{{ $issues->where('status', 'resolved')->count() }}</p>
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
                <p class="text-2xl font-semibold text-gray-900">{{ $issues->where('priority', 'urgent')->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form gửi phản ánh -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md sticky top-6">
            <div class="bg-green-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i>Gửi phản ánh mới
                </h3>
            </div>
            
            <div class="p-6">
                <form action="{{ route('student.issues.create') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề *</label>
                            <input type="text" name="title" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   placeholder="Nhập tiêu đề phản ánh"
                                   value="{{ old('title') }}">
                            @error('title')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục *</label>
                            <select name="category" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Chọn danh mục</option>
                                <option value="equipment" {{ old('category') == 'equipment' ? 'selected' : '' }}>Thiết bị hỏng</option>
                                <option value="cleaning" {{ old('category') == 'cleaning' ? 'selected' : '' }}>Vệ sinh</option>
                                <option value="security" {{ old('category') == 'security' ? 'selected' : '' }}>An ninh</option>
                                <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                            @error('category')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mức độ ưu tiên *</label>
                            <select name="priority" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Chọn mức độ</option>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Thấp</option>
                                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Trung bình</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Cao</option>
                                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Khẩn cấp</option>
                            </select>
                            @error('priority')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết *</label>
                            <textarea name="description" required rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                      placeholder="Mô tả chi tiết vấn đề bạn gặp phải...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phòng</label>
                            <input type="text" value="{{ $user->room ? 'Phòng ' . $user->room->room_number : 'Chưa có phòng' }}" 
                                   disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 transition font-semibold flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-2"></i>Gửi phản ánh
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Danh sách phản ánh -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Lịch sử phản ánh</h2>
                
                <!-- Bộ lọc -->
                <form method="GET" action="{{ route('student.issues') }}" class="flex items-center space-x-2">
                    <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Đã giải quyết</option>
                    </select>
                    
                    @if(request('status'))
                    <a href="{{ route('student.issues') }}" class="px-3 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition text-sm flex items-center">
                        <i class="fas fa-times mr-1"></i>Xóa
                    </a>
                    @endif
                </form>
            </div>
            
            <!-- Kết quả lọc -->
            @if(request('status'))
            <div class="px-6 py-3 bg-green-50 border-b">
                <p class="text-sm text-green-700 flex items-center">
                    <i class="fas fa-filter mr-2"></i>
                    Đang hiển thị: 
                    Trạng thái: <strong class="ml-1">
                        {{ match(request('status')) {
                            'pending' => 'Chờ xử lý',
                            'in_progress' => 'Đang xử lý',
                            'resolved' => 'Đã giải quyết',
                            default => 'Tất cả'
                        } }}
                    </strong>
                    ({{ $issues->count() }} kết quả)
                </p>
            </div>
            @endif
            
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($issues as $issue)
                    <div class="border border-gray-200 rounded-lg hover:shadow-md transition-all duration-200">
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="font-semibold text-gray-900 text-lg">{{ $issue->title }}</h3>
                                <div class="flex space-x-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($issue->priority == 'urgent') bg-red-100 text-red-800
                                        @elseif($issue->priority == 'high') bg-orange-100 text-orange-800
                                        @elseif($issue->priority == 'medium') bg-yellow-100 text-yellow-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        <i class="fas 
                                            @if($issue->priority == 'urgent') fa-exclamation-triangle
                                            @elseif($issue->priority == 'high') fa-arrow-up
                                            @elseif($issue->priority == 'medium') fa-minus
                                            @else fa-arrow-down @endif mr-1 text-xs">
                                        </i>
                                        {{ $issue->priority_name }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($issue->status == 'resolved') bg-green-100 text-green-800
                                        @elseif($issue->status == 'in_progress') bg-blue-100 text-blue-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        <i class="fas 
                                            @if($issue->status == 'resolved') fa-check-circle
                                            @elseif($issue->status == 'in_progress') fa-spinner
                                            @else fa-clock @endif mr-1 text-xs">
                                        </i>
                                        {{ $issue->status_name }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <span class="flex items-center mr-4">
                                    <i class="fas fa-tag mr-1 text-xs"></i>
                                    {{ $issue->category_name }}
                                </span>
                                <span class="flex items-center mr-4">
                                    <i class="fas fa-calendar mr-1 text-xs"></i>
                                    {{ $issue->created_at->format('d/m/Y H:i') }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-door-open mr-1 text-xs"></i>
                                    Phòng {{ $issue->room->room_number }}
                                </span>
                            </div>
                            
                            <p class="text-gray-700 text-sm mb-3 leading-relaxed">{{ $issue->description }}</p>
                            
                            @if($issue->admin_notes)
                            <div class="bg-blue-50 border border-blue-200 p-3 rounded-md mt-3">
                                <p class="text-sm font-medium text-blue-800 mb-1 flex items-center">
                                    <i class="fas fa-comment-dots mr-2"></i>Phản hồi từ quản lý:
                                </p>
                                <p class="text-sm text-blue-700 leading-relaxed">{{ $issue->admin_notes }}</p>
                                @if($issue->resolved_at)
                                <p class="text-xs text-blue-600 mt-2 flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Giải quyết lúc: {{ $issue->resolved_at->format('d/m/Y H:i') }}
                                </p>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-comments text-4xl mb-4 text-gray-300"></i>
                        <p class="text-lg font-medium">Không có phản ánh nào</p>
                        <p class="text-sm mt-1">
                            @if(request('status'))
                            Không tìm thấy phản ánh phù hợp với bộ lọc.
                            <a href="{{ route('student.issues') }}" class="text-green-600 hover:text-green-800 font-medium">Xem tất cả phản ánh</a>
                            @else
                            Hãy gửi phản ánh đầu tiên của bạn!
                            @endif
                        </p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Thông báo quan trọng -->
<div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mt-6">
    <div class="flex items-start">
        <i class="fas fa-exclamation-triangle text-orange-500 text-xl mr-3 mt-0.5"></i>
        <div>
            <h4 class="font-semibold text-orange-800">Lưu ý quan trọng</h4>
            <p class="text-sm text-orange-700 mt-1">
                • Đối với các sự cố khẩn cấp (mất điện, rò rỉ nước, hỏa hoạn), vui lòng liên hệ ngay số điện thoại hỗ trợ 24/7: <strong>0901 234 567</strong><br>
                • Phản ánh sẽ được xử lý trong vòng 24-48 giờ làm việc<br>
                • Bạn có thể theo dõi trạng thái xử lý phản ánh tại đây
            </p>
        </div>
    </div>
</div>
@endsection