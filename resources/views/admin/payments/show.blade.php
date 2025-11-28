@extends('layouts.dashboard')

@section('title', 'Chi tiết thanh toán - KTX')
@section('header-title', 'Chi tiết thanh toán')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Thông tin thanh toán</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Payment Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin thanh toán</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Mã thanh toán:</span>
                            <span class="font-medium">#{{ $payment->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Loại thanh toán:</span>
                            <span class="font-medium">{{ $payment->payment_type_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Số tiền:</span>
                            <span class="font-semibold text-green-600">{{ number_format($payment->amount) }} VNĐ</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tháng:</span>
                            <span class="font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $payment->month)->format('m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Hạn thanh toán:</span>
                            <span class="font-medium {{ $payment->isOverdue() ? 'text-red-600' : '' }}">
                                {{ $payment->due_date->format('d/m/Y') }}
                            </span>
                        </div>
                        @if($payment->paid_date)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ngày thanh toán:</span>
                            <span class="font-medium text-green-600">{{ $payment->paid_date->format('d/m/Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Status Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Trạng thái</h3>
                    <div class="space-y-4">
                        <div>
                            <span class="text-gray-600 block mb-2">Trạng thái:</span>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full 
                                @if($payment->status == 'paid') bg-green-100 text-green-800
                                @elseif($payment->status == 'overdue') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $payment->status_name }}
                            </span>
                        </div>
                        
                        @if($payment->isOverdue())
                        <div class="bg-red-50 border border-red-200 rounded p-3">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span class="text-red-700 font-medium">Thanh toán đã quá hạn</span>
                            </div>
                            <p class="text-red-600 text-sm mt-1">
                                Quá hạn {{ $payment->due_date->diffInDays(now()) }} ngày
                            </p>
                        </div>
                        @endif
                        
                        <!-- Update Status Form -->
                        <form action="{{ route('admin.payments.updateStatus', $payment) }}" method="POST">
                            @csrf
                            <div class="flex items-center space-x-2">
                                <select name="status" class="border rounded px-3 py-2 text-sm flex-1">
                                    <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
                                    <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="overdue" {{ $payment->status == 'overdue' ? 'selected' : '' }}>Quá hạn</option>
                                </select>
                                <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">
                                    Cập nhật
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- User Information -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin sinh viên</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Họ và tên:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $payment->user->full_name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Mã sinh viên:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $payment->user->student_id }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $payment->user->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Số điện thoại:</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $payment->user->phone ?? 'Chưa cập nhật' }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Notes -->
            @if($payment->notes)
            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ghi chú</h3>
                <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">{{ $payment->notes }}</p>
            </div>
            @endif
        </div>
        
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <a href="{{ route('admin.payments.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại danh sách
            </a>
        </div>
    </div>
</div>
@endsection