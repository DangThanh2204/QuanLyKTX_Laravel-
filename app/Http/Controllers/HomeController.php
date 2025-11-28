<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $availableRooms = Room::where('status', 'available')
            ->where('available_beds', '>', 0)
            ->take(6)
            ->get();

        // Lấy thông tin user nếu đã đăng nhập
        $user = Auth::user();

        // Lấy thông báo đang hoạt động
        $notifications = Notification::where('is_active', true)
            ->where(function($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', now());
            })
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now());
            })
            ->orderBy('created_at', 'desc')
            ->take(5) // Giới hạn 5 thông báo mới nhất
            ->get();

        return view('home', compact('availableRooms', 'user', 'notifications'));
    }
}