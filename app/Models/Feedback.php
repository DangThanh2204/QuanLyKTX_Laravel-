<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
    protected $table = 'feedbacks';

    protected $fillable = [
        'user_id',
        'room_id',
        'title',
        'description',
        'category',
        'priority',
        'status',
        'admin_notes',
        'assigned_to',
        'resolved_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getCategoryNameAttribute()
    {
        return match($this->category) {
            'equipment' => 'Thiết bị hỏng',
            'cleaning' => 'Vệ sinh',
            'security' => 'An ninh',
            'other' => 'Khác',
            default => 'Không xác định'
        };
    }

    public function getPriorityNameAttribute()
    {
        return match($this->priority) {
            'low' => 'Thấp',
            'medium' => 'Trung bình',
            'high' => 'Cao',
            'urgent' => 'Khẩn cấp',
            default => 'Không xác định'
        };
    }

    public function getStatusNameAttribute()
    {
        return match($this->status) {
            'pending' => 'Chờ xử lý',
            'in_progress' => 'Đang xử lý',
            'resolved' => 'Đã giải quyết',
            'closed' => 'Đã đóng',
            default => 'Không xác định'
        };
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending', 'in_progress']);
    }
    // Thêm vào Feedback.php
public function scopeFilter($query, $filters)
{
    if (isset($filters['status']) && $filters['status'] !== 'all') {
        $query->where('status', $filters['status']);
    }
    
    if (isset($filters['category']) && $filters['category'] !== 'all') {
        $query->where('category', $filters['category']);
    }
    
    if (isset($filters['priority']) && $filters['priority'] !== 'all') {
        $query->where('priority', $filters['priority']);
    }
    
    return $query;
}
}