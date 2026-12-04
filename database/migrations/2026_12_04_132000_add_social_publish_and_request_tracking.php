<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade campos de publicación directa en redes sociales (Instagram / Facebook)
     * y seguimiento de solicitud de valoración post-evento.
     */
    public function up(): void
    {
        if (Schema::hasTable('event_reviews')) {
            Schema::table('event_reviews', function (Blueprint $table) {
                if (!Schema::hasColumn('event_reviews', 'published_to_instagram_at')) {
                    $table->timestamp('published_to_instagram_at')->nullable()->after('approved_at');
                }
                if (!Schema::hasColumn('event_reviews', 'instagram_media_id')) {
                    $table->string('instagram_media_id', 120)->nullable()->after('published_to_instagram_at');
                }
                if (!Schema::hasColumn('event_reviews', 'published_to_facebook_at')) {
                    $table->timestamp('published_to_facebook_at')->nullable()->after('instagram_media_id');
                }
                if (!Schema::hasColumn('event_reviews', 'facebook_post_id')) {
                    $table->string('facebook_post_id', 120)->nullable()->after('published_to_facebook_at');
                }
            });
        }

        if (Schema::hasTable('events') && !Schema::hasColumn('events', 'review_requested_at')) {
            Schema::table('events', function (Blueprint $table) {
                $table->timestamp('review_requested_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('event_reviews')) {
            Schema::table('event_reviews', function (Blueprint $table) {
                foreach (['published_to_instagram_at', 'instagram_media_id', 'published_to_facebook_at', 'facebook_post_id'] as $col) {
                    if (Schema::hasColumn('event_reviews', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('events') && Schema::hasColumn('events', 'review_requested_at')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('review_requested_at');
            });
        }
    }
};
