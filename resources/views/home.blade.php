<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý Ký Túc Xá</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Thêm transition mượt mà cho dropdown */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease-in-out;
        }
        
        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Tạo lớp phủ để đóng dropdown khi click ra ngoài */
        .dropdown-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10;
            display: none;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-blue-600 text-white shadow-lg relative z-20">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-home text-2xl"></i>
                    <h1 class="text-2xl font-bold">Ký Túc Xá ĐH-CĐ</h1>
                </div>
                <nav class="hidden md:flex space-x-6">
                    <a href="#features" class="hover:text-blue-200 transition">Tính năng</a>
                    <a href="#rooms" class="hover:text-blue-200 transition">Phòng trống</a>
                    <a href="#about" class="hover:text-blue-200 transition">Giới thiệu</a>
                </nav>
                <div class="flex items-center space-x-4">
                    @auth
                    <!-- Hiển thị khi đã đăng nhập -->
                    <div class="flex items-center space-x-3">
                        <span class="text-blue-100">Xin chào, {{ Auth::user()->full_name }}</span>
                        <div class="relative">
                            <button id="user-menu-button" class="flex items-center space-x-2 bg-blue-500 px-3 py-2 rounded-lg hover:bg-blue-400 transition focus:outline-none">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-6 h-6 rounded-full">
                                @else
                                    <div class="w-6 h-6 bg-blue-300 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-white text-xs"></i>
                                    </div>
                                @endif
                                <span class="text-white">{{ Auth::user()->username }}</span>
                                <i class="fas fa-chevron-down text-white text-xs transition-transform duration-200" id="dropdown-chevron"></i>
                            </button>
                            
                            <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 dropdown-menu z-30">
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                    <i class="fas fa-user mr-2"></i>Hồ sơ
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Hiển thị khi chưa đăng nhập -->
                    <a href="{{ route('login') }}" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 transition">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register') }}" class="border border-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-500 transition">
                        Đăng ký
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-5xl font-bold mb-6">
                @auth
                Chào mừng trở lại, {{ Auth::user()->full_name }}!
                @else
                Chào mừng đến với Hệ Thống Quản Lý KTX
                @endauth
            </h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">
                @auth
                Hệ thống quản lý ký túc xá thông minh giúp bạn quản lý thông tin phòng, thanh toán và các tiện ích khác.
                @else
                Quản lý ký túc xá thông minh, tiện lợi và hiệu quả. Đăng ký phòng trực tuyến, thanh toán dễ dàng và nhiều tiện ích khác.
                @endauth
            </p>
            <div class="space-x-4">
                @auth
                <a href="{{ route('dashboard') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-50 transition">
                    <i class="fas fa-tachometer-alt mr-2"></i>Vào Dashboard
                </a>
                <a href="#features" class="border border-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-500 transition">
                    <i class="fas fa-info-circle mr-2"></i>Tìm hiểu thêm
                </a>
                @else
                <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-50 transition">
                    Đăng ký ngay
                </a>
                <a href="#features" class="border border-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-500 transition">
                    Tìm hiểu thêm
                </a>
                @endauth
            </div>
        </div>
    </section>
    
    <!-- Notifications Section -->
    <section class="bg-yellow-50 border-b border-yellow-200 py-6">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-yellow-800 flex items-center">
                    <i class="fas fa-bell mr-3"></i>Thông Báo Mới Nhất
                </h2>
                <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                    {{ count($notifications) }} thông báo
                </span>
            </div>
            
            @if($notifications->count() > 0)
            <div class="space-y-3">
                @foreach($notifications as $notification)
                <div class="bg-white rounded-lg shadow-sm border border-yellow-100 p-4 hover:shadow-md transition">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                @switch($notification->type)
                                    @case('electricity')
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium mr-2">
                                            <i class="fas fa-bolt mr-1"></i>Điện
                                        </span>
                                    @break
                                    @case('payment')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-medium mr-2">
                                            <i class="fas fa-money-bill-wave mr-1"></i>Thanh toán
                                        </span>
                                    @break
                                    @case('maintenance')
                                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs font-medium mr-2">
                                            <i class="fas fa-tools mr-1"></i>Bảo trì
                                        </span>
                                    @break
                                    @default
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium mr-2">
                                            <i class="fas fa-info-circle mr-1"></i>Thông báo
                                        </span>
                                @endswitch
                                <span class="text-gray-500 text-sm">
                                    {{ $notification->created_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-gray-800 mb-1">{{ $notification->title }}</h3>
                            <p class="text-gray-600 text-sm">{{ Str::limit($notification->content, 150) }}</p>
                            
                            @if($notification->start_date || $notification->end_date)
                            <div class="mt-2 text-xs text-gray-500">
                                @if($notification->start_date)
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    Từ: {{ \Carbon\Carbon::parse($notification->start_date)->format('d/m/Y H:i') }}
                                @endif
                                @if($notification->end_date)
                                    <i class="fas fa-calendar-check ml-3 mr-1"></i>
                                    Đến: {{ \Carbon\Carbon::parse($notification->end_date)->format('d/m/Y H:i') }}
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            @auth
            <div class="text-center mt-6">
                <a href="{{ route('admin.notifications.index') }}" class="text-yellow-700 hover:text-yellow-800 font-semibold text-sm">
                    <i class="fas fa-list mr-1"></i>Xem tất cả thông báo
                </a>
            </div>
            @endauth
            
            @else
            <div class="text-center py-8">
                <i class="fas fa-bell-slash text-yellow-300 text-4xl mb-3"></i>
                <p class="text-yellow-700">Hiện không có thông báo nào</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Tính Năng Nổi Bật</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bed text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Đăng ký phòng trực tuyến</h3>
                    <p class="text-gray-600">Chọn và đăng ký phòng ưng ý một cách nhanh chóng và thuận tiện.</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Thanh toán điện tử</h3>
                    <p class="text-gray-600">Thanh toán tiền phòng, điện nước online an toàn và bảo mật.</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Hỗ trợ & Phản ánh</h3>
                    <p class="text-gray-600">Gửi phản ánh sự cố và nhận hỗ trợ nhanh chóng từ ban quản lý.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Available Rooms Section -->
    <section id="rooms" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Phòng Còn Trống</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($availableRooms as $room)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <div class="bg-blue-500 text-white p-4">
                        <h3 class="text-xl font-semibold">Phòng {{ $room->room_number }}</h3>
                        <p class="text-blue-100">{{ $room->room_type == 'vip' ? 'Phòng VIP' : 'Phòng Tiêu Chuẩn' }}</p>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-gray-600">
                                <i class="fas fa-bed mr-2"></i>
                                {{ $room->available_beds }}/{{ $room->bed_count }} giường trống
                            </span>
                            <span class="text-green-600 font-semibold">
                                {{ number_format($room->price) }} VNĐ
                            </span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">{{ $room->description }}</p>
                        @auth
                        <a href="" class="block w-full bg-blue-500 text-white text-center py-2 rounded hover:bg-blue-600 transition">
                            Đăng ký phòng
                        </a>
                        @else
                        <a href="{{ route('register') }}" class="block w-full bg-blue-500 text-white text-center py-2 rounded hover:bg-blue-600 transition">
                            Đăng ký ngay
                        </a>
                        @endauth
                    </div>
                </div>
                @endforeach
            </div>
            
            @auth
            <div class="text-center mt-8">
                <a href="" class="bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 transition">
                    Xem tất cả phòng trống và đăng ký
                </a>
            </div>
            @else
            <div class="text-center mt-8">
                <a href="{{ route('register') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 transition">
                    Đăng ký tài khoản để đặt phòng
                </a>
            </div>
            @endauth
        </div>
    </section>

    <!-- User Stats Section (chỉ hiển thị khi đã đăng nhập) -->
    @auth
    <section class="py-16 bg-blue-600 text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8">Thống Kê Cá Nhân</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                <div class="text-center p-6 bg-blue-500 rounded-lg">
                    <div class="text-3xl font-bold mb-2">
                        @if($user->room)
                        {{ $user->room->room_number }}
                        @else
                        --
                        @endif
                    </div>
                    <div class="text-blue-100">Phòng hiện tại</div>
                </div>
                <div class="text-center p-6 bg-blue-500 rounded-lg">
                    <div class="text-3xl font-bold mb-2">
                        @if($user->room)
                        {{ number_format($user->room->price) }}
                        @else
                        0
                        @endif
                    </div>
                    <div class="text-blue-100">Giá phòng (VNĐ)</div>
                </div>
                <div class="text-center p-6 bg-blue-500 rounded-lg">
                    <div class="text-3xl font-bold mb-2">1</div>
                    <div class="text-blue-100">Sự cố đang xử lý</div>
                </div>
                <div class="text-center p-6 bg-blue-500 rounded-lg">
                    <div class="text-3xl font-bold mb-2">12</div>
                    <div class="text-blue-100">Ngày ở lại</div>
                </div>
            </div>
        </div>
    </section>
    @endauth

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Ký Túc Xá</h3>
                    <p class="text-gray-400">Hệ thống quản lý ký túc xá thông minh và hiện đại.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Liên kết nhanh</h4>
                    <ul class="space-y-2 text-gray-400">
                        @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a></li>
                        <li><a href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                               class="hover:text-white transition">Đăng xuất</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                        @else
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Đăng nhập</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Đăng ký</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Liên hệ</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-phone mr-2"></i> 0123 456 789</li>
                        <li><i class="fas fa-envelope mr-2"></i> ktx@university.edu.vn</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> 123 Đường ABC, TP.HCM</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Trạng thái hệ thống</h4>
                    <div class="flex items-center text-green-400">
                        <i class="fas fa-circle text-green-400 mr-2 text-xs"></i>
                        <span>Đang hoạt động</span>
                    </div>
                    @auth
                    <div class="mt-2 text-sm text-gray-400">
                        Đăng nhập lúc: {{ now()->format('H:i d/m/Y') }}
                    </div>
                    @endauth
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; 2024 Hệ Thống Quản Lý Ký Túc Xá. All rights reserved.</p>
                @auth
                <p class="text-sm mt-2">Xin chào <span class="text-blue-300">{{ Auth::user()->full_name }}</span> | Vai trò: 
                    <span class="font-semibold">
                        @if(Auth::user()->isAdmin())
                        Quản trị viên
                        @elseif(Auth::user()->isManager())
                        Quản lý
                        @else
                        Sinh viên
                        @endif
                    </span>
                </p>
                @endauth
            </div>
        </div>
    </footer>

    <!-- Overlay để đóng dropdown khi click ra ngoài -->
    <div id="dropdown-overlay" class="dropdown-overlay"></div>

    <!-- Thêm JavaScript cho dropdown menu -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdown = document.getElementById('user-dropdown');
            const dropdownChevron = document.getElementById('dropdown-chevron');
            const dropdownOverlay = document.getElementById('dropdown-overlay');
            
            if (userMenuButton && userDropdown) {
                // Toggle dropdown khi click vào nút user menu
                userMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('show');
                    dropdownChevron.classList.toggle('rotate-180');
                    
                    // Hiển thị hoặc ẩn overlay
                    if (userDropdown.classList.contains('show')) {
                        dropdownOverlay.style.display = 'block';
                    } else {
                        dropdownOverlay.style.display = 'none';
                    }
                });
                
                // Đóng dropdown khi click ra ngoài
                dropdownOverlay.addEventListener('click', function() {
                    userDropdown.classList.remove('show');
                    dropdownChevron.classList.remove('rotate-180');
                    dropdownOverlay.style.display = 'none';
                });
                
                // Ngăn chặn đóng dropdown khi click vào dropdown
                userDropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });
    </script>
</body>
</html>