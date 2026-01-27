<?php

namespace App\Models;

use App\Models\AttendanceCorrectRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'work_date',
        'work_start_at',
        'work_end_at',
        'note',
        'status',
    ];

    protected $casts = [
        'work_date'     => 'date',
        'work_start_at' => 'datetime',
        'work_end_at'   => 'datetime',
    ];

    /*
    ------------------------------------------------------
    | Relationships
    ------------------------------------------------------
    */

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function breakTimes(){
        return $this->hasMany(BreakTime::class);
    }

    public function correctRequest(){
        return $this->hasOne(AttendanceCorrectRequest::class,
            'attendance_id',
            'id'
        );
    }

    public function scopeToday($query){
        return $query->where('work_date', Carbon::today());
    }

    /*
    -------------------------------------------------------
    | Status helpers
    -------------------------------------------------------
    */

    public function isWorking(): bool{
        return !is_null($this->work_start_at) && is_null($this->work_end_at);
    }

    public function isOnBreak(): bool{
        return $this->breakTimes()
            ->whereNull('end_at')
            ->exists();
    }

    public function isFinished(): bool{
        return !is_null($this->work_end_at);
    }

    public function getStatusLabelAttribute(): string{
        return match($this->status) {
            'working' => '勤務中',
            'on_break' => '休憩中',
            'finished' => '退勤済',
            default => '勤務外',
        };
    }

    /*
    -------------------------------------------------------
    | Time helpers
    -------------------------------------------------------
    */

    public function totalBreakMinutes(): int{
        return $this->breakTimes
            ->filter(fn ($b) => $b->start_at && $b->end_at)
            ->sum(fn ($b) => $b->end_at->diffInMinutes($b->start_at));
    }

    public function totalWorkMinutes(): ?int{
        if (!$this->work_start_at || !$this->work_end_at) {
            return null;
        }

        return $this->work_end_at->diffInMinutes($this->work_start_at)
            - $this->totalBreakMinutes();
    }

    public function totalBreakTime(): string{
        return gmdate('H:i', $this->totalBreakMinutes() * 60);
    }

    public function totalWorkTime(): string{
        $minutes = $this->totalWorkMinutes();

        return $minutes !== null
            ? gmdate('H:i', $minutes * 60)
            : '';
    }
}
