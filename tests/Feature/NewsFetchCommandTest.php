<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Source;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NewsFetchCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_ソースごとの結果を表示し失敗しても全体停止しない(): void
    {
        Source::create([
            'name' => 'Success Feed',
            'type' => 'rss',
            'feed_url' => 'https://example.com/success.xml',
            'is_active' => true,
        ]);

        Source::create([
            'name' => 'Fail Feed',
            'type' => 'rss',
            'feed_url' => 'https://example.com/fail.xml',
            'is_active' => true,
        ]);

        Http::fake([
            'https://example.com/success.xml' => Http::response(<<<'XML'
                <?xml version="1.0" encoding="UTF-8"?>
                <rss version="2.0">
                    <channel>
                        <title>Success Feed</title>
                        <item>
                            <title>AI ニュース 1</title>
                            <description><![CDATA[<script>alert(1)</script><p>安全な要約です。</p>]]></description>
                            <link>https://example.com/articles/1</link>
                            <pubDate>Mon, 23 Mar 2026 10:00:00 +0900</pubDate>
                        </item>
                        <item>
                            <title>AI ニュース 1</title>
                            <description><![CDATA[<p>安全な要約です。</p>]]></description>
                            <link>https://example.com/articles/1</link>
                            <pubDate>Mon, 23 Mar 2026 10:00:00 +0900</pubDate>
                        </item>
                    </channel>
                </rss>
                XML, 200),
            'https://example.com/fail.xml' => Http::response('server error', 500),
        ]);

        $this->artisan('news:fetch')
            ->expectsOutput('ニュース取得を開始します。')
            ->expectsOutputToContain('Success Feed')
            ->expectsOutputToContain('Fail Feed')
            ->expectsOutputToContain('成功ソース数: 1')
            ->expectsOutputToContain('失敗ソース数: 1')
            ->assertExitCode(1);

        $this->assertDatabaseCount('articles', 1);
        $this->assertSame('安全な要約です。', Article::firstOrFail()->summary);
    }

    public function test_source_seeder_で初期ソースを登録できる(): void
    {
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\SourceSeeder']);

        $this->assertDatabaseCount('sources', 6);
        $this->assertDatabaseHas('sources', [
            'name' => 'ITmedia AI+',
            'feed_url' => 'https://rss.itmedia.co.jp/rss/2.0/aiplus.xml',
            'language' => 'ja',
            'category' => 'ai',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('sources', [
            'name' => 'CodeZine',
            'feed_url' => 'https://codezine.jp/rss/new/20/index.xml',
            'language' => 'ja',
            'category' => 'dev',
            'is_active' => true,
        ]);
    }
}
