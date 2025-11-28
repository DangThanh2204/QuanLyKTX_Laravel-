<ul class="space-y-2">
    <li>
        <a href="{{ route('student.dashboard') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-tachometer-alt mr-3"></i>
            <span>Dashboard</span>
        </a>
    </li>
    
    @if(!Auth::user()->room_id)
    <li>
        <a href="{{ route('student.room-registration') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-bed mr-3"></i>
            <span>Đăng ký phòng</span>
        </a>
    </li>
    @else
    <li>
        <a href="{{ route('student.room') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-door-open mr-3"></i>
            <span>Thông tin phòng</span>
        </a>
    </li>
    @endif
    
    <li>
        <a href="{{ route('student.payments') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-money-bill-wave mr-3"></i>
            <span>Thanh toán</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('student.issues') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-comments mr-3"></i>
            <span>Phản ánh & Sự cố</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('student.notifications') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-bell mr-3"></i>
            <span>Thông báo</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('student.profile') }}" class="flex items-center px-4 py-3 text-white hover:bg-green-600 transition-colors duration-200 rounded-lg mx-2">
            <i class="fas fa-user mr-3"></i>
            <span>Hồ sơ cá nhân</span>
        </a>
    </li>
</ul>