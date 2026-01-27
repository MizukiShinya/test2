<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Admin;
use App\Models\Attendance;
use App\Models\AttendanceCorrectRequest;
use App\Models\BreakTime;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminStampCorrectionRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 管理者は勤怠詳細画面を確認できる(){
        $user = User::factory()->create();

        // 勤怠作成
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'status' => 'finished',
            'note' => '通常勤務',
        ]);

        // 休憩時間作成
        $break = BreakTime::create([
            'attendance_id' => $attendance->id,
            'start_at' => now()->subHours(5),
            'end_at' => now()->subHours(4),
        ]);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');

        $response = $this->get("/admin/attendance/{$attendance->id}");
        $response->assertStatus(200);
        $response->assertViewIs('admin.attendance.show');
        $response->assertSee($attendance->work_start_at->format('H:i'));
        $response->assertSee($attendance->work_end_at->format('H:i'));
        $response->assertSee($break->start_at->format('H:i'));
        $response->assertSee($break->end_at->format('H:i'));
        $response->assertSee($attendance->note);
    }

    /** @test */
    public function 管理者勤怠修正のバリデーションを確認できる(){
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'status' => 'finished',
            'note' => '通常勤務',
        ]);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');

        // 出勤時間が退勤より後
        $response = $this->put("/admin/attendance/{$attendance->id}", [
            'work_start_at' => now()->addHours(1),
            'work_end_at' => now(),
            'note' => '備考あり',
            'status' => 'finished',
        ]);
        $response->assertSessionHasErrors('work_end_at');

        // 休憩開始が退勤より後
        $response = $this->put("/admin/attendance/{$attendance->id}", [
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'break_start_at' => now()->addHours(1),
            'note' => '備考あり',
            'status' => 'finished',
        ]);
        $response->assertSessionHasErrors('break_start_at');

        // 休憩終了が退勤より後
        $response = $this->put("/admin/attendance/{$attendance->id}", [
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'break_start_at' => now()->subHours(5),
            'break_end_at' => now()->addHours(1),
            'note' => '備考あり',
            'status' => 'finished',
        ]);
        $response->assertSessionHasErrors('break_end_at');

        // 備考未入力
        $response = $this->put("/admin/attendance/{$attendance->id}", [
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'note' => '',
            'status' => 'finished',
        ]);
        $response->assertSessionHasErrors('note');
    }

    /** @test */
    public function 管理者は承認待ち・承認済み申請一覧を確認できる(){
        $user = User::factory()->create();
        $attendance1 = Attendance::factory()->create(['user_id' => $user->id]);
        $attendance2 = Attendance::factory()->create(['user_id' => $user->id]);

        // 修正申請作成
        $pendingRequest = AttendanceCorrectRequest::create([
            'attendance_id' => $attendance1->id,
            'user_id' => $user->id,
            'before_work_start_at' => $attendance1->work_start_at,
            'before_work_end_at' => $attendance1->work_end_at,
            'after_work_start_at' => now()->subHours(1),
            'after_work_end_at' => now(),
            'reason' => 'テスト申請',
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        $approvedRequest = AttendanceCorrectRequest::create([
            'attendance_id' => $attendance2->id,
            'user_id' => $user->id,
            'before_work_start_at' => $attendance2->work_start_at,
            'before_work_end_at' => $attendance2->work_end_at,
            'after_work_start_at' => now()->subHours(2),
            'after_work_end_at' => now()->subHours(1),
            'reason' => '承認済み申請',
            'status' => 'approved',
            'applied_at' => now(),
        ]);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');

        // 承認待ち一覧
        $response = $this->get('/admin/stamp_correction_request/list?tab=pending');
        $response->assertStatus(200);
        $response->assertSee((string)$pendingRequest->id);
        $response->assertSee('承認待ち');

        // 承認済み一覧
        $response = $this->get('/admin/stamp_correction_request/list?tab=approved');
        $response->assertStatus(200);
        $response->assertSee((string)$approvedRequest->id);
        $response->assertSee('承認済み');
    }

    /** @test */
    public function 管理者は勤怠修正申請を承認できる(){
        // 1. ユーザーと勤怠を作成
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        // 2. 修正申請を作成
        $request = AttendanceCorrectRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'before_work_start_at' => $attendance->work_start_at,
            'before_work_end_at' => $attendance->work_end_at,
            'after_work_start_at' => now()->subHours(1),
            'after_work_end_at' => now(),
            'reason' => 'テスト申請',
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        // 3. 管理者を作成
        $admin = Admin::factory()->create();

        // 4. 管理者としてログイン
        $this->actingAs($admin, 'admin');

        // 5. 承認リクエストをPOST
        $response = $this->post("/admin/stamp_correction_request/approve/{$request->id}", [
            'approve' => true,
        ]);

        // 6. リダイレクト確認
        $response->assertRedirect('/admin/stamp_correction_request/list?tab=approved');


        // 7. DB確認
        $this->assertDatabaseHas('attendance_correct_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'approved_by' => $admin->id,
        ]);
    }
}
