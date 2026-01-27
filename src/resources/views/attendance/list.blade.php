@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/list.css') }}">
@endsection

@section('content')
<div class="list-content">
    <h1 class="list-heading">
        <span class="title-bar"></span>
        勤怠一覧
    </h1>

    <div class="month-nav">
        <div class="date-nav">
            <img class="arrow" src="{{asset('/image 2.png')}}" alt="left">
            <a class="month" href="{{ route('attendance.list', ['month' => $currentMonth->copy()->subMonth()->format('Y-m')]) }}">前月</a>
        </div>
        <div class="date-nav">
            <img class="calender" src="{{asset('/image 1.png')}}" alt="calender">
            {{ $currentMonth->format('Y/m') }}
        </div>
        <div class="date-nav">
            <a class="month" href="{{ route('attendance.list', ['month' => $currentMonth->copy()->addMonth()->format('Y-m')]) }}">翌月</a>
            <img class="arrow" src="{{asset('/image 3.png')}}" alt="right">
        </div>
    </div>

    <div class="list">
        <table>
            <tr>
                <th>日付</th>
                <th>出勤</th>
                <th>退勤</th>
                <th>休憩</th>
                <th>合計</th>
                <th>詳細</th>
            </tr>
            @foreach ($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->work_date->format('Y年 n月j日') }}</td>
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
                        {{ $attendance->totalWorkTime() ?: '-' }}
                    </td>
                    <td>
                        <a class="detail" href="{{ route('attendance.detail', $attendance) }}">詳細</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection