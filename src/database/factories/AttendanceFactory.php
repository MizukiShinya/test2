<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'work_date' => $this->faker->date(),
            'work_start_at' => Carbon::now()->subHours(8),
            'work_end_at' => Carbon::now(),
            'status' => 'finished',
            'note' => $this->faker->sentence(),
        ];
    }
}
