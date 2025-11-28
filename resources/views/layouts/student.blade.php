<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Dashboard - KTX')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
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
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-green-700 text-white w-64 flex-shrink-0">
            <div class="p-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <i class="fas fa-home text-xl"></i>
                    <span class="text-lg font-bold">KTX Student</span>
                </a>
            </div>
            
            <nav class="mt-6">
                @yield('sidebar-content')
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm relative z-20">
                <div class="flex items-center justify-between px-6 py-4">
                    <h1 class="text-2xl font-semibold text-gray-800">@yield('header-title', 'Dashboard Sinh Viên')</h1>
                    
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">Xin chào, {{ Auth::user()->full_name }}</span>
                        <div class="relative">
                            <button id="user-menu-button" class="flex items-center space-x-2 focus:outline-none transition-all duration-200 hover:bg-gray-100 rounded-full p-1">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-8 h-8 rounded-full">
                                @else
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                                <span class="text-gray-700">{{ Auth::user()->username }}</span>
                                <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200" id="dropdown-chevron"></i>
                            </button>
                            
                            <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 dropdown-menu z-30">
                                <a href="{{ route('student.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                    <i class="fas fa-user mr-2"></i>Hồ sơ
                                </a>
                                <a href="{{ route('student.payments') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                    <i class="fas fa-money-bill-wave mr-2"></i>Thanh toán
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
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                        {{ session('info') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Overlay để đóng dropdown khi click ra ngoài -->
    <div id="dropdown-overlay" class="dropdown-overlay"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdown = document.getElementById('user-dropdown');
            const dropdownChevron = document.getElementById('dropdown-chevron');
            const dropdownOverlay = document.getElementById('dropdown-overlay');
            
            if (userMenuButton) {
                userMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('show');
                    dropdownChevron.classList.toggle('rotate-180');
                    
                    if (userDropdown.classList.contains('show')) {
                        dropdownOverlay.style.display = 'block';
                    } else {
                        dropdownOverlay.style.display = 'none';
                    }
                });
                
                dropdownOverlay.addEventListener('click', function() {
                    userDropdown.classList.remove('show');
                    dropdownChevron.classList.remove('rotate-180');
                    dropdownOverlay.style.display = 'none';
                });
                
                userDropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>