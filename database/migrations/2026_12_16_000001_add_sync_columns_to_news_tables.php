<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('news_activities')) {
            Schema::table('news_activities', function (Blueprint $table) {
                if (!Schema::hasColumn('news_activities', 'sync_uuid')) {
                    $table->string('sync_uuid', 64)->nullable()->index()->after('event_id');
                }
                if (!Schema::hasColumn('news_activities', 'linked_site')) {
                    $table->string('linked_site', 50)->nullable()->after('sync_uuid');
                }
                if (!Schema::hasColumn('news_activities', 'linked_news_id')) {
                    $table->unsignedBigInteger('linked_news_id')->nullable()->after('linked_site');
                }
            });
        }

        if (Schema::hasTable('news_images')) {
            Schema::table('news_images', function (Blueprint $table) {
                if (!Schema::hasColumn('news_images', 'sync_media_uuid')) {
                    $table->string('sync_media_uuid', 64)->nullable()->index()->after('author');
                }
                if (!Schema::hasColumn('news_images', 'linked_media_id')) {
                    $table->unsignedBigInteger('linked_media_id')->nullable()->after('sync_media_uuid');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('news_activities')) {
            Schema::table('news_activities', function (Blueprint $table) {
                $table->dropColumn(['sync_uuid', 'linked_site', 'linked_news_id']);
            });
        }
        if (Schema::hasTable('news_images')) {
            Schema::table('news_images', function (Blueprint $table) {
                $table->dropColumn(['sync_media_uuid', 'linked_media_id']);
            });
        }
    }
};
