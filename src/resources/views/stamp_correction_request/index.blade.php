@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/list.css') }}">
@endsection

@section('content')
<div class="list-content">
    <h1 class="list-heading">
        <span class="title-bar"></span>
        申請一覧
    </h1>

    <div class="toppage-list">
        <a class="{{ $tab === 'pending' ? 'active' : '' }}" href="{{ route(auth('admin')->check() ? 'admin.stamp_correction_request.list' : 'stamp_correction_request.list', ['tab' => 'pending']) }}">承認待ち</a>
        <a class="{{ $tab === 'approved' ? 'active' : '' }}" href="{{ route(auth('admin')->check() ? 'admin.stamp_correction_request.list' : 'stamp_correction_request.list', ['tab' => 'approved']) }}">承認済み</a>
    </div>

    <div class="list">
        <table>
            <tr>
                <th>状態</th>
                <th>名前</th>
                <th>対象日時</th>
                <th>申請理由</th>
                <th>申請日時</th>
                <th>詳細</th>
            </tr>
            @foreach ($requests as $request)
            <tr>
                <td>{{ $request->status === 'pending' ? '承認待ち' : '承認済み' }}</td>
                <td>{{ $request->user->name }}</td>
                <td>{{ $request->attendance->work_date->format('Y/m/d') }}</td>
                <td>{{ $request->reason }}</td>
                <td>{{ $request->created_at->format('Y/m/d') }}</td>
                <td>
                    @auth('admin')
                        <a class="detail" href="{{ route('admin.stamp_correction_request.approve', $request->id) }}">詳細</a>
                    @else
                        <a class="detail" href="{{ route('stamp_correction_request.show', $request->id) }}">詳細</a>
                    @endauth
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection