<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',
        'start_date',
        'end_date',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeNameAttribute()
    {
        return match($this->type) {
            'electricity' => 'Lịch cúp điện',
            'payment' => 'Thông báo thanh toán',
            'maintenance' => 'Bảo trì',
            'general' => 'Thông báo chung',
            default => 'Không xác định'
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('start_date')
                          ->orWhere('start_date', '<=', now());
                    })
                    ->where(function($q) {
                        $q->whereNull('end_date')
                          ->orWhere('end_date', '>=', now());
                    });
    }
    // Thêm scope vào Notification.php
public function scopeFilter($query, $filters)
{
    if (isset($filters['type']) && $filters['type'] !== 'all') {
        $query->where('type', $filters['type']);
    }
    
    if (isset($filters['status']) && $filters['status'] !== 'all') {
        if ($filters['status'] === 'active') {
            $query->where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('start_date')
                        ->orWhere('start_date', '<=', now());
                })
                ->where(function($q) {
                    $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                });
        } elseif ($filters['status'] === 'inactive') {
            $query->where(function($q) {
                $q->where('is_active', false)
                    ->orWhere(function($q2) {
                        $q2->whereNotNull('end_date')
                            ->where('end_date', '<', now());
                    });
            });
        }
    } else {
        // Mặc định hiển thị active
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
    
    return $query;
}
}