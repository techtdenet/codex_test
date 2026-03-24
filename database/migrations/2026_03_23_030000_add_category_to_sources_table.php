<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('sources', 'category')) {
            Schema::table('sources', function (Blueprint $table) {
                $table->string('category', 30)->default('tech')->after('language');
            });
        }

        DB::table('sources')->where('feed_url', 'https://rss.itmedia.co.jp/rss/2.0/aiplus.xml')->update([
            'category' => 'ai',
        ]);

        DB::table('sources')->where('feed_url', 'https://rss.itmedia.co.jp/rss/2.0/news_technology.xml')->update([
            'category' => 'tech',
        ]);

        DB::table('sources')->where('feed_url', 'https://rss.itmedia.co.jp/rss/2.0/ait_news.xml')->update([
            'category' => 'dev',
        ]);

        DB::table('sources')->where('feed_url', 'https://rss.itmedia.co.jp/rss/2.0/pcuser.xml')->update([
            'category' => 'tech',
        ]);

        DB::table('sources')->where('feed_url', 'https://rss.itmedia.co.jp/rss/2.0/mn_robot.xml')->update([
            'category' => 'ai',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('sources', 'category')) {
            Schema::table('sources', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
