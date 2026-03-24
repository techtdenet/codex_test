@extends('layouts.app')

@section('title', '記事一覧')

@section('content')
    <section style="margin-bottom: 28px;">
        <p class="meta" style="margin-bottom: 8px;">RSS を中心に収集したテック・AI ニュースを一覧表示します。</p>
        <h1 class="headline">最新記事</h1>
    </section>

    <section class="grid article-grid">
        @forelse ($articles as $article)
            <article class="card">
                @if ($article->image_url)
                    <img class="article-image" src="{{ $article->image_url }}" alt="{{ $article->title }}">
                @endif

                <p class="meta" style="margin: 0 0 8px;">
                    {{ $article->source->name }}
                    / {{ $article->source->language_label }}
                    @if ($article->published_at)
                        / {{ $article->published_at->format('Y-m-d H:i') }}
                    @endif
                    / コメント {{ $article->comments_count }} 件
                </p>
                <h2 style="margin-top: 0; font-size: 22px; line-height: 1.4;">
                    <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                </h2>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->summary ?? '要約はありません。'), 180) }}</p>
                <a class="button" href="{{ route('articles.show', $article) }}">詳細を見る</a>
            </article>
        @empty
            <div class="card">
                <p>記事がまだありません。管理画面でソースを登録し、`php artisan news:fetch` を実行してください。</p>
            </div>
        @endforelse
    </section>

    <div class="pagination">
        {{ $articles->links() }}
    </div>
@endsection
