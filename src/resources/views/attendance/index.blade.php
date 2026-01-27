@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/attendance.css') }}">
@endsection

@section('content')
<div class="attendance-content">
    <div class="attendance-card">
        @if(!$attendance || !$attendance->work_start_at)
            <form action="{{ route('attendance.start.store') }}" method="post">
            @csrf
                <span class="status-badge">{{ $attendance?->status_label ?? '勤務外' }}</span>
                <p class="attendance-date" id="current-date">{{ now()->format('Y年m月d日') }}</p>
                <p class="attendance-time" id="current-time">{{ now()->format('H:i') }}</p>
                <button class="work-button" type="submit">出勤</button>
            </form>
        @elseif($attendance->isOnBreak())
            <form action="{{ route('attendance.break.end') }}" method="post">
            @csrf
                <span class="status-badge">休憩中</span>
                <p class="attendance-date" id="current-date">{{ now()->format('Y年m月d日') }}</p>
                <p class="attendance-time" id="current-time">{{ now()->format('H:i') }}</p>
                <button class="break-button" type="submit">休憩戻</button>
            </form>
        @elseif($attendance->isFinished())
            <span class="status-badge">退勤済</span>
            <p class="attendance-date" id="current-date">{{ now()->format('Y年m月d日') }}</p>
                <p class="attendance-time" id="current-time">{{ now()->format('H:i') }}</p>
            <p class="finish">お疲れさまでした。</p>
        @else
            <span class="status-badge">勤務中</span>
            <p class="attendance-date" id="current-date">{{ now()->format('Y年m月d日') }}</p>
                <p class="attendance-time" id="current-time">{{ now()->format('H:i') }}</p>
            <div class="attendance-button">
        <form action="{{ route('attendance.break.start') }}" method="post">
        @csrf
            <button class="break-button" type="submit">休憩入</button>
        </form>

        <form action="{{ route('attendance.finish.store') }}" method="post">
        @csrf
            <button class="work-button" type="submit">退勤</button>
        </form>
    </div>
        @endif
    </div>
</div>
@endsection