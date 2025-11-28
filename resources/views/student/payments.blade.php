@extends('layouts.student')

@section('title', 'Quản lý thanh toán - KTX')
@section('header-title', 'Quản lý thanh toán')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
    <!-- Tổng quan thanh toán -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Đã thanh toán</p>
                <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalPaid) }} VNĐ</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Chờ thanh toán</p>
                <p class="text-2xl font-semibold text-gray-900">{{ number_format($pendingAmount) }} VNĐ</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-receipt text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tổng hóa đơn</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $payments->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Quá hạn</p>
                <p class="text-2xl font-semibold text-gray-900">
                    {{ $payments->where('status', 'overdue')->count() }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Lịch sử thanh toán</h2>
        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm flex items-center">
                <i class="fas fa-download mr-2"></i>Xuất file
            </button>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Bộ lọc chuyên nghiệp -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <form method="GET" action="{{ route('student.payments') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                    <select name="status" class="w-40 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Quá hạn</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Loại thanh toán</label>
                    <select name="type" class="w-40 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                        <option value="all" {{ request('type') == 'all' || !request('type') ? 'selected' : '' }}>Tất cả loại</option>
                        <option value="room_rent" {{ request('type') == 'room_rent' ? 'selected' : '' }}>Tiền phòng</option>
                        <option value="electricity" {{ request('type') == 'electricity' ? 'selected' : '' }}>Tiền điện</option>
                        <option value="water" {{ request('type') == 'water' ? 'selected' : '' }}>Tiền nước</option>
                        <option value="internet" {{ request('type') == 'internet' ? 'selected' : '' }}>Tiền internet</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tháng</label>
                    <select name="month" class="w-40 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                        <option value="all" {{ request('month') == 'all' || !request('month') ? 'selected' : '' }}>Tất cả tháng</option>
                        @foreach($availableMonths as $month)
                        <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('m/Y') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex space-x-2">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm flex items-center">
                        <i class="fas fa-filter mr-2"></i>Lọc
                    </button>
                    
                    @if(request('status') || request('type') || request('month'))
                    <a href="{{ route('student.payments') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition text-sm flex items-center">
                        <i class="fas fa-times mr-2"></i>Xóa lọc
                    </a>
                    @endif
                </div>
            </form>
            
            <!-- Hiển thị kết quả lọc -->
            @if(request('status') || request('type') || request('month'))
            <div class="mt-3 p-3 bg-green-50 rounded-md">
                <p class="text-sm text-green-700 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    Đang hiển thị: 
                    @php
                        $filters = [];
                        if (request('status') && request('status') !== 'all') {
                            $filters[] = 'Trạng thái: ' . match(request('status')) {
                                'pending' => 'Chờ thanh toán',
                                'paid' => 'Đã thanh toán',
                                'overdue' => 'Quá hạn',
                                default => 'Tất cả'
                            };
                        }
                        if (request('type') && request('type') !== 'all') {
                            $filters[] = 'Loại: ' . match(request('type')) {
                                'room_rent' => 'Tiền phòng',
                                'electricity' => 'Tiền điện',
                                'water' => 'Tiền nước',
                                'internet' => 'Tiền internet',
                                default => 'Tất cả'
                            };
                        }
                        if (request('month') && request('month') !== 'all') {
                            $filters[] = 'Tháng: ' . \Carbon\Carbon::createFromFormat('Y-m', request('month'))->format('m/Y');
                        }
                    @endphp
                    {{ implode(' | ', $filters) }}
                    ({{ $payments->count() }} kết quả)
                </p>
            </div>
            @endif
        </div>
        
        <!-- Danh sách thanh toán -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-full">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mã hóa đơn</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loại thanh toán</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tháng</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Số tiền</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hạn thanh toán</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            #{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            <div class="flex items-center">
                                @switch($payment->payment_type)
                                    @case('room_rent')
                                        <i class="fas fa-bed text-blue-500 mr-2"></i>
                                    @break
                                    @case('electricity')
                                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                                    @break
                                    @case('water')
                                        <i class="fas fa-tint text-blue-300 mr-2"></i>
                                    @break
                                    @default
                                        <i class="fas fa-receipt text-gray-500 mr-2"></i>
                                @endswitch
                                {{ $payment->payment_type_name }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $payment->month)->format('m/Y') }}
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">
                            {{ number_format($payment->amount) }} VNĐ
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-day mr-2 text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($payment->status == 'paid') bg-green-100 text-green-800
                                @elseif($payment->status == 'overdue') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                <i class="fas 
                                    @if($payment->status == 'paid') fa-check-circle
                                    @elseif($payment->status == 'overdue') fa-exclamation-triangle
                                    @else fa-clock @endif mr-1 text-xs">
                                </i>
                                {{ $payment->status_name }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-800 transition text-sm tooltip" data-tooltip="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($payment->status == 'pending')
                                <button class="text-green-600 hover:text-green-800 transition text-sm tooltip" data-tooltip="Thanh toán">
                                    <i class="fas fa-credit-card"></i>
                                </button>
                                @endif
                                <button class="text-gray-600 hover:text-gray-800 transition text-sm tooltip" data-tooltip="In hóa đơn">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-receipt text-4xl mb-3 text-gray-300"></i>
                            <p class="text-lg font-medium">Không có hóa đơn nào</p>
                            <p class="text-sm mt-1">
                                @if(request('status') || request('type') || request('month'))
                                Không tìm thấy hóa đơn phù hợp với bộ lọc.
                                <a href="{{ route('student.payments') }}" class="text-green-600 hover:text-green-800 font-medium">Xem tất cả hóa đơn</a>
                                @else
                                Chưa có hóa đơn thanh toán nào
                                @endif
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Thông tin thanh toán -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h4 class="font-semibold text-blue-800 text-sm mb-3 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>Thông tin thanh toán
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-blue-700 mb-1"><strong>Chủ tài khoản:</strong> Ban quản lý KTX</p>
                    <p class="text-blue-700 mb-1"><strong>Số tài khoản:</strong> 123456789</p>
                    <p class="text-blue-700"><strong>Ngân hàng:</strong> ABC Bank - Chi nhánh Hà Nội</p>
                </div>
                <div>
                    <p class="text-blue-700 mb-1"><strong>Nội dung chuyển khoản:</strong> MSV {{ $user->student_id }} - {{ $user->full_name }}</p>
                    <p class="text-blue-700 mb-1"><strong>Liên hệ hỗ trợ:</strong> 0123 456 789</p>
                    <p class="text-blue-700"><strong>Email:</strong> thanhtoan@ktx.edu.vn</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.tooltip {
    position: relative;
}

.tooltip::before {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
}

.tooltip:hover::before {
    opacity: 1;
    visibility: visible;
    bottom: calc(100% + 5px);
}
</style>
@endsection