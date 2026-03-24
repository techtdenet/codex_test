@extends('layouts.app')

@section('title', '新規登録')

@section('content')
    <section class="card" style="max-width: 560px; margin: 0 auto;">
        <h1 class="section-title">新規登録</h1>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">名前</label>
                <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="field">
                <label for="email">メールアドレス</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label for="password">パスワード</label>
                <input class="input" id="password" type="password" name="password" required>
            </div>
            <div class="field">
                <label for="password_confirmation">パスワード確認</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <button class="button" type="submit">登録する</button>
        </form>
    </section>
@endsection
