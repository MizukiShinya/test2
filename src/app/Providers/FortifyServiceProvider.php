<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LoginResponse;
use App\Models\Admin;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::loginView(function () {
            return view('auth.login');
        });
        Fortify::registerView(function () {
            return view('auth.register');
        });
        Fortify::verifyEmailView(function () {
            return view('auth.verify-email');
        });

        // ログイン後のリダイレクト設定
        $this->app->singleton(LoginResponse::class, function () {
        return new class implements LoginResponse {
            public function toResponse($request){
                // 管理者ログイン画面から来た場合
                if ($request->is('admin/login')) {
                    return redirect()->route('admin.list');
                }
                    return redirect('/');
                }
            };
        });

        Fortify::authenticateUsing(function (Request $request) {

            // 共通バリデーション
            Validator::make($request->all(), [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ])->validate();

            // 管理者ログイン
            if ($request->is('admin/login')) {
                $admin = Admin::where('email', $request->email)->first();

            if ($admin && Hash::check($request->password, $admin->password)) {
                Auth::guard('admin')->login($admin);
                return $admin;}
            return null;
            }   

            // 一般ユーザーログイン
            if (Auth::attempt(
                $request->only('email', 'password'),
                $request->boolean('remember')
            )) {
                return Auth::user();}
            return null;
        });

        // 会員登録
        Fortify::createUsersUsing(CreateNewUser::class);
    }
}
