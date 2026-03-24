@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <article class="card" style="margin-bottom: 24px;">
        <p class="meta" style="margin-top: 0;">
            {{ $article->source->name }}
            / {{ $article->source->language_label }}
            @if ($article->published_at)
                / {{ $article->published_at->format('Y-m-d H:i') }}
            @endif
        </p>
        <h1 class="headline" style="font-size: 36px;">{{ $article->title }}</h1>

        @if ($article->image_url)
            <img class="article-image" style="height: 320px;" src="{{ $article->image_url }}" alt="{{ $article->title }}">
        @endif

        <p>{{ strip_tags($article->summary ?? '要約はありません。') }}</p>

        <p style="margin-bottom: 0;">
            <a class="button" href="{{ $article->original_url }}" target="_blank" rel="noopener noreferrer">元記事を開く</a>
        </p>
    </article>

    <section class="card" style="margin-bottom: 24px;">
        <h2 class="section-title">コメントを投稿</h2>

        @auth
            <form method="POST" action="{{ route('articles.comments.store', $article) }}">
                @csrf
                <div class="field">
                    <label for="body">コメント</label>
                    <textarea class="textarea" id="body" name="body" placeholder="この記事についての意見を書いてください。" required>{{ old('body') }}</textarea>
                </div>
                <button class="button" type="submit">投稿する</button>
            </form>
        @else
            <p style="margin-bottom: 0;">
                コメント投稿にはログインが必要です。
                <a href="{{ route('login') }}">ログイン</a>
                または
                <a href="{{ route('register') }}">新規登録</a>
                を行ってください。
            </p>
        @endauth
    </section>

    <section class="card">
        <h2 class="section-title">コメント一覧</h2>

        @forelse ($article->comments as $comment)
            <article class="comment">
                <p class="meta" style="margin: 0 0 6px;">
                    {{ $comment->user->name }} / {{ $comment->created_at->format('Y-m-d H:i') }}
                </p>
                <p style="margin: 0; white-space: pre-wrap;">{{ $comment->body }}</p>
            </article>
        @empty
            <p style="margin-bottom: 0;">まだコメントはありません。</p>
        @endforelse
    </section>
@endsection
