<?php

namespace Database\Seeders;

use App\Models\Source;
use Illuminate\Database\Seeder;

class SourceSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        collect([
            [
                'name' => 'ITmedia AI+',
                'type' => 'rss',
                'language' => 'ja',
                'category' => 'ai',
                'feed_url' => 'https://rss.itmedia.co.jp/rss/2.0/aiplus.xml',
                'is_active' => true,
            ],
            [
                'name' => 'ITmedia NEWS',
                'type' => 'rss',
                'language' => 'ja',
                'category' => 'tech',
                'feed_url' => 'https://rss.itmedia.co.jp/rss/2.0/news_technology.xml',
                'is_active' => true,
            ],
            [
                'name' => '＠IT',
                'type' => 'rss',
                'language' => 'ja',
                'category' => 'dev',
                'feed_url' => 'https://rss.itmedia.co.jp/rss/2.0/ait_news.xml',
                'is_active' => true,
            ],
            [
                'name' => 'CodeZine',
                'type' => 'rss',
                'language' => 'ja',
                'category' => 'dev',
                'feed_url' => 'https://codezine.jp/rss/new/20/index.xml',
                'is_active' => true,
            ],
            [
                'name' => 'Publickey',
                'type' => 'rss',
                'language' => 'ja',
                'category' => 'cloud',
                'feed_url' => 'https://www.publickey1.jp/atom.xml',
                'is_active' => true,
            ],
            [
                'name' => '窓の杜',
                'type' => 'rss',
                'language' => 'ja',
                'category' => 'tech',
                'feed_url' => 'https://forest.watch.impress.co.jp/docs/rss.xml',
                'is_active' => true,
            ],
        ])->each(function (array $source): void {
            Source::updateOrCreate(
                ['feed_url' => $source['feed_url']],
                $source,
            );
        });
    }
}
