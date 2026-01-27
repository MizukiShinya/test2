<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAttendanceRequest;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    // スタッフ一覧
    public function staffList(){
        $users = User::all();
        return view('admin.staff.list', compact('users'));
    }

    // スタッフ別勤怠一覧
    public function staffAttendances(Request $request, User $user){
        $month = $request->input('month', now()->format('Y-m'));
        [$year, $monthNumber] = explode('-', $month);$attendances = $user->attendances()
            ->whereYear('work_date', $year)
            ->whereMonth('work_date', $monthNumber)->orderBy('work_date')->get();
        return view('admin.attendance.staff', [
            'user' => $user,
            'attendances' => $attendances,
            'month' => $month,
        ]);
    }

    // 日次勤怠一覧
    public function attendanceList(Request $request){
        $currentDate = Carbon::parse(
        $request->input('date', now()->format('Y-m-d')));

        $attendances = Attendance::with(['user', 'breakTimes'])
            ->whereDate('work_date', $currentDate)
            ->orderBy('work_start_at')
            ->get();

        return view('admin.attendance.list', compact(
            'attendances',
            'currentDate'
        ));
    }

    public function dailyAttendances($date){
        $currentDate = $date;
        $attendances = Attendance::whereDate('work_start_at', $currentDate)->get();

        return view('admin.attendance.list', compact('attendances', 'currentDate'));
    }

    // 勤怠詳細
    public function show(Attendance $attendance){
        return view('admin.attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance){
        return redirect()->route('admin.attendance.list');
    }

    public function attendanceUpdate(UpdateAttendanceRequest $request, Attendance $attendance){
        // 入力値を取得
        $data = $request->validated();

        // 出勤・退勤を更新
        $attendance->work_start_at = $data['work_start_at'];
        $attendance->work_end_at   = $data['work_end_at'];
        $attendance->status        = $data['status'];
        $attendance->note          = $data['note'];

        // 休憩時間が入力されていたら更新
        if (!empty($data['break_start_at']) || !empty($data['break_end_at'])) {
            $attendance->break_start_at = $data['break_start_at'];
            $attendance->break_end_at   = $data['break_end_at'];
        }

        $attendance->save();

        return redirect()->route('admin.attendance.show', $attendance);
    }


    // 修正申請一覧
    public function requestList(){
        $requests = \App\Models\AttendanceCorrectRequest::latest()->get();
        return view('admin.stamp_correction_request.list', compact('requests'));
    }

    // スタッフ別勤怠 CSV 出力
    public function staffAttendancesCsv(Request $request, User $user){
        $month = $request->input('month', now()->format('Y-m'));
        $date  = Carbon::parse($month);

        $attendances = $user->attendances()
            ->with('breakTimes')
            ->whereYear('work_date', $date->year)
            ->whereMonth('work_date', $date->month)
            ->orderBy('work_date')
            ->get();

        $filename = "{$user->name}_{$date->format('Y_m')}_attendance.csv";

        return response()->streamDownload(function () use ($attendances) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                '日付',
                '出勤',
                '退勤',
                '休憩時間',
                '合計勤務時間',
            ]);

        foreach ($attendances as $attendance) {
            fputcsv($handle, [
                $attendance->work_date->format('Y-m-d'),
                optional($attendance->work_start_at)->format('H:i'),
                optional($attendance->work_end_at)->format('H:i'),
                $attendance->totalBreakTime(),
                $attendance->totalWorkTime(),
            ]);
        }

        fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',]);
    }
}
