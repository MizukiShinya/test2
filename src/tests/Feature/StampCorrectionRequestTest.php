<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\AttendanceCorrectRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class StampCorrectionRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 勤怠修正申請を作成できる(){
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'status' => 'finished'
        ]);

        $response = $this->post('/stamp_correction_request/store', [
            'attendance_id' => $attendance->id,
            'after_work_start_at' => now()->subHours(7),
            'after_work_end_at' => now(),
            'reason' => '作業開始時間の修正',
            'applied_at' => now(),
        ]);

        $response->assertStatus(302); // リダイレクト
        $this->assertDatabaseHas('attendance_correct_requests', [
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'reason' => '作業開始時間の修正',
        ]);
    }

    public function 修正申請の承認待ち一覧・承認済み一覧・詳細画面遷移を確認できる(){
        $user = User::factory()->create();
        $admin = User::factory()->create();

        // 一般ユーザーでログイン
        $this->actingAs($user);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_start_at' => now()->subHours(8),
            'work_end_at' => now(),
            'status' => 'finished',
            'note' => '通常勤務'
        ]);

        // 修正申請作成
        $requests = AttendanceCorrectRequest::factory()->count(2)->create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending'
        ]);

        // 一般ユーザーの申請一覧確認（承認待ち）
        $response = $this->get(route('stamp_correction_request.list'));
        $response->assertStatus(200);
        foreach ($requests as $req) {
            $response->assertSee((string)$req->id);
            $response->assertSee('承認待ち');
        }

        // 管理者でログイン（admin guard）
        $this->actingAs($admin, 'admin');

        // 管理者承認処理（DB直接）
        foreach ($requests as $req) {
            $req->update(['status' => 'approved']);
        }

        // 管理者の承認済み一覧確認
        $response = $this->get(route('admin.stamp_correction_request.list'));
        $response->assertStatus(200);
        foreach ($requests as $req) {
            $response->assertSee((string)$req->id);
            $response->assertSee('承認済み');
        }

        // 一般ユーザーで詳細画面確認
        $this->actingAs($user);
        $req = $requests->first();
        $response = $this->get(route('stamp_correction_request.show', $req));
        $response->assertStatus(200);
        $response->assertViewIs('attendances.show');
        $response->assertSee($attendance->note);
    }
}
