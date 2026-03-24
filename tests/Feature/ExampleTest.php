<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Source;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_記事一覧ページが表示される(): void
    {
        $source = Source::create([
            'name' => 'Test Source',
            'type' => 'rss',
            'feed_url' => 'https://example.com/feed.xml',
            'is_active' => true,
        ]);

        Article::create([
            'source_id' => $source->id,
            'title' => 'テスト記事',
            'summary' => '要約です。',
            'original_url' => 'https://example.com/articles/1',
            'published_at' => now(),
            'url_hash' => hash('sha256', 'https://example.com/articles/1'),
            'content_hash' => hash('sha256', 'テスト記事|要約です。'),
        ]);

        $response = $this->get('/articles');

        $response->assertOk();
        $response->assertSee('テスト記事');
    }

    public function test_未ログインユーザはコメント投稿できない(): void
    {
        $source = Source::create([
            'name' => 'Test Source',
            'type' => 'rss',
            'feed_url' => 'https://example.com/feed.xml',
            'is_active' => true,
        ]);

        $article = Article::create([
            'source_id' => $source->id,
            'title' => 'テスト記事',
            'summary' => '要約です。',
            'original_url' => 'https://example.com/articles/2',
            'published_at' => now(),
            'url_hash' => hash('sha256', 'https://example.com/articles/2'),
            'content_hash' => hash('sha256', 'テスト記事|要約です。2'),
        ]);

        $response = $this->post("/articles/{$article->id}/comments", [
            'body' => '未ログイン投稿',
        ]);

        $response->assertRedirect('/login');
    }
}
