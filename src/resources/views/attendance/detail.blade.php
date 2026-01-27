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

    @if ($errors->any())
        <div class="error-area">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!$attendance->correctRequest()->exists())
    <form action="{{ route('stamp_correction_request.store') }}" method="post">
    @csrf
    <input type="hidden" name="attendance_id" value="{{ $attendance->id }}">

        <div class="list">
            <table>
                <tr>
                    <th>名前</th>
                    <td>{{ $attendance->user->name }}</td>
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
                            <input type="time" name="work_start_at" value="{{ optional($attendance->work_start_at)->format('H:i') }}">
                            <span>〜</span>
                            <input type="time" name="work_end_at" value="{{ optional($attendance->work_end_at)->format('H:i') }}">
                        </div>
                    </td>
                </tr>

                @forelse($attendance->breakTimes as $index => $break)
                    <tr>
                        <th>休憩{{ $index + 1 }}</th>
                        <td>
                            <div class="time-range">
                            <input type="time" name="breaks[{{ $index }}][start_at]"
                                value="{{ optional($break->start_at)->format('H:i') }}">
                            <span>〜</span>
                            <input type="time" name="breaks[{{ $index }}][end_at]"
                                value="{{ optional($break->end_at)->format('H:i') }}">
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <th>休憩</th>
                        <td>
                            <div class="time-range">
                                <input type="time" name="breaks[0][start_at]">
                                <span>〜</span>
                                <input type="time" name="breaks[0][end_at]">
                            </div>
                        </td>
                    </tr>
                @endforelse

                <tr>
                    <th>備考</th>
                    <td>
                        <textarea name="reason"></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <div class="action-area">
            <button class="button" type="submit">修正</button>
        </div>
    </form>

    @else

    <div class="list">
        <table>
            <tr>
                <th>名前</th>
                <td>{{ $attendance->user->name }}</td>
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
                        {{ optional($attendance->correctRequest->after_work_start_at)->format('H:i') }}
                        <span>〜</span>
                        {{ optional($attendance->correctRequest->after_work_end_at)->format('H:i') }}
                    </div>
                </td>
            </tr>

            @foreach($attendance->breakTimes as $index => $break)
                <tr>
                    <th>休憩{{ $index + 1 }}</th>
                    <td>
                        <div class="time-range">
                        {{ optional($break->start_at)->format('H:i') }}
                        <span>〜</span>
                        {{ optional($break->end_at)->format('H:i') }}
                        </div>
                    </td>
                </tr>
            @endforeach

            <tr>
                <th>備考</th>
                <td>{{ $attendance->correctRequest->reason}}</td>
            </tr>
        </table>
    </div>

    <div class="action-area">
        <p class="approved-text">
            {{ $attendance->correctRequest->status === 'pending'
            ? '※承認待ちのため修正はできません': ''  }}
        </p>
    </div>

    @endif
</div>
@endsection
