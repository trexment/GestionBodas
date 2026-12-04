<?php

namespace App\Livewire\Guest;

use App\Models\Event;
use App\Models\EventReview;
use App\Models\Setting;
use App\Services\AppNotificationService;
use App\Services\EvolutionWhatsAppService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Portal público para que clientes y novios dejen su valoración tras un evento,
 * con puente en 1 clic ("copiar y pegar") hacia Bodas.net y Google Reviews.
 */
class EventReviewForm extends Component
{
    use WithFileUploads;

    public ?string $token = null;
    public ?Event $event = null;
    public string $brandKey = 'nunez_and_son';

    // Campos del formulario
    public string $author_name = '';
    public string $author_email = '';
    public string $event_name = '';
    public string $event_location = '';
    public string $event_date = '';
    public int $rating = 5;
    public int $rating_music = 5;
    public int $rating_service = 5;
    public int $rating_setup = 5;
    public string $title = '';
    public string $comment = '';
    public $photo = null;
    public bool $allow_public_display = true;
    public bool $allow_social_share = true;

    // Estado tras el envío
    public bool $submitted = false;
    public ?int $savedReviewId = null;
    public string $savedComment = '';
    public int $savedRating = 5;

    /**
     * Inicializa el formulario público detectando el evento por token o marca por dominio/parámetro.
     */
    public function mount(?string $token = null): void
    {
        EventReview::ensureTableExists();
        $this->token = $token;

        if (!empty($token)) {
            if (in_array($token, ['nunez_and_son', 'javnx', 'mago_leugim'], true)) {
                $this->brandKey = $token;
                return;
            }

            $this->event = Event::findByTokenOrPrettySlug($token, ['client', 'reviews']);

            if (!$this->event) {
                abort(404, 'Enlace de valoración no encontrado o no válido.');
            }

            $this->brandKey = $this->event->brand_clean ?: Setting::getDetectedBrand();
            $this->author_name = (string) ($this->event->client?->name ?: $this->event->name);
            $this->author_email = (string) ($this->event->client?->email ?: '');
            $this->event_name = (string) ($this->event->name ?: '');
            $this->event_location = (string) ($this->event->location ?: '');
            $this->event_date = $this->event->event_date ? $this->event->event_date->format('Y-m-d') : '';

            // Si ya enviaron una reseña previa para este evento, mostrar estado enviado + puente Bodas.net/Google
            $existing = $this->event->reviews()->first();
            if ($existing) {
                $this->submitted = true;
                $this->savedReviewId = $existing->id;
                $this->savedComment = (string) $existing->comment;
                $this->savedRating = (int) $existing->rating;
                $this->author_name = (string) $existing->author_name;
            }
        } else {
            $requestedBrand = (string) request()->query('brand', '');
            $this->brandKey = in_array($requestedBrand, ['nunez_and_son', 'javnx', 'mago_leugim'], true)
                ? $requestedBrand
                : Setting::getDetectedBrand();
        }
    }

    /**
     * Establece la puntuación general (1..5 estrellas).
     */
    public function setRating(int $stars): void
    {
        $this->rating = max(1, min(5, $stars));
    }

    /**
     * Establece una puntuación de sub-apartado.
     */
    public function setSubRating(string $field, int $stars): void
    {
        if (in_array($field, ['rating_music', 'rating_service', 'rating_setup'], true)) {
            $this->{$field} = max(1, min(5, $stars));
        }
    }

    /**
     * Elimina la foto seleccionada antes de enviar.
     */
    public function removePhoto(): void
    {
        $this->photo = null;
    }

    /**
     * Registra la valoración del cliente y dispara las notificaciones internas correspondientes.
     */
    public function submitReview(): void
    {
        $this->validate([
            'author_name' => 'required|string|min:2|max:150',
            'author_email' => 'nullable|email|max:150',
            'event_name' => 'nullable|string|max:180',
            'event_location' => 'nullable|string|max:180',
            'event_date' => 'nullable|date',
            'rating' => 'required|integer|min:1|max:5',
            'rating_music' => 'nullable|integer|min:1|max:5',
            'rating_service' => 'nullable|integer|min:1|max:5',
            'rating_setup' => 'nullable|integer|min:1|max:5',
            'title' => 'nullable|string|max:180',
            'comment' => 'required|string|min:10|max:3000',
            'photo' => 'nullable|image|max:5120',
            'allow_public_display' => 'boolean',
            'allow_social_share' => 'boolean',
        ], [
            'author_name.required' => 'Por favor, indícanos vuestro nombre.',
            'comment.required' => 'Cuéntanos brevemente qué tal fue vuestra experiencia.',
            'comment.min' => 'Escribe al menos unas palabras (mínimo 10 caracteres).',
            'photo.image' => 'El archivo adjunto debe ser una fotografía válida (JPG, PNG o WebP).',
            'photo.max' => 'La fotografía no puede superar los 5 MB.',
        ]);

        EventReview::ensureTableExists();

        $photoPath = null;
        if ($this->photo) {
            $photoPath = $this->photo->store('reviews', 'public');
        }

        $reviewSettings = EventReview::getBrandReviewSettings($this->brandKey);
        $autoApprove = (bool) ($reviewSettings['auto_approve_five_stars'] ?? false)
            && $this->rating === 5
            && $this->allow_public_display;

        $review = EventReview::create([
            'event_id' => $this->event?->id,
            'brand' => $this->brandKey,
            'source' => 'direct',
            'author_name' => trim($this->author_name),
            'author_email' => trim($this->author_email) ?: null,
            'event_name' => trim($this->event_name) ?: ($this->event?->name ?: null),
            'event_type' => $this->event?->event_type ?: 'boda',
            'event_date' => $this->event_date ?: ($this->event?->event_date?->format('Y-m-d') ?: null),
            'event_location' => trim($this->event_location) ?: ($this->event?->location ?: null),
            'rating' => $this->rating,
            'rating_music' => $this->rating_music,
            'rating_service' => $this->rating_service,
            'rating_setup' => $this->rating_setup,
            'title' => trim($this->title) ?: null,
            'comment' => trim($this->comment),
            'photo_path' => $photoPath,
            'allow_public_display' => $this->allow_public_display,
            'allow_social_share' => $this->allow_social_share,
            'status' => $autoApprove ? 'approved' : 'pending',
            'approved_at' => $autoApprove ? now() : null,
            'submitted_ip' => request()->ip(),
        ]);

        $this->savedReviewId = $review->id;
        $this->savedComment = $review->comment;
        $this->savedRating = (int) $review->rating;
        $this->submitted = true;
        $this->photo = null;

        // Notificaciones a administradores (campanita, email y WhatsApp)
        $starsStr = str_repeat('⭐', $review->rating);
        $reviewsAdminUrl = url('/admin/reviews');
        $isPositive = $review->rating >= 4;

        try {
            AppNotificationService::push(
                $isPositive ? 'review_positive' : 'review_alert',
                $isPositive
                    ? "{$starsStr} Nueva valoración de {$review->author_name}"
                    : "⚠️ Feedback privado ({$review->rating}/5) de {$review->author_name}",
                mb_strimwidth($review->comment, 0, 140, '...'),
                $reviewsAdminUrl,
                $this->event?->id,
                $this->brandKey
            );
        } catch (\Throwable $e) {
        }

        try {
            AppNotificationService::sendAlertEmailToAdmins(
                $isPositive
                    ? "{$starsStr} Nueva valoración de {$review->author_name} ({$review->rating}/5)"
                    : "⚠️ Feedback recibido ({$review->rating}/5) - {$review->author_name}",
                $isPositive
                    ? "¡Habéis recibido una nueva valoración de cliente!"
                    : "Valoración privada recibida para revisión interna",
                [
                    'Cliente / Pareja' => $review->author_name,
                    'Evento' => $review->event_name ?: 'Sin evento asociado',
                    'Lugar / Finca' => $review->event_location ?: 'No indicado',
                    'Puntuación' => "{$review->rating}/5 {$starsStr}",
                    'Estado' => $autoApprove ? 'Publicada automáticamente en web' : 'Pendiente de aprobación en panel',
                    'Comentario' => $review->comment,
                ],
                $reviewsAdminUrl,
                'Gestionar y Publicar en Panel de Reseñas',
                $this->brandKey,
                $isPositive ? '#10b981' : '#e11d48'
            );
        } catch (\Throwable $e) {
        }

        try {
            $waMsg = ($isPositive ? "🌟 *NUEVA VALORACIÓN DE CLIENTE*\n\n" : "⚠️ *FEEDBACK PRIVADO RECIBIDO*\n\n")
                . "👤 *Cliente:* {$review->author_name}\n"
                . ($review->event_name ? "🎉 *Evento:* {$review->event_name}\n" : "")
                . "⭐ *Nota:* {$review->rating}/5 {$starsStr}\n\n"
                . "💬 *Comentario:*\n\"{$review->comment}\"\n\n"
                . "🔗 *Aprobar / Crear tarjeta redes:* {$reviewsAdminUrl}";
            EvolutionWhatsAppService::notifyAdmins($waMsg, $this->brandKey);
        } catch (\Throwable $e) {
        }
    }

    /**
     * Registra en BD que el cliente usó el puente de 1 clic hacia Bodas.net o Google Reviews.
     */
    public function trackExternalClick(string $platform): void
    {
        if (!$this->savedReviewId) {
            return;
        }
        $review = EventReview::find($this->savedReviewId);
        if (!$review) {
            return;
        }
        if ($platform === 'bodas_net') {
            $review->update(['clicked_bodas_net' => true]);
        } elseif ($platform === 'google') {
            $review->update(['clicked_google' => true]);
        }
    }

    public function render()
    {
        $brand = Setting::getBrandInfo($this->brandKey);
        $reviewSettings = EventReview::getBrandReviewSettings($this->brandKey);

        return view('livewire.guest.event-review-form', [
            'brand' => $brand,
            'reviewSettings' => $reviewSettings,
        ])->layout('components.layouts.wide-guest');
    }
}
