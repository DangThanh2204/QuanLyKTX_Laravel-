<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'room_type', 
        'bed_count',
        'available_beds',
        'price',
        'description',
        'status'
    ];

    // Relationship với users
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Accessor cho room type name
    public function getRoomTypeNameAttribute()
    {
        return $this->room_type == 'vip' ? 'Phòng VIP' : 'Phòng Tiêu Chuẩn';
    }

    // Accessor cho status name
    public function getStatusNameAttribute()
    {
        return match($this->status) {
            'available' => 'Còn trống',
            'full' => 'Đã đầy',
            'maintenance' => 'Bảo trì',
            default => 'Không xác định'
        };
    }
    // Quan hệ với room registrations
    public function roomRegistrations()
    {
        return $this->hasMany(RoomRegistration::class);
    }

    // Quan hệ với payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Quan hệ với feedbacks
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }


    // Kiểm tra phòng còn trống không
    public function getIsAvailableAttribute()
    {
        return $this->status === 'available' && $this->available_beds > 0;
    }
    
}