<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;

    public function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::factory()->create();
        $this->user  = User::factory()->create();
    }

    /** @test */
    public function 管理者は日次勤怠一覧を取得できる(){
        $response = $this->actingAs($this->admin, 'admin')
                         ->get('/admin/attendance/list');

        $response->assertStatus(200);
    }

    /** @test */
    public function 管理者は指定日の勤怠一覧を取得できる(){
        $attendance = Attendance::factory()->create([
            'user_id' => $this->user->id,
            'work_date' => today()->toDateString(),
            'work_start_at' => today()->setHour(9),
            'work_end_at' => today()->setHour(18),
        ]);

        $date = today()->toDateString();

        $response = $this->actingAs($this->admin, 'admin')
                     ->get(route('admin.attendance.list', ['date' => $date]));

        $response->assertStatus(200);
        $response->assertSee(today()->format('Y年m月d日'));
        $response->assertSee($this->user->name);
    }

    /** @test */
    public function 管理者は前日と翌日の勤怠一覧を確認できる(){
        $today = now();
        $yesterday = $today->copy()->subDay();
        $tomorrow  = $today->copy()->addDay();

        // ダミーの勤怠データを作成
        $attendanceToday = Attendance::factory()->create([
            'user_id' => $this->user->id,
            'work_date' => $today->toDateString(),
        ]);

        $attendanceYesterday = Attendance::factory()->create([
            'user_id' => $this->user->id,
            'work_date' => $yesterday->toDateString(),
        ]);

        $attendanceTomorrow = Attendance::factory()->create([
            'user_id' => $this->user->id,
            'work_date' => $tomorrow->toDateString(),
        ]);

        // 当日
        $responseToday = $this->actingAs($this->admin, 'admin')
                          ->get(route('admin.attendance.list', ['date' => $today->toDateString()]));
        $responseToday->assertStatus(200);
        $responseToday->assertSee($today->format('Y年m月d日'));

        // 前日
        $responsePrev = $this->actingAs($this->admin, 'admin')
                         ->get(route('admin.attendance.list', ['date' => $yesterday->toDateString()]));
        $responsePrev->assertStatus(200);
        $responsePrev->assertSee($yesterday->format('Y年m月d日')); 

        // 翌日
        $responseNext = $this->actingAs($this->admin, 'admin')
                         ->get(route('admin.attendance.list', ['date' => $tomorrow->toDateString()]));
        $responseNext->assertStatus(200);
        $responseNext->assertSee($tomorrow->format('Y年m月d日'));
    }

    /** @test */
    public function 管理者は勤怠詳細を取得できる(){
        $attendance = Attendance::factory()->create();
        $response = $this->actingAs($this->admin, 'admin')
                         ->get(route('admin.attendance.show', $attendance));

        $response->assertStatus(200);
        $response->assertSee($attendance->id);
    }

    /** @test */
    public function 勤怠更新で出退勤・休憩・備考のバリデーションエラーを確認できる(){
        $attendance = Attendance::factory()->create();

        // 1. 出勤が退勤より後
        $response1 = $this->actingAs($this->admin, 'admin')
                          ->from(route('admin.attendance.show', $attendance))
                          ->put(route('admin.attendance.update', $attendance), [
                              'work_start_at' => now()->addHour(),
                              'work_end_at'   => now(),
                              'status'        => 'finished',
                              'note'          => '更新備考',
                          ]);
        $response1->assertRedirect(route('admin.attendance.show', $attendance));
        $response1->assertSessionHasErrors(['work_end_at']);

        // 2. 休憩開始が退勤後
        $response2 = $this->actingAs($this->admin, 'admin')
                          ->from(route('admin.attendance.show', $attendance))
                          ->put(route('admin.attendance.update', $attendance), [
                              'work_start_at'  => now()->subHour(),
                              'work_end_at'    => now(),
                              'break_start_at' => now()->addHour(),
                              'note'           => '更新備考',
                              'status'         => 'finished',
                          ]);
        $response2->assertRedirect(route('admin.attendance.show', $attendance));
        $response2->assertSessionHasErrors(['break_start_at']);

        // 3. 休憩終了が退勤後
        $response3 = $this->actingAs($this->admin, 'admin')
                          ->from(route('admin.attendance.show', $attendance))
                          ->put(route('admin.attendance.update', $attendance), [
                              'work_start_at' => now()->subHour(),
                              'work_end_at'   => now(),
                              'break_start_at'=> now()->subMinutes(30),
                              'break_end_at'  => now()->addHour(),
                              'note'          => '更新備考',
                              'status'        => 'finished',
                          ]);
        $response3->assertRedirect(route('admin.attendance.show', $attendance));
        $response3->assertSessionHasErrors(['break_end_at']);

        // 4. 備考未入力
        $response4 = $this->actingAs($this->admin, 'admin')
                          ->from(route('admin.attendance.show', $attendance))
                          ->put(route('admin.attendance.update', $attendance), [
                              'work_start_at' => now()->subHour(),
                              'work_end_at'   => now(),
                              'status'        => 'finished',
                              'note'          => '',
                          ]);
        $response4->assertRedirect(route('admin.attendance.show', $attendance));
        $response4->assertSessionHasErrors(['note']);
    }

    /** @test */
    public function 管理者は勤怠を更新できる(){
        $attendance = Attendance::factory()->create([
            'status' => 'working',
            'work_start_at' => now()->subHours(3),
            'work_end_at'   => null,
            'note'          => '初期備考',
        ]);

        $response = $this->actingAs($this->admin, 'admin')
                         ->put(route('admin.attendance.update', $attendance), [
                             'work_start_at' => now()->subHours(4),
                             'work_end_at'   => now(),
                             'status'        => 'finished',
                             'note'          => '更新備考',
                         ]);

        $response->assertRedirect(route('admin.attendance.show', $attendance));

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'finished',
            'note'   => '更新備考',
        ]);
    }

    /** @test */
    public function 管理者はスタッフ勤怠を_csv_出力できる(){
        $user = User::factory()->create();
        $response = $this->actingAs($this->admin, 'admin')
                         ->get("/admin/attendance/staff/{$user->id}/csv");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }
}
