@extends('layouts.student')

@section('title', 'Hồ sơ cá nhân - KTX')
@section('header-title', 'Hồ sơ cá nhân')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-green-600 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Thông tin cá nhân</h2>
        </div>
        
        <div class="p-6">
            <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Avatar -->
                    <div class="md:col-span-1">
                        <div class="text-center">
                            <div class="relative inline-block">
                                @if($user->avatar)
                                    <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-32 h-32 rounded-full object-cover border-4 border-green-200">
                                @else
                                    <div class="w-32 h-32 bg-green-500 rounded-full flex items-center justify-center text-white text-4xl font-bold border-4 border-green-200">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </div>
                                @endif
                                <label for="avatar" class="absolute bottom-0 right-0 bg-green-500 text-white p-2 rounded-full cursor-pointer hover:bg-green-600 transition">
                                    <i class="fas fa-camera text-sm"></i>
                                </label>
                                <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*">
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Click camera để đổi ảnh</p>
                        </div>
                    </div>
                    
                    <!-- Thông tin cơ bản -->
                    <div class="md:col-span-2 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên *</label>
                                <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                @error('full_name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tên đăng nhập</label>
                                <input type="text" value="{{ $user->username }}" disabled 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" value="{{ $user->email }}" disabled 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" 
                                       placeholder="Nhập số điện thoại">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Mã sinh viên</label>
                                <input type="text" value="{{ $user->student_id }}" disabled 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
                                <input type="text" value="Sinh viên" disabled 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Thông tin phòng -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Thông tin phòng ở</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phòng hiện tại</label>
                            <input type="text" 
                                   value="{{ $user->room ? 'Phòng ' . $user->room->room_number : 'Chưa có phòng' }}" 
                                   disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Loại phòng</label>
                            <input type="text" 
                                   value="{{ $user->room ? $user->room->room_type_name : '---' }}" 
                                   disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                        </div>
                    </div>
                </div>
                
                <!-- Nút hành động -->
                <div class="flex justify-end space-x-3 mt-6 pt-6 border-t">
                    <a href="{{ route('student.dashboard') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                        Hủy bỏ
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                        Cập nhật thông tin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.querySelector('img[alt="Avatar"]') || document.querySelector('.bg-green-500');
    
    avatarInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (avatarPreview.tagName === 'IMG') {
                    avatarPreview.src = e.target.result;
                } else {
                    // Replace div with img
                    const newAvatar = document.createElement('img');
                    newAvatar.src = e.target.result;
                    newAvatar.alt = 'Avatar';
                    newAvatar.className = 'w-32 h-32 rounded-full object-cover border-4 border-green-200';
                    avatarPreview.parentNode.replaceChild(newAvatar, avatarPreview);
                }
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection 