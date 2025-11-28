@extends('layouts.dashboard')

@section('title', 'Cài đặt hệ thống - KTX')
@section('header-title', 'Cài đặt hệ thống')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Cài đặt hệ thống</h2>
        </div>
        
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div class="p-6 space-y-8">
                <!-- System Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin hệ thống</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="system_name" class="block text-sm font-medium text-gray-700">Tên hệ thống *</label>
                            <input type="text" name="system_name" id="system_name" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('system_name', 'Hệ Thống Quản Lý Ký Túc Xá') }}"
                                   placeholder="Tên hệ thống">
                        </div>
                        
                        <div>
                            <label for="contact_email" class="block text-sm font-medium text-gray-700">Email liên hệ *</label>
                            <input type="email" name="contact_email" id="contact_email" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('contact_email', 'ktx@university.edu.vn') }}"
                                   placeholder="Email liên hệ">
                        </div>
                        
                        <div>
                            <label for="contact_phone" class="block text-sm font-medium text-gray-700">Số điện thoại *</label>
                            <input type="text" name="contact_phone" id="contact_phone" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('contact_phone', '0123 456 789') }}"
                                   placeholder="Số điện thoại">
                        </div>
                        
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Địa chỉ *</label>
                            <input type="text" name="address" id="address" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('address', '123 Đường ABC, TP.HCM') }}"
                                   placeholder="Địa chỉ">
                        </div>
                    </div>
                </div>

                <!-- Room Settings -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Cài đặt phòng</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="default_room_price" class="block text-sm font-medium text-gray-700">Giá phòng mặc định (VNĐ)</label>
                            <input type="number" name="default_room_price" id="default_room_price"
                                   class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('default_room_price', 1000000) }}"
                                   placeholder="Giá phòng mặc định">
                        </div>
                        
                        <div>
                            <label for="max_beds_per_room" class="block text-sm font-medium text-gray-700">Số giường tối đa/phòng</label>
                            <input type="number" name="max_beds_per_room" id="max_beds_per_room" min="1" max="8"
                                   class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('max_beds_per_room', 4) }}"
                                   placeholder="Số giường tối đa">
                        </div>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Cài đặt thông báo</h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="email_notifications" id="email_notifications" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                   {{ old('email_notifications', true) ? 'checked' : '' }}>
                            <label for="email_notifications" class="ml-2 block text-sm text-gray-900">
                                Gửi thông báo qua email
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="auto_approve" id="auto_approve" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                   {{ old('auto_approve', false) ? 'checked' : '' }}>
                            <label for="auto_approve" class="ml-2 block text-sm text-gray-900">
                                Tự động duyệt đăng ký mới
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="maintenance_alerts" id="maintenance_alerts" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                   {{ old('maintenance_alerts', true) ? 'checked' : '' }}>
                            <label for="maintenance_alerts" class="ml-2 block text-sm text-gray-900">
                                Cảnh báo bảo trì phòng
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <button type="reset" 
                        class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    <i class="fas fa-undo mr-2"></i>Đặt lại
                </button>
                <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Lưu cài đặt
                </button>
            </div>
        </form>
    </div>
</div>
@endsection