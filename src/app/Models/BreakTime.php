<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BreakTime extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_id',
        'start_at',
        'end_at',
    ];
    protected $casts = [
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
    ];

    /*
    -------------------------------------------------------
    | Relationships
    -------------------------------------------------------
    */

    public function attendance(){
        return $this->belongsTo(Attendance::class);
    }

    /*
    -------------------------------------------------------
    | Helpers
    -------------------------------------------------------
    */

    public function isOngoing(): bool{
        return is_null($this->end_at);
    }

    public function minutes(): int{
        if ($this->isOngoing()) {
            return 0;
        }
        return $this->start_time->diffInMinutes($this->end_at);
    }
}
