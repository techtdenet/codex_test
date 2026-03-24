@extends('layouts.app')

@section('title', 'ソース管理')

@section('content')
    <section class="grid" style="grid-template-columns: minmax(0, 380px) minmax(0, 1fr); align-items: start;">
        <div class="card">
            <h1 class="section-title">ニュースソース登録</h1>

            <form method="POST" action="{{ route('admin.sources.store') }}">
                @csrf
                <div class="field">
                    <label for="name">ソース名</label>
                    <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="type">取得種別</label>
                    <select class="select" id="type" name="type" required>
                        <option value="rss" @selected(old('type', 'rss') === 'rss')>RSS</option>
                        <option value="api" @selected(old('type') === 'api')>API</option>
                    </select>
                </div>
                <div class="field">
                    <label for="language">言語</label>
                    <select class="select" id="language" name="language" required>
                        <option value="ja" @selected(old('language', 'ja') === 'ja')>日本語</option>
                        <option value="en" @selected(old('language') === 'en')>英語</option>
                        <option value="other" @selected(old('language') === 'other')>その他</option>
                    </select>
                </div>
                <div class="field">
                    <label for="category">カテゴリ</label>
                    <select class="select" id="category" name="category" required>
                        <option value="ai" @selected(old('category') === 'ai')>AI</option>
                        <option value="dev" @selected(old('category') === 'dev')>開発</option>
                        <option value="cloud" @selected(old('category') === 'cloud')>クラウド</option>
                        <option value="tech" @selected(old('category', 'tech') === 'tech')>テック</option>
                        <option value="other" @selected(old('category') === 'other')>その他</option>
                    </select>
                </div>
                <div class="field">
                    <label for="feed_url">フィード URL</label>
                    <input class="input" id="feed_url" type="url" name="feed_url" value="{{ old('feed_url') }}" required>
                </div>
                <div class="field">
                    <label>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1') === '1')> 有効にする
                    </label>
                </div>
                <button class="button" type="submit">登録する</button>
            </form>
        </div>

        <div class="card">
            <h2 class="section-title">登録済みソース</h2>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>名前</th>
                            <th>種別</th>
                            <th>言語</th>
                            <th>カテゴリ</th>
                            <th>状態</th>
                            <th>記事数</th>
                            <th>最終取得</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sources as $source)
                            <tr>
                                <td>
                                    <strong>{{ $source->name }}</strong><br>
                                    <span class="meta">{{ $source->feed_url }}</span>
                                </td>
                                <td>{{ strtoupper($source->type) }}</td>
                                <td>{{ $source->language_label }}</td>
                                <td>{{ $source->category_label }}</td>
                                <td>{{ $source->is_active ? '有効' : '停止' }}</td>
                                <td>{{ $source->articles_count }}</td>
                                <td>{{ $source->last_fetched_at?->format('Y-m-d H:i') ?? '未取得' }}</td>
                                <td>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <a class="button secondary" href="{{ route('admin.sources.edit', $source) }}">編集</a>
                                        <form method="POST" action="{{ route('admin.sources.toggle', $source) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="button" type="submit">{{ $source->is_active ? '無効化' : '有効化' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.sources.destroy', $source) }}" onsubmit="return confirm('このソースを削除しますか？');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button danger" type="submit">削除</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">まだニュースソースは登録されていません。</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
