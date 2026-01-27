@extends('layouts.admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/list.css') }}">
@endsection

@section('content')
<div class="list-content">
    <h1 class="list-heading">
        <span class="title-bar"></span>
        スタッフ一覧
    </h1>

    <div class="list">
        <table>
            <tr>
                <th>名前</th>
                <th>メールアドレス</th>
                <th>月次勤怠</th>

            </tr>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a class="detail" href="{{ route('admin.attendance.staff', $user) }}">詳細</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection