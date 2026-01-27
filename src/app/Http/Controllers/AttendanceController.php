<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\BreakTime;

class AttendanceController extends Controller
{
    // 勤怠打刻トップ画面を表示
    public function index(){
        $user = Auth::user();
        $today = Carbon::today();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->with('breakTimes')
            ->first();

        return view('attendance.index', compact('attendance'));
    }

    // 出勤打刻画面
    public function start(){
        return view('attendance.start');
    }

    // 出勤打刻処理
    public function storeStart(){
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        if ($attendance) {
            return back()->with('error', '本日はすでに出勤済みです');
        }

        Attendance::create([
            'user_id' => $user->id,
            'work_date' => $today,
            'work_start_at' => now(),
            'status' => 'working',
        ]);

        return redirect()->route('attendance.working');
    }

    // 勤務中画面
    public function working(){
        return view('attendance.working');
    }

    // 休憩開始画面
    public function onBreak(){
        return view('attendance.break');
    }

    // 休憩開始処理
    public function storeBreakStart(){
        $attendance = Attendance::where('user_id', Auth::id())
            ->whereDate('work_date', now()->toDateString())
            ->firstOrFail();
        $onBreak = $attendance->breakTimes()
            ->whereNull('end_at')
            ->exists();
        if ($onBreak) {
            abort(400, 'すでに休憩中です');
        }

        BreakTime::create([
            'attendance_id' => $attendance->id,
            'start_at' => now(),
        ]);
        return redirect()->route('attendance.index');
    }

    // 休憩終了処理
    public function storeBreakEnd(){
        $attendance = Attendance::where('user_id', auth()  ->id())
            ->whereDate('work_date', today())
            ->firstOrFail();
        $breakTime = $attendance->breakTimes()
            ->whereNull('end_at')
            ->latest()
            ->firstOrFail();
        $breakTime->update([
            'end_at' => now(),
        ]);
        return redirect()->route('attendance.index');
    }

    // 退勤画面
    public function finish(){
        return view('attendance.finish');
    }

    // 退勤処理
    public function storeFinish(){
        $attendance = Attendance::where('user_id', Auth::id())
        ->whereDate('work_date', today())
        ->firstOrFail();

        $attendance->update([
            'work_end_at' => now(),
            'status' => 'finished',
        ]);

        return redirect()->route('attendance.index');
    }

    // 勤怠一覧（月次）
    public function list(Request $request){
        $monthString = $request->get('month', now()->format('Y-m'));
        $currentMonth = Carbon::createFromFormat('Y-m', $monthString);
        $attendances = Attendance::with('breakTimes')
            ->where('user_id', Auth::id())
            ->whereYear('work_date', $currentMonth->year)
            ->whereMonth('work_date', $currentMonth->month)
            ->orderBy('work_date')
            ->get();
        return view('attendance.list', compact('attendances', 'currentMonth'));
    }

    // 勤怠詳細
    public function detail(Attendance $attendance){
        $attendance = Attendance::with([
            'correctRequest',
            'breakTimes',
            'user',
        ])->findOrFail($attendance->id);

        return view('attendance.detail', compact('attendance'));
    }
}
