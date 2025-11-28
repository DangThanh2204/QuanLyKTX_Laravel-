<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('manager'); // Bạn có thể tạo middleware này sau
    }

    public function rooms()
    {
        $rooms = \App\Models\Room::all();
        return view('manager.rooms', compact('rooms'));
    }

    public function students()
    {
        $students = \App\Models\User::where('role', 'student')->get();
        return view('manager.students', compact('students'));
    }

    public function payments()
    {
        // Giả lập dữ liệu thanh toán
        $payments = [
            [
                'student_name' => 'Nguyễn Văn A',
                'room' => 'A101',
                'amount' => 800000,
                'month' => '12/2024',
                'status' => 'paid'
            ]
        ];
        
        return view('manager.payments', compact('payments'));
    }

    public function issues()
    {
        // Giả lập dữ liệu sự cố
        $issues = [
            [
                'id' => 1,
                'student_name' => 'Nguyễn Văn A',
                'room' => 'A101',
                'title' => 'Hỏng đèn',
                'status' => 'pending'
            ]
        ];
        
        return view('manager.issues', compact('issues'));
    }

    public function notifications()
    {
        return view('manager.notifications');
    }
}