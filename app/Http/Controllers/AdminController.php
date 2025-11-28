<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Room;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Feedback;
use App\Models\RoomRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    // Quản lý người dùng
    public function usersIndex(Request $request)
    {
        $query = User::with('room');
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filter by role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(10);
            
        return view('admin.users.index', compact('users'));
    }

    public function userShow(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function userUpdateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,pending'
        ]);

        $user->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function userApprove(User $user)
    {
        $user->update(['status' => 'active']);
        return redirect()->back()->with('success', 'Đã duyệt tài khoản thành công!');
    }

    // Quản lý phòng
    public function roomsIndex()
    {
        $rooms = Room::orderBy('room_number')->paginate(12);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function roomCreate()
    {
        return view('admin.rooms.create');
    }

    public function roomStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|unique:rooms|max:10',
            'room_type' => 'required|in:standard,vip',
            'bed_count' => 'required|integer|min:1|max:8',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Room::create([
            'room_number' => $request->room_number,
            'room_type' => $request->room_type,
            'bed_count' => $request->bed_count,
            'available_beds' => $request->bed_count,
            'price' => $request->price,
            'description' => $request->description,
            'status' => 'available'
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Thêm phòng mới thành công!');
    }

    public function roomEdit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function roomUpdate(Request $request, Room $room)
    {
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|max:10|unique:rooms,room_number,' . $room->id,
            'room_type' => 'required|in:standard,vip',
            'bed_count' => 'required|integer|min:1|max:8',
            'available_beds' => 'required|integer|min:0|max:' . $request->bed_count,
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,full,maintenance',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $room->update($request->all());

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Cập nhật thông tin phòng thành công!');
    }

    public function roomDestroy(Room $room)
    {
        // Kiểm tra xem phòng có sinh viên đang ở không
        if ($room->users()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Không thể xóa phòng đang có sinh viên ở!');
        }

        $room->delete();
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Xóa phòng thành công!');
    }

    // Báo cáo và thống kê
    public function reportsIndex()
    {
        // Tính tổng doanh thu (giả định: giá phòng * số phòng đầy)
        $totalRevenue = Room::where('status', 'full')->sum('price');
            
        // Tính tỷ lệ lấp đầy
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'full')->count();
        $roomOccupancyRate = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;

        // Đăng ký mới nhất
        $recentRegistrations = User::where('role', 'student')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Các biến thống kê khác
        $pendingRegistrations = User::where('status', 'pending')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();
        $totalUsers = User::count();
        $availableRooms = Room::where('status', 'available')->where('available_beds', '>', 0)->count();

        return view('admin.reports.index', compact(
            'totalRevenue', 
            'roomOccupancyRate', 
            'recentRegistrations',
            'pendingRegistrations',
            'maintenanceRooms',
            'totalUsers',
            'totalRooms',
            'occupiedRooms',
            'availableRooms'
        ));
    }

    // Cài đặt hệ thống
    public function settingsIndex()
    {
        return view('admin.settings.index');
    }

    public function settingsUpdate(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:100',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string|max:15',
            'address' => 'required|string|max:200',
        ]);

        // Ở đây bạn có thể lưu vào database hoặc file config
        // Tạm thời hiển thị thông báo thành công
        return redirect()->back()->with('success', 'Cập nhật cài đặt thành công!');
    }

    // Quản lý thông báo
    public function notificationsIndex()
    {
        $notifications = Notification::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.notifications.index', compact('notifications'));
    }

    public function notificationCreate()
    {
        return view('admin.notifications.create');
    }

    public function notificationStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:electricity,payment,maintenance,general',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Notification::create([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active'),
            'created_by' => auth()->id()
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Thêm thông báo mới thành công!');
    }

    public function notificationEdit(Notification $notification)
    {
        return view('admin.notifications.edit', compact('notification'));
    }

    public function notificationUpdate(Request $request, Notification $notification)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:electricity,payment,maintenance,general',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $notification->update([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Cập nhật thông báo thành công!');
    }

    public function notificationDestroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index')
            ->with('success', 'Xóa thông báo thành công!');
    }

    // Quản lý thanh toán
    public function paymentsIndex(Request $request)
    {
        $query = Payment::with(['user', 'room']);
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('month') && $request->month != '') {
            $query->where('month', $request->month);
        }
        
        $payments = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $pendingAmount = Payment::where('status', 'pending')->sum('amount');
        
        return view('admin.payments.index', compact('payments', 'totalRevenue', 'pendingAmount'));
    }

    public function paymentShow(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function paymentUpdateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,overdue'
        ]);

        $updateData = ['status' => $request->status];
        
        if ($request->status === 'paid') {
            $updateData['paid_date'] = now();
        }

        $payment->update($updateData);

        return redirect()->back()->with('success', 'Cập nhật trạng thái thanh toán thành công!');
    }

    // Quản lý phản ánh & hỗ trợ
    public function feedbacksIndex(Request $request)
    {
        $query = Feedback::with(['user', 'room', 'assignedTo']);
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('priority') && $request->priority != '') {
            $query->where('priority', $request->priority);
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        
        $feedbacks = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $pendingCount = Feedback::whereIn('status', ['pending', 'in_progress'])->count();
        $urgentCount = Feedback::where('priority', 'urgent')->whereIn('status', ['pending', 'in_progress'])->count();
        
        return view('admin.feedbacks.index', compact('feedbacks', 'pendingCount', 'urgentCount'));
    }

    public function feedbackShow(Feedback $feedback)
    {
        $managers = User::where('role', 'manager')->get();
        return view('admin.feedbacks.show', compact('feedback', 'managers'));
    }

    public function feedbackUpdate(Request $request, Feedback $feedback)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,closed',
            'priority' => 'required|in:low,medium,high,urgent',
            'admin_notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $updateData = $request->only(['status', 'priority', 'admin_notes', 'assigned_to']);
        
        if ($request->status === 'resolved' && $feedback->status !== 'resolved') {
            $updateData['resolved_at'] = now();
        }

        $feedback->update($updateData);

        return redirect()->back()->with('success', 'Cập nhật phản ánh thành công!');
    }

    // Quản lý đăng ký phòng
    public function roomRegistrationsIndex(Request $request)
    {
        $pendingRegistrationsCount = RoomRegistration::where('status', 'pending')->count();
        
        $query = RoomRegistration::with(['user', 'room'])
            ->where('status', 'pending');
            
        if ($request->has('room_number')) {
            $query->whereHas('room', function($q) use ($request) {
                $q->where('room_number', 'like', '%' . $request->room_number . '%');
            });
        }
        
        $registrations = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.room-registrations.index', compact('registrations', 'pendingRegistrationsCount'));
    }

    public function approveRoomRegistration(Request $request, $registrationId)
    {
        try {
            DB::transaction(function () use ($registrationId) {
                // Tìm đăng ký phòng
                $registration = RoomRegistration::findOrFail($registrationId);
                
                // Tìm phòng
                $room = Room::findOrFail($registration->room_id);
                
                // Kiểm tra còn giường trống không
                if ($room->available_beds <= 0) {
                    throw new \Exception('Phòng '.$room->room_number.' đã hết chỗ trống! Không thể duyệt đăng ký.');
                }

                // Kiểm tra xem user đã có phòng chưa
                $user = User::findOrFail($registration->user_id);
                if ($user->room_id) {
                    throw new \Exception('Sinh viên '.$user->full_name.' đã có phòng! Không thể duyệt đăng ký mới.');
                }
                
                // Cập nhật thông tin sinh viên - GÁN PHÒNG
                $user->update([
                    'room_id' => $room->id,
                    'status' => 'active'
                ]);
                
                // GIẢM số lượng giường trống (vì thêm 1 sinh viên vào)
                $room->decrement('available_beds');
                
                // Cập nhật trạng thái phòng nếu hết chỗ
                if ($room->available_beds == 0) {
                    $room->update(['status' => 'full']);
                }
                
                // Cập nhật trạng thái đăng ký
                $registration->update([
                    'status' => 'approved',
                    'approved_at' => now(),
                    'approved_by' => auth()->id()
                ]);
                
                // Tạo bản ghi thanh toán đầu tiên
                Payment::create([
                    'user_id' => $user->id,
                    'room_id' => $room->id,
                    'amount' => $room->price,
                    'payment_type' => 'room_fee',
                    'month' => now()->format('Y-m'),
                    'due_date' => now()->addDays(7),
                    'status' => 'pending'
                ]);
            });

            return redirect()->back()->with('success', 'Đã duyệt đăng ký phòng thành công! Sinh viên đã được thêm vào phòng.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function rejectRoomRegistration(Request $request, $registrationId)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $registration = RoomRegistration::findOrFail($registrationId);
        
        $registration->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
            'rejection_reason' => $request->rejection_reason
        ]);

        return redirect()->back()->with('success', 'Đã từ chối đăng ký phòng!');
    }

    // Kiểm tra trạng thái phòng trước khi duyệt (API endpoint)
    public function checkRoomAvailability($roomId)
    {
        $room = Room::find($roomId);
        if (!$room) {
            return response()->json(['available' => false, 'message' => 'Phòng không tồn tại']);
        }
        
        if ($room->available_beds <= 0) {
            return response()->json(['available' => false, 'message' => 'Phòng đã hết chỗ trống']);
        }
        
        if ($room->status !== 'available') {
            return response()->json(['available' => false, 'message' => 'Phòng không khả dụng']);
        }
        
        return response()->json([
            'available' => true, 
            'message' => 'Phòng còn '.$room->available_beds.' giường trống',
            'available_beds' => $room->available_beds
        ]);
    }
}