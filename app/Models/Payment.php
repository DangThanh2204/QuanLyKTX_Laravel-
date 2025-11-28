<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'amount',
        'payment_type',
        'month',
        'status',
        'due_date',
        'paid_date',
        'notes'
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function getPaymentTypeNameAttribute()
    {
        return match($this->payment_type) {
            'room_rent' => 'Tiền phòng',
            'electricity' => 'Tiền điện',
            'water' => 'Tiền nước',
            'internet' => 'Tiền internet',
            'other' => 'Khác',
            default => 'Không xác định'
        };
    }

    public function getStatusNameAttribute()
    {
        return match($this->status) {
            'pending' => 'Chờ thanh toán',
            'paid' => 'Đã thanh toán',
            'overdue' => 'Quá hạn',
            default => 'Không xác định'
        };
    }

    public function isOverdue()
    {
        return $this->status === 'overdue' || ($this->status === 'pending' && $this->due_date < now());
    }
    // Thêm vào Payment.php
public function scopeFilter($query, $filters)
{
    if (isset($filters['status']) && $filters['status'] !== 'all') {
        $query->where('status', $filters['status']);
    }
    
    if (isset($filters['type']) && $filters['type'] !== 'all') {
        $query->where('payment_type', $filters['type']);
    }
    
    if (isset($filters['month']) && $filters['month'] !== 'all') {
        $query->where('month', $filters['month']);
    }
    
    return $query;
}
}