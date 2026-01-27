<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\AttendanceCorrectRequest;
use Illuminate\Database\Seeder;

class AttendanceCorrectRequestSeeder extends Seeder
{
    public function run(): void
    {
        $attendance = Attendance::whereNotNull('work_end_at')->first();

        if (!$attendance) {
            return;
        }

        $user = $attendance->user;

        AttendanceCorrectRequest::create([
            'attendance_id' => $attendance->id,
            'user_id'       => $user->id,

            'before_work_start_at' => $attendance->work_start_at,
            'before_work_end_at'   => $attendance->work_end_at,

            'after_work_start_at' => $attendance->work_start_at->copy()->subMinutes(10),
            'after_work_end_at'   => $attendance->work_end_at->copy()->subMinutes(10),

            'reason'     => '打刻漏れのため修正',
            'status'     => 'pending',
            'applied_at' => now(),
        ]);
    }
}
