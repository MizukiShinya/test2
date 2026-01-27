<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\BreakTime;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {

            /*
            ------------------------------------------------
            | 今日：勤務外（未出勤）
            ------------------------------------------------
            */
            Attendance::create([
                'user_id'   => $user->id,
                'work_date' => today(),
                'status'    => '勤務外',
            ]);

            /*
            ------------------------------------------------
            | 昨日：出勤中（出勤のみ）------------------------------------------------
            */
            Attendance::create([
                'user_id'       => $user->id,
                'work_date'     => today()->subDay(),
                'work_start_at' => today()->subDay()->setTime(9, 0),
                'status'        => '出勤中',
            ]);

            /*
            ------------------------------------------------
            | 2日前：休憩中（出勤 + 休憩開始）
            ------------------------------------------------
            */
            $attendanceOnBreak = Attendance::create([
                'user_id'       => $user->id,
                'work_date'     => today()->subDays(2),
                'work_start_at' => today()->subDays(2)->setTime(9, 0),
                'status'        => '休憩中',
            ]);

            BreakTime::create([
                'attendance_id' => $attendanceOnBreak->id,
                'start_at'      => today()->subDays(2)->setTime(12, 0),
                'end_at'        => null,
            ]);

            /*
            ------------------------------------------------
            | 3〜7日前：退勤済（通常勤務＋休憩）------------------------------------------------
            */
            for ($i = 3; $i <= 7; $i++) {
                $date = today()->subDays($i);

                $attendance = Attendance::create([
                    'user_id'       => $user->id,
                    'work_date'     => $date,
                    'work_start_at' => $date->copy()->setTime(9, 0),
                    'work_end_at'   => $date->copy()->setTime(18, 0),
                    'status'        => '退勤済',
                ]);

                BreakTime::create([
                    'attendance_id' => $attendance->id,
                    'start_at'      => $date->copy()->setTime(12, 0),
                    'end_at'        => $date->copy()->setTime(13, 0),
                ]);
            }
        }
    }
}
