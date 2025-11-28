<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Room;
use App\Models\RoomRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function admin()
    {
        // Thêm số lượng đăng ký phòng chờ duyệt
        $pendingRegistrationsCount = RoomRegistration::where('status', 'pending')->count();
        
        $stats = [
            'totalStudents' => User::where('role', 'student')->count(),
            'totalRooms' => Room::count(),
            'availableRooms' => Room::where('status', 'available')->where('available_beds', '>', 0)->count(),
            'pendingRegistrations' => User::where('status', 'pending')->count(),
            'totalManagers' => User::where('role', 'manager')->count(),
            'occupiedRooms' => Room::where('status', 'full')->count(),
            'maintenanceRooms' => Room::where('status', 'maintenance')->count(),
            'pendingFeedbacks' => \App\Models\Feedback::whereIn('status', ['pending', 'in_progress'])->count(),
            'urgentFeedbacks' => \App\Models\Feedback::where('priority', 'urgent')->whereIn('status', ['pending', 'in_progress'])->count(),
            'pendingPayments' => \App\Models\Payment::where('status', 'pending')->count(),
        ];

        // Lấy danh sách đăng ký mới cần duyệt
        $pendingUsers = User::where('status', 'pending')
            ->where('role', 'student')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Lấy phòng cần bảo trì
        $maintenanceRooms = Room::where('status', 'maintenance')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        // Lấy phản ánh mới
        $recentFeedbacks = \App\Models\Feedback::with(['user', 'room'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 
            'pendingUsers', 
            'maintenanceRooms', 
            'recentFeedbacks',
            'pendingRegistrationsCount' // Thêm biến này
        ));
    }

    public function manager()
    {
        $stats = [
            'totalStudents' => User::where('role', 'student')->count(),
            'occupiedRooms' => Room::where('status', 'full')->count(),
            'maintenanceRooms' => Room::where('status', 'maintenance')->count(),
            'pendingRequests' => User::where('status', 'pending')->count(),
        ];

        return view('dashboard.manager', compact('stats'));
    }

    public function student()
    {
        $user = Auth::user();
        $room = $user->room;

        return view('dashboard.student', compact('user', 'room'));
    }
}