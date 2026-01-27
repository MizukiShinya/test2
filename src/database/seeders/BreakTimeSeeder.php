<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\BreakTime;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BreakTimeSeeder extends Seeder
{
    public function run(): void
    {
        $attendances = Attendance::whereNotNull('work_start_at')->get();

        foreach ($attendances as $attendance) {

            BreakTime::create([
                'attendance_id' => $attendance->id,
                'start_at' => Carbon::parse($attendance->work_date)->setTime(12, 0),
                'end_at'   => Carbon::parse($attendance->work_date)->setTime(13, 0),
            ]);

            if (rand(0, 1)) {
                BreakTime::create([
                    'attendance_id' => $attendance->id,
                    'start_at' => Carbon::parse($attendance->work_date)->setTime(15, 0),
                    'end_at'   => Carbon::parse($attendance->work_date)->setTime(15, 15),
                ]);
            }
        }
    }
}
