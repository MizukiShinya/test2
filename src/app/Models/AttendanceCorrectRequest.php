<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendanceCorrectRequest extends Model
{
    protected $fillable = [
    'attendance_id',
    'user_id',
    'before_work_start_at',
    'before_work_end_at',
    'after_work_start_at',
    'after_work_end_at',
    'reason',
    'status',
    'applied_at',
    'approved_by',
    'approved_at',
];

    protected $casts = [
        'before_work_start_at' => 'datetime',
        'before_work_end_at'   => 'datetime',
        'after_work_start_at'  => 'datetime',
        'after_work_end_at'    => 'datetime',
        'applied_at'           => 'datetime',
        'approved_at'          => 'datetime',
    ];

    public function attendance(){
        return $this->belongsTo(Attendance::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}

