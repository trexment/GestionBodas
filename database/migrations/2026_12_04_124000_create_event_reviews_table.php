<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla de valoraciones y reseñas de clientes (propias, Bodas.net, Google y redes).
     */
    public function up(): void
    {
        if (!Schema::hasTable('event_reviews')) {
            Schema::create('event_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
                $table->string('brand', 40)->default('nunez_and_son')->index();
                $table->string('source', 30)->default('direct')->index(); // direct, bodas_net, google, instagram, whatsapp
                $table->string('author_name', 150);
                $table->string('author_email', 150)->nullable();
                $table->string('event_name', 180)->nullable();
                $table->string('event_type', 60)->nullable();
                $table->date('event_date')->nullable();
                $table->string('event_location', 180)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->unsignedTinyInteger('rating_music')->nullable();
                $table->unsignedTinyInteger('rating_service')->nullable();
                $table->unsignedTinyInteger('rating_setup')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('comment');
                $table->string('photo_path', 255)->nullable();
                $table->boolean('allow_public_display')->default(true);
                $table->boolean('allow_social_share')->default(true);
                $table->string('status', 20)->default('pending')->index(); // pending, approved, hidden
                $table->boolean('is_featured')->default(false)->index();
                $table->string('external_url', 500)->nullable();
                $table->text('admin_reply')->nullable();
                $table->timestamp('admin_replied_at')->nullable();
                $table->boolean('clicked_bodas_net')->default(false);
                $table->boolean('clicked_google')->default(false);
                $table->string('submitted_ip', 64)->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Elimina la tabla de valoraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_reviews');
    }
};
