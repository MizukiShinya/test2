<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceCorrectRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class StampCorrectionRequestController extends Controller
{
    /**
     * 申請一覧（一般・管理者 共通）
     */
    public function index(Request $request){
        $tab  = $request->get('tab', 'pending');
        $user = auth()->user() ?? auth('admin')->user();
        $isAdmin = auth('admin')->check();
        $query = AttendanceCorrectRequest::with(['user', 'attendance']);

        if (! $isAdmin) {
            $query->where('user_id', $user->id);
        }

        $query->where(
            'status',
            $tab === 'approved' ? 'approved' : 'pending'
        );

        $requests = $query->latest()->get();

        return view(
            'stamp_correction_request.index',
            compact('requests', 'tab', 'user')
        );
    }

    /**
     * 申請詳細（一般ユーザー）
     */
    public function show(AttendanceCorrectRequest $attendanceCorrectRequest){
        if ($attendanceCorrectRequest->user_id !== auth()->id()) abort(403);

        $attendance = $attendanceCorrectRequest->attendance;

        return view('attendance.detail', [
            'attendance' => $attendance,
            'request' => $attendanceCorrectRequest,
        ]);
    }

    /**
     * 一般ユーザー：修正申請
     */
    public function store(Request $request){
        $request->validate([
            'attendance_id' => ['required', 'exists:attendances,id'],
            'reason'        => ['required', 'string', 'max:255'],
            'work_start_at' => ['nullable', 'date_format:H:i'],
            'work_end_at'   => ['nullable', 'date_format:H:i'],
        ]);

        $attendance = Attendance::with('correctRequest')
            ->findOrFail($request->attendance_id);

        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attendance->correctRequest) {
            return back()->withErrors([
                'reason' => 'この勤怠にはすでに修正申請があります。',
            ]);
        }

        AttendanceCorrectRequest::create([
            'attendance_id'        => $attendance->id,
            'user_id'              => Auth::id(),
            'before_work_start_at' => $attendance->work_start_at,
            'before_work_end_at'   => $attendance->work_end_at,
            'after_work_start_at'  => $request->work_start_at,
            'after_work_end_at'    => $request->work_end_at,
            'reason'               => $request->reason,
            'status'               => 'pending',
            'applied_at'           => now(),
        ]);

        return redirect()
            ->route('attendance.detail', ['attendance' => $attendance->fresh()->id]);
    }

    /**
     *　承認画面（管理者）
     */
    public function approve(AttendanceCorrectRequest $attendanceCorrectRequest){
        $attendance = $attendanceCorrectRequest->attendance;
        return view('stamp_correction_request.approve', [
        'attendance' => $attendance,
        'correctRequest' => $attendanceCorrectRequest,
        ]);
    }

    /**
     *  管理者：承認実行
     */
    public function approveStore(AttendanceCorrectRequest $attendanceCorrectRequest){
        if (! auth('admin')->check()) {
        abort(403);
        }

        if ($attendanceCorrectRequest->status !== 'pending') {
        return back();
        }

        DB::transaction(function () use ($attendanceCorrectRequest) {

            $attendance = $attendanceCorrectRequest->attendance;

            $attendance->update([
                'work_start_at' => $attendanceCorrectRequest->after_work_start_at,
                'work_end_at'   => $attendanceCorrectRequest->after_work_end_at,
            ]);

            $attendanceCorrectRequest->update([
                'status'      => 'approved',
                'approved_by' => auth('admin')->id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.stamp_correction_request.list', ['tab' => 'approved']);
    }
}
