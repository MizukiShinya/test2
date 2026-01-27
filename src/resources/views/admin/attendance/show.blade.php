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

    {{-- =========================
         修正申請が「ない」場合
    ========================= --}}
    @if(!$attendance->stampCorrectionRequest)

    <form action="{{ route('admin.attendance.update', $attendance->id) }}" method="post">
    @csrf
    @method('put')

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
                    <th>出勤</th>
                    <td>
                        <div class="time-range">
                            <input type="time" name="work_start_at" value="{{ old('work_start_at', optional($attendance->work_start_at)->format('H:i')) }}">
                        </div>
                    </td>
                </tr>

                <tr>
                    <th>退勤</th>
                    <td>
                        <div class="time-range">
                            <input type="time" name="work_end_at" value="{{ old('work_end_at', optional($attendance->work_end_at)->format('H:i')) }}">
                        </div>
                    </td>
                </tr>

                <tr>
                    <th>休憩</th>
                    <td>
                        <div class="time-range">
                            <input type="time" name="break_start_at" value="{{ old('break_start_at', optional($attendance->breakTimes->first()?->start_at)->format('H:i')) }}">
                            <span>〜</span>
                            <input type="time" name="break_end_at" value="{{ old('break_end_at', optional($attendance->breakTimes->first()?->end_at)->format('H:i')) }}">
                        </div>
                    </td>
                </tr>

                <tr>
                    <th>備考</th>
                    <td>
                        <textarea name="note">{{ old('note', $attendance->note) }}</textarea>
                    </td>
                </tr>
            </table>
        </div>

        <div class="action-area">
            <button class="button" type="submit">
                修正
            </button>
        </div>
    </form>

    {{-- =========================
         修正申請が「ある」場合
    ========================= --}}
    @else

        <div class="list">
            <table>
                <tr>
                    <th>出勤</th>
                    <td>{{ optional($attendance->work_start_at)->format('H:i') }}</td>
                </tr>
                <tr>
                    <th>退勤</th>
                    <td>{{ optional($attendance->work_end_at)->format('H:i') }}</td>
                </tr>
                <tr>
                    <th>備考</th>
                    <td>{{ $attendance->note }}</td>
                </tr>
            </table>
        </div>

        @if($attendance->stampCorrectionRequest->status === 'pending')
            <form
                action="{{ route(
                    'stamp_correction_request.approve.store',
                    $attendance->stampCorrectionRequest->id
                ) }}"
                method="post"
            >
                @csrf
                <div class="action-area">
                    <button class="button" type="submit">
                        承認
                    </button>
                </div>
            </form>
        @else
            <p class="approved-text">承認済み</p>
        @endif

    @endif
</div>
@endsection
