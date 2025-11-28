@extends('layouts.dashboard')

@section('title', 'Quản lý người dùng - KTX')
@section('header-title', 'Quản lý người dùng')

@section('sidebar-content')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Danh sách người dùng</h2>
        <p class="text-gray-600">Quản lý tất cả người dùng trong hệ thống</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <div class="flex flex-wrap gap-4">
        <select id="statusFilter" class="border rounded px-3 py-2">
            <option value="">Tất cả trạng thái</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đã kích hoạt</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Đã khóa</option>
        </select>
        
        <select id="roleFilter" class="border rounded px-3 py-2">
            <option value="">Tất cả vai trò</option>
            <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Sinh viên</option>
            <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Quản lý</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
    </div>
</div>

<!-- Users Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thông tin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vai trò</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày đăng ký</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                @if($user->avatar)
                                    <img class="h-10 w-10 rounded-full" src="{{ $user->avatar_url }}" alt="">
                                @else
                                    <div class="h-10 w-10 bg-blue-500 rounded-full flex items-center justify-center text-white">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $user->full_name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                <div class="text-sm text-gray-500">{{ $user->student_id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($user->role == 'admin') bg-purple-100 text-purple-800
                            @elseif($user->role == 'manager') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            @if($user->role == 'admin') Quản trị viên
                            @elseif($user->role == 'manager') Quản lý
                            @else Sinh viên @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($user->status == 'active') bg-green-100 text-green-800
                            @elseif($user->status == 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($user->status == 'active') Đã kích hoạt
                            @elseif($user->status == 'pending') Chờ duyệt
                            @else Đã khóa @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-eye"></i> Xem
                        </a>
                        @if($user->status == 'pending')
                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-900 mr-3">
                                <i class="fas fa-check"></i> Duyệt
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        Không có người dùng nào
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $users->links() }}
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('statusFilter').addEventListener('change', function() {
        const status = this.value;
        const role = document.getElementById('roleFilter').value;
        let url = new URL(window.location.href);
        
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        
        if (role) {
            url.searchParams.set('role', role);
        }
        
        window.location.href = url.toString();
    });
    
    document.getElementById('roleFilter').addEventListener('change', function() {
        const role = this.value;
        const status = document.getElementById('statusFilter').value;
        let url = new URL(window.location.href);
        
        if (role) {
            url.searchParams.set('role', role);
        } else {
            url.searchParams.delete('role');
        }
        
        if (status) {
            url.searchParams.set('status', status);
        }
        
        window.location.href = url.toString();
    });
</script>
@endpush
@endsection