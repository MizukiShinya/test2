@extends('layouts.admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/list.css') }}">
@endsection

@section('content')
<div class="list-content">
    <h1 class="list-heading">
        <span class="title-bar"></span>
        {{ $user->name }} さんの勤怠
    </h1>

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

            @foreach($attendances as $attendance)
                <tr>
                    {{-- 日付 --}}
                    <td>{{ $attendance->work_date->format('Y-m-d') }}</td>

                    {{-- 出勤 --}}
                    <td>{{ optional($attendance->work_start_at)->format('H:i') ?? '-' }}</td>

                    {{-- 退勤 --}}
                    <td>{{ optional($attendance->work_end_at)->format('H:i') ?? '-' }}</td>

                    {{-- 休憩（合計） --}}
                    <td>
                        @php
                            $breakMinutes = $attendance->breakTimes
                                ->whereNotNull('start_at')
                                ->whereNotNull('end_at')
                                ->sum(fn ($b) => $b->end_at->diffInMinutes($b->start_at));
                        @endphp

                        @if($breakMinutes > 0)
                            {{ gmdate('H:i', $breakMinutes * 60) }}
                        @else
                            -
                        @endif
                    </td>

                    {{-- 合計勤務時間 --}}
                    <td>
                        @if($attendance->total_work_minutes !== null)
                            {{ gmdate('H:i', $attendance->total_work_minutes * 60) }}
                        @else
                            -
                        @endif
                    </td>

                    {{-- 詳細 --}}
                    <td>
                        <a href="{{ route('admin.attendance.show', $attendance->id) }}">
                            詳細
                        </a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="list-actions">
        <form action="{{ route('admin.attendance.staff.csv', $user->id) }}" method="get">
            <input type="hidden" name="month" value="{{ $month }}">
            <button class="button" type="submit">CSV出力</button>
        </form>
    </div>
</div>
@endsection
