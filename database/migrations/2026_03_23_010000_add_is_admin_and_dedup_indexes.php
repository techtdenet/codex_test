<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('password');
            });
        }

        Schema::table('sources', function (Blueprint $table) {
            if (! Schema::hasIndex('sources', ['feed_url'], 'unique')) {
                $table->unique('feed_url');
            }
        });

        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasIndex('articles', ['url_hash'], 'unique')) {
                $table->unique('url_hash');
            }

            if (! Schema::hasIndex('articles', ['content_hash'], 'unique')) {
                $table->unique('content_hash');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasIndex('articles', ['content_hash'], 'unique')) {
                $table->dropUnique(['content_hash']);
            }

            if (Schema::hasIndex('articles', ['url_hash'], 'unique')) {
                $table->dropUnique(['url_hash']);
            }
        });

        Schema::table('sources', function (Blueprint $table) {
            if (Schema::hasIndex('sources', ['feed_url'], 'unique')) {
                $table->dropUnique(['feed_url']);
            }
        });

        if (Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_admin');
            });
        }
    }
};
