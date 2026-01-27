<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Http\Requests\AuthRequest;


class AuthController extends Controller
{
    /*
    -----------------------------------------------------
    | 一般ユーザー-----------------------------------------------------
    */
    public function register(AuthRequest $request){
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        event(new Registered($user));  
        return redirect()->route('verification.notice');
    }

    public function login(AuthRequest $request){
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'メールアドレスかパスワードが正しくありません',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if (!$user->hasVerifiedEmail()) {
            Auth::logout();
            return redirect()->route('verification.notice');
        }
        return redirect()->route('attendance.index');
    }

    /*
    -----------------------------------------------------
    | 管理者-----------------------------------------------------
    */
    public function adminLogin(Request $request){
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.attendance.list');
        }

        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが正しくありません。',
        ]);
    }

    public function adminLogout(Request $request){
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
