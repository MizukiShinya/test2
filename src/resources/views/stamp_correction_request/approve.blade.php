@extends('layouts.admin')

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

    <form action="{{ route('admin.stamp_correction_request.approve.store', $correctRequest->id) }}" method="post">
    @csrf
    <div class="list">
        <table>
            <tr>
                <th>名前</th>
                <td>{{ $correctRequest->user->name }}</td>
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
                        {{ optional($correctRequest->after_work_start_at)->format('H:i') }}
                        <span>〜</span>
                        {{ optional($correctRequest->after_work_end_at)->format('H:i') }}
                    </div>
                </td>
            </tr>
            <tr>
                <th>休憩</th>
                <td>
                    <div class="time-range">
                        {{ $correctRequest->after_break1_start_at ?? '-' }}
                        <span>〜</span>
                        {{ $correctRequest->after_break1_end_at ?? '-' }}
                    </div>
                </td>
            </tr>
            @if ($correctRequest->break2_start_at)
            <tr>
                <th>休憩2</th>
                <td>
                    <div class="time-range">
                        {{ $correctRequest->after_break2_start_at }}
                        <span>〜</span>
                        {{ $correctRequest->after_break2_end_at }}
                    </div>
                </td>
            </tr>
            @endif
            <tr>
                <th>備考</th>
                    <td>{{ $correctRequest->reason }}</td>
            </tr>
        </table>
    </div>

    @if($correctRequest->status === 'pending')
        <div class="action-area">
            <button class="button" type="submit">承認</button>
        </div>
    @elseif($correctRequest->status === 'approved')
        <div class="action-area">
            <button disabled>承認済み</button>
        </div>
    @endif
    </form>
</div>
@endsection