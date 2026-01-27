<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Attendance;
use App\Models\BreakTime;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 出勤ボタンで出勤できる()
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $response = $this->post('/attendance/start');
        $response->assertStatus(302);
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'status' => 'working',
        ]);
    }

    /** @test */
    public function 出勤は1日1回のみできる()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance/start');
        $response = $this->post('/attendance/start');
        $response->assertSessionHas('error');
    }

    /** @test */
    public function 休憩入と休憩戻が正しく動作する()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance/start');
        $this->post('/attendance/break/start');
        $this->assertDatabaseHas('break_times', [
            'attendance_id' => $user->attendances()->first()->id,
            'end_at' => null,
        ]);

        $this->post('/attendance/break/end');
        $this->assertDatabaseMissing('break_times', [
            'attendance_id' => $user->attendances()->first()  ->id,
            'end_at' => null,
        ]);
    }   

    /** @test */
    public function 退勤ボタンで退勤できる()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance/start');
        $this->post('/attendance/break/start');
        $this->post('/attendance/break/end');

        $response = $this->post('/attendance/finish');
        $response->assertStatus(302);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'status' => 'finished',
        ]);
    }

    /** @test */
    public function 勤怠画面に正しい現在日時が表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $today = Carbon::today();
        $formattedDate = $today->format('Y年m月d日');

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee($formattedDate);
    }

    /** @test */
    public function 勤務外の場合ステータスが正しく表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('勤務外');
    }

    /** @test */
    public function 出勤中の場合ステータスが正しく表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now(),
            'status' => 'working',
            'work_start_at' => now()->subHours(3),
            'work_end_at' => null,
]);

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('勤務中');
    }

    /** @test */
    public function 休憩中の場合ステータスが正しく表示される()
    {
        $user = User::factory()->create();

        // 今日の出勤データを作成（勤務中）
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now(),       // 今日の日付
            'status' => 'on_break',
            'work_start_at' => now()->subHours(2),
            'work_end_at' => null,
        ]);

        // 休憩中データを作成
        BreakTime::factory()->create([
            'attendance_id' => $attendance->id,
            'start_at' => now()->subMinutes(30),
            'end_at' => null,
        ]);

        // ログインして勤怠画面を表示
        $this->actingAs($user)
            ->get('/attendance')
            ->assertStatus(200)
            ->assertSee('休憩中'); 
    }

    /** @test */
    public function 退勤済の場合ステータスが正しく表示される()
    {
        $user = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now(),
            'status' => 'finished',
            'work_start_at' => now()->subHours(9),
            'work_end_at' => now(),
        ]);

        $this->actingAs($user);
        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('退勤済');
    }
    /** @test */
    public function 勤怠一覧ページに自分の勤怠情報が全て表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // 勤怠データを3日分作成（重複回避）
        $attendances = Attendance::factory()->count(3)->sequence(
            ['work_date' => now()->subDays(2)],
            ['work_date' => now()->subDays(1)],
            ['work_date' => now()]
        )->create([
            'user_id' => $user->id,
        ]);

        $response = $this->get(route('attendance.list'));
        $response->assertStatus(200);

        foreach ($attendances as $attendance) {
            $response->assertSee($attendance->work_date->format('Y年 n月j日'));
        }
    }

    /** @test */
    public function 勤怠一覧画面に現在の月が表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/attendance/list');
        $response->assertStatus(200);

        $currentMonth = now()->format('Y/m');
        $response->assertSee($currentMonth);
    }

    /** @test */
    public function 前月と翌月ボタンで表示月が変わる()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $previousMonth = now()->subMonth()->format('Y/m');
        $nextMonth     = now()->addMonth()->format('Y/m');

        $response = $this->get('/attendance/list?month=' . now()->subMonth()->format('Y-m'));
        $response->assertSee($previousMonth);

        $response = $this->get('/attendance/list?month=' . now()->addMonth()->format('Y-m'));
        $response->assertSee($nextMonth);
    }

    /** @test */
    public function 勤怠一覧から詳細ページに遷移できる(){
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'status' => 'finished',
        ]);

        $response = $this->get(route('attendance.detail', $attendance));
        $response->assertStatus(200);
        $response->assertSee($user->name);
        $response->assertSee($attendance->work_date->format('Y年'));
        $response->assertSee($attendance->work_date->format('n月j日'));
        $response->assertSee(optional($attendance->work_start_at)->format('H:i'));
        $response->assertSee(optional($attendance->work_end_at)->format('H:i'));
    }

    /** @test */
    public function 勤怠詳細ページに休憩時間も正しく表示される(){
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::factory()->create(['user_id' => $user->id]);

        $break = BreakTime::factory()->create([
            'attendance_id' => $attendance->id,
            'start_at' => now()->subHours(5),
            'end_at' => now()->subHours(4),
        ]);

        $response = $this->get(route('attendance.detail', $attendance));
        $response->assertStatus(200);
        $response->assertSee($break->start_at->format('H:i'));
        $response->assertSee($break->end_at->format('H:i'));
    }
}
