<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modelo que representa una valoración o reseña de cliente para un evento o importada de plataformas externas.
 */
class EventReview extends Model
{
    use HasFactory;

    protected $table = 'event_reviews';

    protected $fillable = [
        'event_id',
        'brand',
        'source',
        'author_name',
        'author_email',
        'event_name',
        'event_type',
        'event_date',
        'event_location',
        'rating',
        'rating_music',
        'rating_service',
        'rating_setup',
        'title',
        'comment',
        'photo_path',
        'allow_public_display',
        'allow_social_share',
        'status',
        'is_featured',
        'external_url',
        'admin_reply',
        'admin_replied_at',
        'clicked_bodas_net',
        'clicked_google',
        'submitted_ip',
        'approved_at',
        'published_to_instagram_at',
        'instagram_media_id',
        'published_to_facebook_at',
        'facebook_post_id',
    ];

    protected $casts = [
        'event_date' => 'date',
        'rating' => 'integer',
        'rating_music' => 'integer',
        'rating_service' => 'integer',
        'rating_setup' => 'integer',
        'allow_public_display' => 'boolean',
        'allow_social_share' => 'boolean',
        'is_featured' => 'boolean',
        'clicked_bodas_net' => 'boolean',
        'clicked_google' => 'boolean',
        'admin_replied_at' => 'datetime',
        'approved_at' => 'datetime',
        'published_to_instagram_at' => 'datetime',
        'published_to_facebook_at' => 'datetime',
    ];

    public const SOURCES = [
        'direct' => [
            'label' => 'Cliente Verificado',
            'short_label' => 'Verificado',
            'icon' => '⭐',
            'badge_class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800',
        ],
        'bodas_net' => [
            'label' => 'Bodas.net',
            'short_label' => 'Bodas.net',
            'icon' => '💍',
            'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
        ],
        'google' => [
            'label' => 'Google Reviews',
            'short_label' => 'Google',
            'icon' => '🔍',
            'badge_class' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
        ],
        'instagram' => [
            'label' => 'Instagram',
            'short_label' => 'Instagram',
            'icon' => '📸',
            'badge_class' => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200 dark:bg-fuchsia-950/60 dark:text-fuchsia-300 dark:border-fuchsia-800',
        ],
        'whatsapp' => [
            'label' => 'WhatsApp',
            'short_label' => 'WhatsApp',
            'icon' => '💬',
            'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        ],
    ];

    protected static bool $tableChecked = false;

    /**
     * Garantiza en tiempo de ejecución que la tabla event_reviews exista (evita caídas si falta migrar).
     */
    public static function ensureTableExists(): void
    {
        if (static::$tableChecked) {
            return;
        }
        static::$tableChecked = true;

        try {
            if (!Schema::hasTable('event_reviews')) {
                Schema::create('event_reviews', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
                    $table->string('brand', 40)->default('nunez_and_son')->index();
                    $table->string('source', 30)->default('direct')->index();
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
                    $table->string('status', 20)->default('pending')->index();
                    $table->boolean('is_featured')->default(false)->index();
                    $table->string('external_url', 500)->nullable();
                    $table->text('admin_reply')->nullable();
                    $table->timestamp('admin_replied_at')->nullable();
                    $table->boolean('clicked_bodas_net')->default(false);
                    $table->boolean('clicked_google')->default(false);
                    $table->string('submitted_ip', 64)->nullable();
                    $table->timestamp('approved_at')->nullable();
                    $table->timestamp('published_to_instagram_at')->nullable();
                    $table->string('instagram_media_id', 120)->nullable();
                    $table->timestamp('published_to_facebook_at')->nullable();
                    $table->string('facebook_post_id', 120)->nullable();
                    $table->timestamps();
                });
            } else {
                // Asegurar columnas de publicación en redes sociales si la tabla ya existía
                if (!Schema::hasColumn('event_reviews', 'published_to_instagram_at')) {
                    Schema::table('event_reviews', function (Blueprint $table) {
                        $table->timestamp('published_to_instagram_at')->nullable()->after('approved_at');
                        $table->string('instagram_media_id', 120)->nullable()->after('published_to_instagram_at');
                        $table->timestamp('published_to_facebook_at')->nullable()->after('instagram_media_id');
                        $table->string('facebook_post_id', 120)->nullable()->after('published_to_facebook_at');
                    });
                }
            }

            if (Schema::hasTable('events') && !Schema::hasColumn('events', 'review_requested_at')) {
                Schema::table('events', function (Blueprint $table) {
                    $table->timestamp('review_requested_at')->nullable();
                });
            }
        } catch (\Throwable $e) {
            // Tolerar errores de permisos en caliente
        }
    }

    /**
     * Evento asociado a esta reseña (si aplica).
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Scope de reseñas publicadas y visibles públicamente en la web.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'approved')
            ->where('allow_public_display', true);
    }

    /**
     * Scope filtrado por marca comercial.
     */
    public function scopeForBrand($query, ?string $brand)
    {
        if (!empty($brand) && $brand !== 'all') {
            return $query->where('brand', $brand);
        }
        return $query;
    }

    /**
     * Información del origen/fuente de la reseña.
     */
    public function getSourceInfoAttribute(): array
    {
        return self::SOURCES[$this->source] ?? self::SOURCES['direct'];
    }

    /**
     * URL pública de la foto adjunta (si existe).
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (empty($this->photo_path)) {
            return null;
        }
        if (str_starts_with($this->photo_path, 'http://') || str_starts_with($this->photo_path, 'https://')) {
            return $this->photo_path;
        }
        $clean = ltrim($this->photo_path, '/');
        return url('/storage/' . $clean);
    }

    /**
     * Etiqueta legible del estado.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'Publicada',
            'hidden' => 'Oculta / Privada',
            default => 'Pendiente',
        };
    }

    /**
     * Clases CSS del badge de estado.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800',
            'hidden' => 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
            default => 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800',
        };
    }

    /**
     * Iniciales del autor para avatar por defecto.
     */
    public function getAuthorInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->author_name));
        $parts = array_values(array_filter($parts, fn ($w) => mb_strtolower($w) !== 'y' && $w !== '&'));
        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return mb_strtoupper(mb_substr((string) $this->author_name, 0, 2) ?: 'CL');
    }

    /**
     * Configuración de enlaces externos de reseñas (Bodas.net, Google, Instagram) por marca.
     */
    public static function getBrandReviewSettings(?string $brandKey = null): array
    {
        $brandKey = $brandKey ?: Setting::getDetectedBrand();
        $prefix = 'reviews_' . $brandKey . '_';

        return [
            'brand' => $brandKey,
            'bodas_net_url' => trim((string) Setting::get($prefix . 'bodas_net_url', '')),
            'bodas_net_profile_url' => trim((string) Setting::get($prefix . 'bodas_net_profile_url', '')),
            'google_review_url' => trim((string) Setting::get($prefix . 'google_review_url', '')),
            'instagram_handle' => trim((string) Setting::get($prefix . 'instagram_handle', $brandKey === 'javnx' ? '@javnxdj' : ($brandKey === 'mago_leugim' ? '@magoleugim' : '@nunezandson'))),
            'auto_approve_five_stars' => Setting::get($prefix . 'auto_approve_five_stars', '0') === '1',
            'default_hashtags' => trim((string) Setting::get(
                $prefix . 'default_hashtags',
                $brandKey === 'javnx'
                    ? '#JAVNXDJ #DJEventos #BodasEspaña #FiestaInolvidable #ReseñaClientes'
                    : ($brandKey === 'mago_leugim'
                        ? '#MagoLeugim #MagiaParaBodas #Ilusionismo #EventosMagicos'
                        : '#NunezAndSon #DJBodas #SonorizacionBodas #BodasLaRioja #NoviosFelices')
            )),
        ];
    }

    /**
     * Devuelve el resumen estadístico (media, total y distribución) de reseñas publicadas de una marca.
     */
    public static function getPublishedStats(?string $brandKey = null): array
    {
        self::ensureTableExists();
        $query = self::published()->forBrand($brandKey);
        $all = $query->get(['rating', 'source']);
        $total = $all->count();
        $avg = $total > 0 ? round($all->avg('rating'), 2) : 0.0;

        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($all as $item) {
            $r = max(1, min(5, (int) $item->rating));
            $distribution[$r]++;
        }

        return [
            'total' => $total,
            'average' => $avg,
            'average_formatted' => $total > 0 ? number_format($avg, 1, ',', '.') : '5,0',
            'distribution' => $distribution,
        ];
    }
}
