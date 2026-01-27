@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/pages/mail.css') }}">
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
@endsection

@section('content')
<div class="mail-content">
    <div class="mail-box">
        <p>登録していただいたメールアドレスに認証メールを送付しました。
        <br>メール認証を完了してください。
        </p>
    </div>
    <form action="http://localhost:8025" method="get" target="_blank">
        <button class="mail-button" type="submit">認証はこちらから</button>
    </form>

    <form action="{{ route('verification.send') }}" method="post">
        @csrf
        <button class="mail-link" type="submit">認証メールを再送する</button>
    </form>
</div>
@endsection