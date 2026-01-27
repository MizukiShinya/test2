@extends('layouts.admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/list.css') }}">
@endsection

@section('content')
<div class="list-content">
    <h1 class="list-heading">
        <span class="title-bar"></span>
        {{ $currentDate->format('Y年m月d日') }}の勤怠
    </h1>

    <div class="month-nav">
        <div class="date-nav">
            <img class="arrow" src="{{asset('/image 2.png')}}" alt="left">
            <a href="{{ route('admin.attendance.list', [
            'date' => $currentDate->copy()->subDay()->format('Y-m-d')
            ]) }}">前日</a>
        </div>
        <div class="date-nav">
            <img class="calender" src="{{asset('/image 1.png')}}" alt="calender">
            {{ $currentDate->format('Y/m/d') }}
        </div>
        <div class="date-nav">
            <a href="{{ route('admin.attendance.list', [
            'date' => $currentDate->copy()->addDay()->format('Y-m-d')
            ]) }}">翌日</a>
            <img class="arrow" src="{{asset('/image 3.png')}}" alt="right">
        </div>
    </div>

    <div class="list">
        <table>
            <tr>
                <th>名前</th>
                <th>出勤</th>
                <th>退勤</th>
                <th>休憩</th>
                <th>合計</th>
                <th>詳細</th>
            </tr>
            @foreach($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->user->name }}</td>
                    <td>{{ optional($attendance->work_start_at)->format('H:i')}}</td>
                    <td>{{ optional($attendance->work_end_at)->format('H:i') }}</td>
                    <td>
                        @php
                            $breakMinutes = $attendance->breakTimes
                            ->whereNotNull('end_at')
                            ->sum(fn ($b) => $b->end_at->diffInMinutes($b->start_at));
                        @endphp
                        @if($breakMinutes > 0)
                            {{ gmdate('H:i', $breakMinutes * 60) }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($attendance->total_work_minutes !== null)
                            {{ gmdate('H:i', $attendance->total_work_minutes * 60) }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a class="detail" href="{{ route('admin.attendance.show', $attendance->id) }}">詳細</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection