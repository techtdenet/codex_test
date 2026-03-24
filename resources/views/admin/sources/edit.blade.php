@extends('layouts.app')

@section('title', 'ソース編集')

@section('content')
    <section class="card" style="max-width: 720px; margin: 0 auto;">
        <h1 class="section-title">ニュースソース編集</h1>

        <form method="POST" action="{{ route('admin.sources.update', $source) }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name">ソース名</label>
                <input class="input" id="name" type="text" name="name" value="{{ old('name', $source->name) }}" required>
            </div>
            <div class="field">
                <label for="type">取得種別</label>
                <select class="select" id="type" name="type" required>
                    <option value="rss" @selected(old('type', $source->type) === 'rss')>RSS</option>
                    <option value="api" @selected(old('type', $source->type) === 'api')>API</option>
                </select>
            </div>
            <div class="field">
                <label for="language">言語</label>
                <select class="select" id="language" name="language" required>
                    <option value="ja" @selected(old('language', $source->language) === 'ja')>日本語</option>
                    <option value="en" @selected(old('language', $source->language) === 'en')>英語</option>
                    <option value="other" @selected(old('language', $source->language) === 'other')>その他</option>
                </select>
            </div>
            <div class="field">
                <label for="category">カテゴリ</label>
                <select class="select" id="category" name="category" required>
                    <option value="ai" @selected(old('category', $source->category) === 'ai')>AI</option>
                    <option value="dev" @selected(old('category', $source->category) === 'dev')>開発</option>
                    <option value="cloud" @selected(old('category', $source->category) === 'cloud')>クラウド</option>
                    <option value="tech" @selected(old('category', $source->category) === 'tech')>テック</option>
                    <option value="other" @selected(old('category', $source->category) === 'other')>その他</option>
                </select>
            </div>
            <div class="field">
                <label for="feed_url">フィード URL</label>
                <input class="input" id="feed_url" type="url" name="feed_url" value="{{ old('feed_url', $source->feed_url) }}" required>
            </div>
            <div class="field">
                <label>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $source->is_active))> 有効にする
                </label>
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button class="button" type="submit">更新する</button>
                <a class="button secondary" href="{{ route('admin.sources.index') }}">一覧に戻る</a>
            </div>
        </form>
    </section>
@endsection
