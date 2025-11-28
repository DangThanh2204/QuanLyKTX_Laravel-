<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;

// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (cần đăng nhập)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/manager/dashboard', [DashboardController::class, 'manager'])->name('manager.dashboard');
    Route::get('/student/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');
});

// Admin Routes (cần quyền admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    
    // Quản lý người dùng
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/{user}', [AdminController::class, 'userShow'])->name('users.show');
    Route::post('/users/{user}/status', [AdminController::class, 'userUpdateStatus'])->name('users.updateStatus');
    Route::post('/users/{user}/approve', [AdminController::class, 'userApprove'])->name('users.approve');
    
    // Quản lý phòng
    Route::get('/rooms', [AdminController::class, 'roomsIndex'])->name('rooms.index');
    Route::get('/rooms/create', [AdminController::class, 'roomCreate'])->name('rooms.create');
    Route::post('/rooms', [AdminController::class, 'roomStore'])->name('rooms.store');
    Route::get('/rooms/{room}/edit', [AdminController::class, 'roomEdit'])->name('rooms.edit');
    Route::put('/rooms/{room}', [AdminController::class, 'roomUpdate'])->name('rooms.update');
    Route::delete('/rooms/{room}', [AdminController::class, 'roomDestroy'])->name('rooms.destroy');
    
    // Quản lý đăng ký phòng - THÊM PHẦN NÀY
    Route::get('/room-registrations', [AdminController::class, 'roomRegistrationsIndex'])->name('room-registrations.index');
    Route::post('/room-registrations/{registration}/approve', [AdminController::class, 'approveRoomRegistration'])->name('room-registrations.approve');
    Route::post('/room-registrations/{registration}/reject', [AdminController::class, 'rejectRoomRegistration'])->name('room-registrations.reject');
    
    // Báo cáo
    Route::get('/reports', [AdminController::class, 'reportsIndex'])->name('reports.index');
    
    // Cài đặt
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings.index');
    Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    
    // Quản lý thông báo
    Route::get('/notifications', [AdminController::class, 'notificationsIndex'])->name('notifications.index');
    Route::get('/notifications/create', [AdminController::class, 'notificationCreate'])->name('notifications.create');
    Route::post('/notifications', [AdminController::class, 'notificationStore'])->name('notifications.store');
    Route::get('/notifications/{notification}/edit', [AdminController::class, 'notificationEdit'])->name('notifications.edit');
    Route::put('/notifications/{notification}', [AdminController::class, 'notificationUpdate'])->name('notifications.update');
    Route::delete('/notifications/{notification}', [AdminController::class, 'notificationDestroy'])->name('notifications.destroy');

    // Quản lý thanh toán
    Route::get('/payments', [AdminController::class, 'paymentsIndex'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminController::class, 'paymentShow'])->name('payments.show');
    Route::post('/payments/{payment}/status', [AdminController::class, 'paymentUpdateStatus'])->name('payments.updateStatus');

    // Quản lý phản ánh
    Route::get('/feedbacks', [AdminController::class, 'feedbacksIndex'])->name('feedbacks.index');
    Route::get('/feedbacks/{feedback}', [AdminController::class, 'feedbackShow'])->name('feedbacks.show');
    Route::put('/feedbacks/{feedback}', [AdminController::class, 'feedbackUpdate'])->name('feedbacks.update');
});

// Student Routes (cần quyền student)
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::post('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
    Route::get('/room', [StudentController::class, 'room'])->name('room');
    Route::get('/payments', [StudentController::class, 'payments'])->name('payments');
    Route::get('/issues', [StudentController::class, 'issues'])->name('issues');
    Route::post('/issues', [StudentController::class, 'createIssue'])->name('issues.create');
    Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications');
    Route::get('/room-registration', [StudentController::class, 'roomRegistration'])->name('room-registration');
    Route::post('/room-registration', [StudentController::class, 'registerRoom'])->name('room-registration.submit');
});

// Route redirect sau login
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isManager()) {
        return redirect()->route('manager.dashboard');
    } else {
        return redirect()->route('student.dashboard');
    }
})->name('dashboard');