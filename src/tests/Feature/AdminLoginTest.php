<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function メールアドレスが未入力の場合はエラー(){
        $admin = Admin::factory()->create([
            'password' => bcrypt('adminpass123')
        ]);

        $response = $this->post('/admin/login', [
            'email' => '',
            'password' => 'adminpass123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function パスワードが未入力の場合はエラー(){
        $admin = Admin::factory()->create([
            'password' => bcrypt('adminpass123')
        ]);

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => '',
        ]);

        $response->assertSessionHasErrors('password');
    }

    /** @test */
    public function 登録内容と一致しない場合はエラー(){
        $admin = Admin::factory()->create([
            'password' => bcrypt('adminpass123')
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertSessionHasErrors();
    }

    /** @test */
    public function 正しい情報でログインできる(){
        $admin = Admin::factory()->create([
            'password' => bcrypt('adminpass123')
        ]);

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'adminpass123',
        ]);

        $response->assertRedirect('/admin/attendance/list');
        $this->assertAuthenticatedAs($admin, 'admin');
    }
}
