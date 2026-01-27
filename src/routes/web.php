<?php

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    AuthController, AttendanceController, AdminController, StampCorrectionRequestController};


    Route::get('/login', function () {return view('auth.login');})->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', function () {return view('auth.register');})->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

/*
-----------------------------------------------------------
| メール認証
-----------------------------------------------------------
*/
Route::get('/email/verify', function () {
    return view('auth.verify-email'); // 自作 Blade
})->middleware('auth')->name('verification.notice');

// 認証メール送信
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/attendance');})
        ->middleware(['auth', 'signed'])
        ->name('verification.verify');

// 認証メール再送
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');})
        ->middleware(['auth', 'throttle:6,1'])
        ->name('verification.send');

/*
-----------------------------------------------------------
| 一般ユーザー
-----------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    /*
    | トップ（勤怠打刻）
    */
    Route::get('/', fn () => redirect()->route('attendance.index'));

    /*
    | 勤怠打刻
    */   
    Route::prefix('attendance')->name('attendance.')->group(function () {

        // 打刻画面
        Route::get('/', [AttendanceController::class, 'index'])->name('index');

        // 状態表示画面
        Route::get('/start', [AttendanceController::class, 'start'])->name('start');
        Route::get('/working', [AttendanceController::class, 'working'])->name('working');
        Route::get('/break', [AttendanceController::class, 'onBreak'])->name('break');
        Route::get('/finish', [AttendanceController::class, 'finish'])->name('finish');

        // 打刻処理
        Route::post('/start', [AttendanceController::class, 'storeStart'])->name('start.store');
        Route::post('/break/start', [AttendanceController::class, 'storeBreakStart'])->name('break.start');
        Route::post('/break/end', [AttendanceController::class, 'storeBreakEnd'])->name('break.end');
        Route::post('/finish', [AttendanceController::class, 'storeFinish'])->name('finish.store');

        // 勤怠一覧・詳細
        Route::get('/list', [AttendanceController::class, 'list'])->name('list');
        Route::get('/detail/{attendance}', [AttendanceController::class, 'detail'])->name('detail');
    });
});

/*
-----------------------------------------------------------
| 管理者
-----------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', fn () => view('admin.login'))->name('login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->name('login.store');
    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {

        /*
        | ダッシュボード
        */
        Route::get('/', fn () => view('admin.list'))->name('dashboard');

        /*
        | スタッフ管理
        */
        Route::prefix('staff')->name('staff.')->group(function () {
            Route::get('/list', [AdminController::class, 'staffList'])->name('list');
            Route::get('/{user}/attendances', [AdminController::class, 'staffAttendances'])
                ->name('attendances');
        });

        /*
        | 勤怠管理
        */
        Route::prefix('attendance')->name('attendance.')->group(function () {

            // 日次勤怠一覧
            Route::get('/list', [AdminController::class, 'attendanceList'])->name('list');
            Route::get('/date/{date}', [AdminController::class, 'dailyAttendances'])->name('date');

            // 勤怠詳細
            Route::get('/{attendance}', [AdminController::class, 'show'])->name('show');

            // 直接修正
            Route::get('/{attendance}/edit', [AdminController::class, 'edit'])->name('edit');

            // 更新
            Route::put('/{attendance}', [AdminController::class, 'attendanceUpdate'])
                ->name('update');

            // スタッフ別勤怠一覧（要件どおり）
            Route::get('/staff/{user}', [AdminController::class, 'staffAttendances'])
            ->name('staff');

            // CSV出力
            Route::get('/staff/{user}/csv', [AdminController::class,'staffAttendancesCsv'])
            ->name('staff.csv');
        });
    });
});

/*
-----------------------------------------------------------
| 申請関連
-----------------------------------------------------------
*/
Route::middleware(['auth.any'])->group(function () {

    // 一般ユーザー用
    Route::prefix('stamp_correction_request')->name('stamp_correction_request.')->group(function () {

        // 申請一覧
        Route::get('/list', [StampCorrectionRequestController::class, 'index'])
            ->name('list');

        // 申請詳細（一般ユーザー用）
        Route::get('/{attendanceCorrectRequest}', [StampCorrectionRequestController::class, 'show'])
            ->name('show');

        // 修正申請作成（一般ユーザー用）
        Route::post('/store', [StampCorrectionRequestController::class, 'store'])
            ->name('store');
    });
});
// 管理者用（承認画面）
Route::prefix('admin/stamp_correction_request')->name('admin.stamp_correction_request.')->middleware('auth:admin')->group(function () {

    // 一覧画面
    Route::get('/list', [StampCorrectionRequestController::class, 'index'])
            ->name('list');

        // 承認確認画面
        Route::get('/approve/{attendanceCorrectRequest}', [StampCorrectionRequestController::class, 'approve'])
            ->name('approve');

        // 承認実行
        Route::post('/approve/{attendanceCorrectRequest}', [StampCorrectionRequestController::class, 'approveStore'])
            ->name('approve.store');
    });