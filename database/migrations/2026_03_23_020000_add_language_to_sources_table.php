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
        if (! Schema::hasColumn('sources', 'language')) {
            Schema::table('sources', function (Blueprint $table) {
                $table->string('language', 10)->default('ja')->after('type');
            });
        }

        DB::table('sources')
            ->whereIn('feed_url', [
                'https://techcrunch.com/feed/',
                'https://www.theverge.com/rss/index.xml',
                'https://www.wired.com/feed/tag/ai/latest/rss',
                'http://feeds.venturebeat.com/VentureBeat',
                'https://feeds.arstechnica.com/arstechnica/index',
            ])
            ->update([
                'language' => 'en',
                'is_active' => false,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('sources', 'language')) {
            Schema::table('sources', function (Blueprint $table) {
                $table->dropColumn('language');
            });
        }
    }
};
