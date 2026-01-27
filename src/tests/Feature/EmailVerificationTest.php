<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 会員登録後に認証メールが送信される(){
        Notification::fake();

        $user = User::factory()->create(['email_verified_at' => null,
        ]);

        event(new Registered($user));

        Notification::assertSentTo([$user], \Illuminate\Auth\Notifications\VerifyEmail::class);
    }

    /** @test */
    public function 認証メール誘導画面からメール認証サイトに遷移できる(){
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
             ->get('/email/verify')
             ->assertStatus(200)
             ->assertSee('認証はこちらから');

        // ボタン押下はリンクのURLを確認するだけでOK
        $response = $this->get(route('verification.notice'));
        $response->assertStatus(200);
    }

    /** @test */
    public function メール認証完了後に勤怠登録画面に遷移する(){
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // メール認証URLを生成
        $verificationUrl = \URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // 認証URLアクセス
        $this->actingAs($user)
             ->get($verificationUrl)
             ->assertRedirect('/attendance?verified=1'); 
    }
}
