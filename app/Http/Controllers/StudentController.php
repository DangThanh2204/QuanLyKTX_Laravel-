<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Feedback;
use App\Models\Notification;
use App\Models\User;
use App\Models\Room; 
use App\Models\RoomRegistration; 
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('student');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $room = $user->room;
        
        // Thống kê cá nhân
        $stats = [
            'daysStayed' => $user->created_at->diffInDays(now()),
            'pendingPayments' => Payment::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'activeIssues' => Feedback::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
            'unreadNotifications' => Notification::active()->count()
        ];

        // Thanh toán gần đây
        $recentPayments = Payment::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Phản ánh gần đây
        $recentFeedbacks = Feedback::where('user_id', $user->id)
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Thông báo mới
        $notifications = Notification::active()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'user', 
            'room', 
            'stats', 
            'recentPayments', 
            'recentFeedbacks', 
            'notifications'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('student.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:15',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->full_name = $request->full_name;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->route('student.profile')->with('success', 'Cập nhật thông tin thành công!');
    }

    public function room()
{
    $user = Auth::user();
    $room = $user->room;
    
    // Kiểm tra nếu đã có phòng
    if ($room) {
        $roommates = User::where('room_id', $room->id)
            ->where('id', '!=', $user->id)
            ->get();

        return view('student.room', compact('user', 'room', 'roommates'));
    }
    
    // Kiểm tra nếu có đăng ký phòng đang chờ duyệt
    $pendingRegistration = RoomRegistration::where('user_id', $user->id)
        ->where('status', 'pending')
        ->with('room')
        ->first();
    
    if ($pendingRegistration) {
        return view('student.room', [
            'user' => $user,
            'room' => $pendingRegistration->room,
            'roommates' => collect(),
            'registration_status' => 'pending'
        ])->with('info', 'Đăng ký phòng của bạn đang chờ duyệt. Vui lòng chờ quản lý xử lý!');
    }
    
    // Nếu chưa có phòng và chưa đăng ký
    return redirect()->route('student.room-registration')->with('info', 'Bạn chưa có phòng. Vui lòng đăng ký phòng!');
}

    public function payments(Request $request)
    {
        $user = Auth::user();
        
        // Lấy các tham số lọc
        $status = $request->get('status');
        $type = $request->get('type');
        $month = $request->get('month');
        
        // Query cơ bản
        $query = Payment::where('user_id', $user->id);
        
        // Áp dụng bộ lọc trạng thái
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        // Áp dụng bộ lọc loại thanh toán
        if ($type && $type !== 'all') {
            $query->where('payment_type', $type);
        }
        
        // Áp dụng bộ lọc tháng
        if ($month && $month !== 'all') {
            $query->where('month', $month);
        }
        
        $payments = $query->orderBy('created_at', 'desc')->get();

        $totalPaid = Payment::where('user_id', $user->id)
            ->where('status', 'paid')
            ->sum('amount');

        $pendingAmount = Payment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');

        // Lấy các tháng có dữ liệu để hiển thị trong filter
        $availableMonths = Payment::where('user_id', $user->id)
            ->select('month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');

        return view('student.payments', compact(
            'user', 
            'payments', 
            'totalPaid', 
            'pendingAmount',
            'availableMonths'
        ));
    }

    public function issues(Request $request)
    {
        $user = Auth::user();
        
        // Lấy tham số lọc
        $status = $request->get('status');
        $category = $request->get('category');
        $priority = $request->get('priority');
        
        // Query cơ bản
        $query = Feedback::where('user_id', $user->id)
            ->with('room');
        
        // Áp dụng bộ lọc trạng thái
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        // Áp dụng bộ lọc danh mục
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }
        
        // Áp dụng bộ lọc mức độ ưu tiên
        if ($priority && $priority !== 'all') {
            $query->where('priority', $priority);
        }
        
        $issues = $query->orderBy('created_at', 'desc')->get();

        return view('student.issues', compact('user', 'issues'));
    }

    public function createIssue(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:equipment,cleaning,security,other',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        // Kiểm tra xem user đã có phòng chưa
        if (!$request->user()->room_id) {
            return redirect()->back()->with('error', 'Bạn cần có phòng trước khi gửi phản ánh!');
        }

        Feedback::create([
            'user_id' => Auth::id(),
            'room_id' => Auth::user()->room_id,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);

        return redirect()->route('student.issues')->with('success', 'Gửi phản ánh thành công!');
    }

    public function notifications(Request $request)
    {
        $user = Auth::user();
        
        // Lấy các tham số lọc từ request
        $type = $request->get('type');
        $status = $request->get('status');
        
        // Query cơ bản cho thông báo active
        $query = Notification::query();
        
        // Áp dụng bộ lọc loại thông báo
        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }
        
        // Áp dụng bộ lọc trạng thái
        if ($status && $status !== 'all') {
            if ($status === 'active') {
                $query->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('start_date')
                            ->orWhere('start_date', '<=', now());
                    })
                    ->where(function($q) {
                        $q->whereNull('end_date')
                            ->orWhere('end_date', '>=', now());
                    });
            } elseif ($status === 'inactive') {
                $query->where(function($q) {
                    $q->where('is_active', false)
                        ->orWhere(function($q2) {
                            $q2->whereNotNull('end_date')
                                ->where('end_date', '<', now());
                        });
                });
            }
        } else {
            // Mặc định hiển thị thông báo active
            $query->where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('start_date')
                        ->orWhere('start_date', '<=', now());
                })
                ->where(function($q) {
                    $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                });
        }
        
        $notifications = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(request()->query());

        return view('student.notifications', compact('user', 'notifications'));
    }

    public function roomRegistration()
    {
        $user = Auth::user();
        
        // Kiểm tra nếu đã có phòng
        if ($user->room_id) {
            return redirect()->route('student.dashboard')->with('info', 'Bạn đã có phòng!');
        }

        $availableRooms = \App\Models\Room::where('status', 'available')
            ->where('available_beds', '>', 0)
            ->get();

        return view('student.room-registration', compact('user', 'availableRooms'));
    }

    public function registerRoom(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id'
        ]);

        // Kiểm tra xem sinh viên đã đăng ký phòng chưa
        $existingRegistration = RoomRegistration::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRegistration) {
            return redirect()->back()->with('error', 'Bạn đã có đăng ký phòng đang chờ duyệt hoặc đã được duyệt!');
        }

        // Kiểm tra phòng còn chỗ trống không
        $room = Room::find($request->room_id);
        if (!$room || $room->available_beds <= 0) {
            return redirect()->back()->with('error', 'Phòng này đã hết chỗ trống!');
        }

        // Tạo đăng ký phòng
        RoomRegistration::create([
            'user_id' => auth()->id(),
            'room_id' => $request->room_id,
            'status' => 'pending'
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Đăng ký phòng thành công! Vui lòng chờ ban quản lý duyệt.');
    }
}