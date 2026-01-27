@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/detail.css') }}">
@endsection

@section('content')
<div class="detail-content">
    <h1 class="list-heading">
        <span class="title-bar"></span>
        勤怠詳細
    </h1>

    <div class="list">
        <table>
            <tr>
                <th>名前</th>
                <td>{{ $request->user->name }}</td>
            </tr>
            <tr>
                <th>日付</th>
                <td>
                    <span class="date-year">
                        {{ $attendance->work_date->format('Y年') }}
                    </span>
                    <span class="date-md">
                        {{ $attendance->work_date->format('n月j日') }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>出勤・退勤</th>
                <td>
                    <div class="time-range">
                        {{ $request->after_work_start_at }}
                        <span>〜</span>
                        {{ $request->after_work_end_at }}
                    </div>
                </td>
            </tr>
            <tr>
                <th>休憩</th>
                <td>
                    <div class="time-range">
                        {{ $request->break1_start_at }}
                        <span>〜</span>
                        {{ $request->break1_end_at }}
                    </div>
                </td>
            </tr>
            @if ($request->break2_start_at)
            <tr>
                <th>休憩2</th>
                <td>
                    <div class="time-range">
                        {{ $request->break2_start_at }}
                        <span>〜</span>
                        {{ $request->break2_end_at }}
                    </div>
                </td>
            </tr>
            @endif
            <tr>
                <th>備考</th>
                <td>{{ $request->reason }}</td>
            </tr>
        </table>
    </div>

    @auth('admin')
        <form action="{{ route('stamp_correction_request.approve.store', $request->id) }}" method="post">
        @csrf
            <button class="button" type="submit">承認</button>
        </form>
    @else
        <button disabled>承認済み</button>
    @endauth
</div>
@endsection