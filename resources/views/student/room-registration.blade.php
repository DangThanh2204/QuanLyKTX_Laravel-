@extends('layouts.student')

@section('title', 'Đăng ký phòng - KTX')
@section('header-title', 'Đăng ký phòng ở')

@section('sidebar-content')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hiển thị thông báo -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Kiểm tra nếu đã có đăng ký đang chờ -->
    @php
        $pendingRegistration = \App\Models\RoomRegistration::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();
    @endphp

    @if($pendingRegistration)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <i class="fas fa-clock text-yellow-500 text-xl mt-1 mr-3"></i>
            <div class="flex-1">
                <h4 class="font-semibold text-yellow-800">Đăng ký đang chờ duyệt</h4>
                <p class="text-sm text-yellow-700 mt-1">
                    Bạn đã đăng ký <strong>Phòng {{ $pendingRegistration->room->room_number }}</strong> 
                    vào lúc {{ $pendingRegistration->created_at->format('d/m/Y H:i') }}.
                    Vui lòng chờ ban quản lý duyệt đăng ký.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Thông báo quan trọng -->
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-500 text-xl mt-1 mr-3"></i>
            <div>
                <h4 class="font-semibold text-blue-800">Thông tin đăng ký phòng</h4>
                <p class="text-sm text-blue-700 mt-1">
                    Chọn phòng phù hợp và đăng ký. Mỗi sinh viên chỉ được đăng ký một phòng. 
                    Phòng sẽ được xác nhận sau khi ban quản lý duyệt.
                </p>
            </div>
        </div>
    </div>

    @if(!$pendingRegistration && !Auth::user()->room_id)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 min-h-[600px]">
        <!-- Danh sách phòng trống -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg border border-gray-200 h-full flex flex-col">
                <div class="px-6 py-4 bg-green-600 text-white rounded-t-lg">
                    <h2 class="text-xl font-bold">Danh sách phòng trống</h2>
                    <p class="text-green-100 text-sm mt-1">{{ $availableRooms->where('available_beds', '>', 0)->count() }} phòng có sẵn</p>
                </div>
                
                <div class="flex-1">
                    <form id="room-selection-form" class="h-full flex flex-col">
                        <div class="p-4 overflow-y-auto max-h-[550px] custom-scroll">
                            @php
                                $filteredRooms = $availableRooms->where('available_beds', '>', 0);
                            @endphp
                            
                            @if($filteredRooms->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($filteredRooms as $room)
                                <div class="border border-gray-200 rounded-lg hover:shadow-md transition-all cursor-pointer room-card bg-white"
                                    data-room-id="{{ $room->id }}"
                                    data-room-number="{{ $room->room_number }}"
                                    data-room-type="{{ $room->room_type === 'vip' ? 'VIP' : 'Tiêu chuẩn' }}"
                                    data-bed-count="{{ $room->bed_count }}"
                                    data-available-beds="{{ $room->available_beds }}"
                                    data-price="{{ $room->price }}">
                                    <input type="radio" name="selected_room" value="{{ $room->id }}" id="room_{{ $room->id }}" class="hidden">
                                    
                                    <div class="p-4">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-800">Phòng {{ $room->room_number }}</h3>
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                                    {{ $room->room_type === 'vip' ? 'VIP' : 'Tiêu chuẩn' }}
                                                </span>
                                            </div>
                                            <span class="text-lg font-bold text-green-600">
                                                {{ number_format($room->price) }}<span class="text-xs"> VNĐ</span>
                                            </span>
                                        </div>
                                        
                                        <div class="flex items-center text-sm text-gray-600 mb-3">
                                            <i class="fas fa-bed mr-2 text-green-500"></i>
                                            <span>{{ $room->available_beds }}/{{ $room->bed_count }} giường trống</span>
                                        </div>
                                        
                                        <div class="flex flex-wrap gap-1 text-xs text-gray-500 mb-3">
                                            @if($room->room_type === 'vip')
                                            <span class="bg-blue-100 px-2 py-1 rounded text-blue-800">Máy lạnh</span>
                                            <span class="bg-blue-100 px-2 py-1 rounded text-blue-800">TV</span>
                                            <span class="bg-blue-100 px-2 py-1 rounded text-blue-800">Tủ lạnh</span>
                                            @else
                                            <span class="bg-gray-100 px-2 py-1 rounded">WiFi</span>
                                            <span class="bg-gray-100 px-2 py-1 rounded">Quạt</span>
                                            <span class="bg-gray-100 px-2 py-1 rounded">Tủ đồ</span>
                                            @endif
                                        </div>
                                        
                                        @if($room->description)
                                        <div class="text-xs text-gray-500 mb-3">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            {{ Str::limit($room->description, 80) }}
                                        </div>
                                        @endif
                                        
                                        <label for="room_{{ $room->id }}" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded font-semibold room-select-btn block text-center cursor-pointer transition">
                                            Chọn phòng
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-bed text-4xl mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium">Hiện không có phòng trống</p>
                                <p class="text-sm mt-1">Vui lòng quay lại sau hoặc liên hệ ban quản lý</p>
                            </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Form đăng ký -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="bg-white rounded-lg border border-gray-200 flex-1 flex flex-col">
                <div class="bg-green-600 px-6 py-4 rounded-t-lg">
                    <h3 class="text-lg font-bold text-white">Đăng ký phòng</h3>
                </div>
                
                <div class="p-5 flex-1 flex flex-col">
                    <form action="{{ route('student.room-registration.submit') }}" method="POST" id="registration-form" class="flex-1 flex flex-col">
                        @csrf
                        <input type="hidden" name="room_id" id="room_id">
                        
                        <div class="space-y-4 flex-1">
                            <div id="selected-room-info" class="hidden bg-green-50 border border-green-200 rounded p-4">
                                <h4 class="font-semibold text-green-800 text-sm mb-2">Phòng đã chọn:</h4>
                                <p class="text-green-700 font-bold" id="selected-room-text"></p>
                                <p class="text-green-600 text-sm mt-1" id="selected-room-details"></p>
                            </div>
                            
                            <div class="bg-gray-50 rounded p-4">
                                <h4 class="font-semibold text-gray-700 mb-3 text-sm">Thông tin sinh viên</h4>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Họ và tên</label>
                                        <div class="w-full px-3 py-2 border border-gray-200 rounded bg-white text-gray-700">
                                            {{ $user->full_name }}
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Mã sinh viên</label>
                                        <div class="w-full px-3 py-2 border border-gray-200 rounded bg-white text-gray-700">
                                            {{ $user->student_id }}
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Email</label>
                                        <div class="w-full px-3 py-2 border border-gray-200 rounded bg-white text-gray-700">
                                            {{ $user->email }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                                <h4 class="font-semibold text-yellow-800 text-sm mb-2">Lưu ý quan trọng</h4>
                                <ul class="text-xs text-yellow-700 space-y-1">
                                    <li>• Mỗi sinh viên chỉ được đăng ký 1 phòng</li>
                                    <li>• Đăng ký cần được ban quản lý duyệt</li>
                                    <li>• Không thể hủy đăng ký sau khi gửi</li>
                                    <li>• Thời gian duyệt: 1-3 ngày làm việc</li>
                                </ul>
                            </div>
                            
                            <div class="mt-auto">
                                <button type="submit" id="submit-btn" disabled
                                        class="w-full bg-gray-300 text-gray-500 py-3 px-4 rounded font-semibold cursor-not-allowed transition">
                                    Chọn phòng để đăng ký
                                </button>
                                <p class="text-xs text-gray-500 text-center mt-2">
                                    Chọn một phòng từ danh sách để đăng ký
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Thông tin hỗ trợ -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-bold text-blue-800 text-sm mb-3">Hỗ trợ đăng ký</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center">
                        <i class="fas fa-phone text-blue-600 mr-2"></i>
                        <span class="text-blue-800">0123 456 789</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                        <span class="text-blue-800">support@ktx.edu.vn</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-blue-600 mr-2"></i>
                        <span class="text-blue-800">8:00 - 17:00 (T2-T6)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @elseif(Auth::user()->room_id)
    <!-- Đã có phòng -->
    <div class="bg-white rounded-lg border border-gray-200 p-8 text-center">
        <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Bạn đã có phòng!</h2>
        <p class="text-gray-600 mb-4">Bạn đã được xếp vào <strong>Phòng {{ Auth::user()->room->room_number }}</strong></p>
        <a href="{{ route('student.room') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold">
            Xem thông tin phòng
        </a>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomCards = document.querySelectorAll('.room-card');
    const roomIdInput = document.getElementById('room_id');
    const selectedRoomInfo = document.getElementById('selected-room-info');
    const selectedRoomText = document.getElementById('selected-room-text');
    const selectedRoomDetails = document.getElementById('selected-room-details');
    const submitBtn = document.getElementById('submit-btn');
    const roomSelectionForm = document.getElementById('room-selection-form');
    
    function selectRoom(card) {
        // Reset tất cả card
        roomCards.forEach(c => {
            c.classList.remove('border-green-500', 'ring-2', 'ring-green-200', 'bg-green-50');
            c.classList.add('border-gray-200');
        });
        
        // Highlight card được chọn
        card.classList.add('border-green-500', 'ring-2', 'ring-green-200', 'bg-green-50');
        card.classList.remove('border-gray-200');
        
        const roomId = card.dataset.roomId;
        const roomNumber = card.dataset.roomNumber;
        const roomType = card.dataset.roomType;
        const bedCount = card.dataset.bedCount;
        const availableBeds = card.dataset.availableBeds;
        const price = card.dataset.price;
        
        roomIdInput.value = roomId;
        selectedRoomText.textContent = `Phòng ${roomNumber} - ${roomType}`;
        selectedRoomDetails.textContent = `${availableBeds}/${bedCount} giường trống - ${new Intl.NumberFormat('vi-VN').format(price)} VNĐ/tháng`;
        selectedRoomInfo.classList.remove('hidden');
        
        submitBtn.disabled = false;
        submitBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        submitBtn.classList.add('bg-green-600', 'hover:bg-green-700', 'text-white', 'cursor-pointer');
        submitBtn.textContent = 'Gửi đăng ký ngay';
        
        // Scroll đến form đăng ký
        document.querySelector('#registration-form').scrollIntoView({ 
            behavior: 'smooth', 
            block: 'start' 
        });
    }
    
    roomCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Ngăn sự kiện khi click vào label
            if (e.target.tagName === 'LABEL') return;
            
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            selectRoom(this);
        });
    });
    
    // Xử lý change event cho radio buttons
    roomSelectionForm.addEventListener('change', function(e) {
        if (e.target.type === 'radio') {
            const card = e.target.closest('.room-card');
            selectRoom(card);
        }
    });
    
    // Xử lý submit form
    const registrationForm = document.getElementById('registration-form');
    registrationForm.addEventListener('submit', function(e) {
        const roomId = roomIdInput.value;
        if (!roomId) {
            e.preventDefault();
            alert('Vui lòng chọn một phòng trước khi đăng ký!');
            return;
        }
        
        // Hiển thị loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Đang xử lý...';
        
        // Cho phép form submit
        return true;
    });
});
</script>

<style>
.room-card { 
    transition: all 0.2s ease; 
    cursor: pointer;
}
.room-card:hover { 
    transform: translateY(-2px); 
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
.min-h-\[600px\] { 
    min-height: 600px; 
}
.custom-scroll {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 #f7fafc;
}
.custom-scroll::-webkit-scrollbar {
    width: 6px;
}
.custom-scroll::-webkit-scrollbar-track {
    background: #f7fafc;
}
.custom-scroll::-webkit-scrollbar-thumb {
    background-color: #cbd5e0;
    border-radius: 3px;
}
</style>
@endsection