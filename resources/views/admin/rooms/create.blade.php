@extends('layouts.dashboard')

@section('title', 'Thêm phòng mới - KTX')
@section('header-title', 'Thêm phòng mới')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Thông tin phòng mới</h2>
        </div>
        
        <form action="{{ route('admin.rooms.store') }}" method="POST">
            @csrf
            <div class="p-6 space-y-6">
                <!-- Room Number -->
                <div>
                    <label for="room_number" class="block text-sm font-medium text-gray-700">Số phòng *</label>
                    <input type="text" name="room_number" id="room_number" required
                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('room_number') }}"
                           placeholder="VD: A101, B205">
                    @error('room_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Room Type -->
                <div>
                    <label for="room_type" class="block text-sm font-medium text-gray-700">Loại phòng *</label>
                    <select name="room_type" id="room_type" required
                            class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="standard" {{ old('room_type') == 'standard' ? 'selected' : '' }}>Phòng Tiêu Chuẩn</option>
                        <option value="vip" {{ old('room_type') == 'vip' ? 'selected' : '' }}>Phòng VIP</option>
                    </select>
                    @error('room_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bed Count -->
                <div>
                    <label for="bed_count" class="block text-sm font-medium text-gray-700">Số giường *</label>
                    <input type="number" name="bed_count" id="bed_count" required min="1" max="8"
                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('bed_count', 4) }}">
                    @error('bed_count')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Giá phòng (VNĐ) *</label>
                    <input type="number" name="price" id="price" required min="0"
                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('price', 1000000) }}"
                           placeholder="VD: 1000000">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Mô tả</label>
                    <textarea name="description" id="description" rows="3"
                              class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Mô tả về phòng, tiện nghi...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.rooms.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    <i class="fas fa-arrow-left mr-2"></i>Quay lại
                </a>
                <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Thêm phòng
                </button>
            </div>
        </form>
    </div>
</div>
@endsection