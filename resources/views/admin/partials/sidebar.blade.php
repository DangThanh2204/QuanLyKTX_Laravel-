<a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-tachometer-alt mr-3"></i>
    <span>Dashboard</span>
</a>
<a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-users mr-3"></i>
    <span>Quản lý người dùng</span>
</a>
<a href="{{ route('admin.rooms.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.rooms.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-bed mr-3"></i>
    <span>Quản lý phòng</span>
</a>
<!-- Thêm link Duyệt đăng ký phòng -->
<a href="{{ route('admin.room-registrations.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.room-registrations.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-clipboard-check mr-3"></i>
    <span>Duyệt đăng ký phòng</span>
    @if(isset($pendingRegistrationsCount) && $pendingRegistrationsCount > 0)
    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
        {{ $pendingRegistrationsCount }}
    </span>
    @endif
</a>
<a href="{{ route('admin.payments.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.payments.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-money-bill-wave mr-3"></i>
    <span>Quản lý thanh toán</span>
</a>
<a href="{{ route('admin.notifications.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.notifications.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-bell mr-3"></i>
    <span>Quản lý thông báo</span>
</a>
<a href="{{ route('admin.feedbacks.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.feedbacks.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-comments mr-3"></i>
    <span>Phản ánh & Hỗ trợ</span>
</a>
<a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-chart-bar mr-3"></i>
    <span>Báo cáo & Thống kê</span>
</a>
<a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2 {{ request()->routeIs('admin.settings.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-700' }}">
    <i class="fas fa-cog mr-3"></i>
    <span>Cài đặt hệ thống</span>
</a>

<!-- Nút Quay lại trang chủ -->
<a href="{{ route('home') }}" class="flex items-center px-4 py-2 mt-6 text-blue-200 hover:bg-blue-700 border-t border-blue-600 pt-4">
    <i class="fas fa-arrow-left mr-3"></i>
    <span>Quay lại trang chủ</span>
</a>