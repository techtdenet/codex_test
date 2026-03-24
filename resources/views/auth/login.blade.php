@extends('layouts.app')

@section('title', 'ログイン')

@section('content')
    <section class="card" style="max-width: 560px; margin: 0 auto;">
        <h1 class="section-title">ログイン</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">メールアドレス</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label for="password">パスワード</label>
                <input class="input" id="password" type="password" name="password" required>
            </div>
            <div class="field">
                <label>
                    <input type="checkbox" name="remember" value="1"> ログイン状態を保持する
                </label>
            </div>
            <button class="button" type="submit">ログイン</button>
        </form>
    </section>
@endsection
