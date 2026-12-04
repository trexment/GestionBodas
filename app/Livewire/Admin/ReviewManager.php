<?php

namespace App\Livewire\Admin;

use App\Models\Event;
use App\Models\EventReview;
use App\Models\Setting;
use App\Services\EvolutionWhatsAppService;
use App\Services\SocialPublishService;
use App\Services\WhatsAppTemplateService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Panel administrativo integral para gestionar valoraciones de clientes,
 * moderar publicaciones, importar reseñas de Bodas.net/Google, configurar el widget web
 * y generar tarjetas gráficas para redes sociales.
 */
class ReviewManager extends Component
{
    use WithFileUploads;

    // Pestaña activa: 'reviews' | 'request' | 'settings' | 'widget'
    public string $activeTab = 'reviews';

    // Envío rápido a clientes antiguos (que no estén creados como evento en el CRM)
    public string $quick_client_name = '';
    public string $quick_client_phone = '';
    public string $quick_brand = 'nunez_and_son';
    public string $whatsapp_sender = ''; // cuenta de WhatsApp opcional (auto si vacío)

    // Filtros de listado
    public string $statusFilter = 'all'; // all, pending, approved, hidden
    public string $brandFilter = 'all'; // all, nunez_and_son, javnx, mago_leugim
    public string $sourceFilter = 'all'; // all, direct, bodas_net, google, instagram, whatsapp
    public string $search = '';

    // Modal Crear / Editar Reseña (ideal para añadir reseñas de Bodas.net / Google)
    public bool $showFormModal = false;
    public ?int $editingReviewId = null;
    public ?int $form_event_id = null;
    public string $form_brand = 'nunez_and_son';
    public string $form_source = 'bodas_net';
    public string $form_author_name = '';
    public string $form_event_name = '';
    public string $form_event_date = '';
    public string $form_event_location = '';
    public int $form_rating = 5;
    public string $form_title = '';
    public string $form_comment = '';
    public string $form_external_url = '';
    public string $form_status = 'approved';
    public bool $form_is_featured = false;
    public $form_photo = null;
    public ?string $existing_photo_url = null;

    // Modal Respuesta Oficial de la Empresa
    public bool $showReplyModal = false;
    public ?int $replyingReviewId = null;
    public string $reply_text = '';

    // Modal Estudio de Tarjeta para Redes Sociales (Instagram Story / Post)
    public bool $showSocialModal = false;
    public ?array $socialReviewData = null;

    // Configuración de enlaces externos por marca (Bodas.net, Google, Instagram, Meta Graph API)
    public string $settingsBrand = 'nunez_and_son';
    public string $cfg_bodas_net_url = '';
    public string $cfg_bodas_net_profile_url = '';
    public string $cfg_google_review_url = '';
    public string $cfg_instagram_handle = '';
    public string $cfg_default_hashtags = '';
    public bool $cfg_auto_approve_five_stars = false;
    public string $cfg_meta_page_id = '';
    public string $cfg_meta_instagram_id = '';
    public string $cfg_meta_access_token = '';
    public ?string $metaTestResult = null;
    public bool $metaTestOk = false;

    // Feedback al publicar en redes desde el Estudio de Tarjetas
    public ?string $socialPublishFeedback = null;
    public bool $socialPublishOk = false;

    // Opciones de previsualización del Widget embebible
    public string $widgetBrand = 'nunez_and_son';
    public string $widgetTheme = 'dark'; // dark | light
    public int $widgetLimit = 9;

    public function mount(): void
    {
        EventReview::ensureTableExists();
        $detected = Setting::getDetectedBrand();
        $this->settingsBrand = $detected;
        $this->widgetBrand = $detected;
        $this->form_brand = $detected;
        $this->quick_brand = $detected;
        $this->loadBrandSettings($detected);
    }

    public function setActiveTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['reviews', 'request', 'settings', 'widget'], true) ? $tab : 'reviews';
    }

    public function loadBrandSettings(string $brandKey): void
    {
        $this->settingsBrand = $brandKey;
        $this->metaTestResult = null;
        $cfg = EventReview::getBrandReviewSettings($brandKey);
        $this->cfg_bodas_net_url = $cfg['bodas_net_url'];
        $this->cfg_bodas_net_profile_url = $cfg['bodas_net_profile_url'];
        $this->cfg_google_review_url = $cfg['google_review_url'];
        $this->cfg_instagram_handle = $cfg['instagram_handle'];
        $this->cfg_default_hashtags = $cfg['default_hashtags'];
        $this->cfg_auto_approve_five_stars = (bool) $cfg['auto_approve_five_stars'];

        $meta = SocialPublishService::getMetaConfig($brandKey);
        $this->cfg_meta_page_id = $meta['page_id'];
        $this->cfg_meta_instagram_id = $meta['instagram_id'];
        $this->cfg_meta_access_token = $meta['access_token'];
    }

    public function saveBrandSettings(): void
    {
        $this->validate([
            'cfg_bodas_net_url' => 'nullable|url|max:500',
            'cfg_bodas_net_profile_url' => 'nullable|url|max:500',
            'cfg_google_review_url' => 'nullable|url|max:500',
            'cfg_instagram_handle' => 'nullable|string|max:80',
            'cfg_default_hashtags' => 'nullable|string|max:400',
            'cfg_meta_page_id' => 'nullable|string|max:120',
            'cfg_meta_instagram_id' => 'nullable|string|max:120',
            'cfg_meta_access_token' => 'nullable|string|max:1000',
        ], [
            'cfg_bodas_net_url.url' => 'Introduce una URL válida que empiece por https://...',
            'cfg_bodas_net_profile_url.url' => 'Introduce una URL válida que empiece por https://...',
            'cfg_google_review_url.url' => 'Introduce una URL válida que empiece por https://...',
        ]);

        $prefix = 'reviews_' . $this->settingsBrand . '_';
        Setting::set($prefix . 'bodas_net_url', trim($this->cfg_bodas_net_url));
        Setting::set($prefix . 'bodas_net_profile_url', trim($this->cfg_bodas_net_profile_url));
        Setting::set($prefix . 'google_review_url', trim($this->cfg_google_review_url));
        Setting::set($prefix . 'instagram_handle', trim($this->cfg_instagram_handle));
        Setting::set($prefix . 'default_hashtags', trim($this->cfg_default_hashtags));
        Setting::set($prefix . 'auto_approve_five_stars', $this->cfg_auto_approve_five_stars ? '1' : '0');

        SocialPublishService::saveMetaConfig(
            $this->settingsBrand,
            $this->cfg_meta_page_id,
            $this->cfg_meta_instagram_id,
            $this->cfg_meta_access_token
        );

        $this->dispatch('notify', message: '✅ Enlaces de Bodas.net, Google y conexión Meta guardados correctamente.');
    }

    public function testMetaConnection(): void
    {
        SocialPublishService::saveMetaConfig(
            $this->settingsBrand,
            $this->cfg_meta_page_id,
            $this->cfg_meta_instagram_id,
            $this->cfg_meta_access_token
        );

        $res = SocialPublishService::testConnection($this->settingsBrand);
        $this->metaTestOk = (bool) ($res['ok'] ?? false);
        $this->metaTestResult = (string) ($res['message'] ?? '');
    }

    /**
     * Envía directamente por WhatsApp la invitación para valorar un evento ya celebrado.
     */
    public function requestReviewForEvent(int $eventId): void
    {
        $event = Event::with('client')->find($eventId);
        if (!$event) {
            return;
        }

        $phone = $event->client?->phone ?: $event->partner_phone;
        if (empty($phone)) {
            $this->dispatch('notify', message: '⚠️ Este evento no tiene teléfono registrado. Puedes copiar el enlace y enviarlo manualmente.', type: 'error');
            return;
        }

        $msg = WhatsAppTemplateService::solicitarValoracion($event);
        $brandKey = $this->whatsapp_sender !== '' ? $this->whatsapp_sender : ($event->brand_clean ?: Setting::getDetectedBrand());

        if (EvolutionWhatsAppService::isEnabled()) {
            $sent = EvolutionWhatsAppService::sendTextMessage($phone, $msg, $brandKey, $event->id);
            if (!empty($sent['success'])) {
                $event->update(['review_requested_at' => now()]);
                $this->dispatch('notify', message: "🚀 Solicitud de valoración enviada por WhatsApp a {$event->name}.");
                return;
            }
            $errMsg = $sent['error'] ?? $sent['message'] ?? 'No se pudo enviar por pasarela.';
            $this->dispatch('notify', message: "⚠️ {$errMsg}", type: 'error');
            return;
        }

        $event->update(['review_requested_at' => now()]);
        $waUrl = WhatsAppTemplateService::getLink($phone, $msg);
        $this->dispatch('open-external-url', url: $waUrl);
        $this->dispatch('notify', message: "💬 Abriendo WhatsApp para pedir valoración a {$event->name}.");
    }

    /**
     * Envía por correo electrónico la invitación de valoración para un evento ya realizado.
     */
    public function sendReviewEmailForEvent(int $eventId): void
    {
        $event = Event::with('client')->find($eventId);
        if (!$event) {
            return;
        }

        $email = trim((string) ($event->client?->email ?: $event->client_contact_email ?: ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->dispatch('notify', message: '⚠️ Este cliente no tiene email válido registrado.', type: 'error');
            return;
        }

        $brandKey = $event->brand_clean ?: Setting::getDetectedBrand();
        $brandInfo = Setting::getBrandInfo($brandKey);
        $brandName = $brandInfo['name'] ?? 'Núñez and Son';
        $reviewUrl = $event->public_review_url;
        $clientName = $event->client?->name ?: $event->name;

        try {
            $subject = "⭐ ¿Qué tal fue vuestro evento? Tu opinión nos importa — {$brandName}";
            $html = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:24px;background:#0f172a;color:#f8fafc;border-radius:16px;">'
                . '<h2 style="color:#fbbf24;margin-top:0;">¡Hola ' . e($clientName) . '! 🥂✨</h2>'
                . '<p style="color:#cbd5e1;line-height:1.6;">Esperamos que disfrutaseis muchísimo de <strong>' . e($event->name) . '</strong>. Para todo el equipo de <strong>' . e($brandName) . '</strong> fue un auténtico placer acompañaros.</p>'
                . '<p style="color:#cbd5e1;line-height:1.6;">Si tienes <strong>1 minutito</strong>, nos haría muchísima ilusión que nos dejaras tu valoración y un breve comentario (incluso puedes subir una foto de recuerdo):</p>'
                . '<div style="text-align:center;margin:28px 0;">'
                . '<a href="' . e($reviewUrl) . '" target="_blank" style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#f97316);color:#09090b;font-weight:800;font-size:15px;padding:14px 28px;border-radius:12px;text-decoration:none;">⭐ Dejar mi Valoración →</a>'
                . '</div>'
                . '<p style="color:#94a3b8;font-size:12px;">Si el botón no funciona, copia este enlace en tu navegador:<br><a href="' . e($reviewUrl) . '" style="color:#fbbf24;">' . e($reviewUrl) . '</a></p>'
                . '<p style="color:#cbd5e1;margin-top:20px;">¡Mil gracias de corazón!<br><strong>' . e($brandName) . '</strong> 🎧💛</p>'
                . '</div>';

            \Illuminate\Support\Facades\Mail::html($html, function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            });

            $event->update(['review_requested_at' => now()]);
            $this->dispatch('notify', message: "📧 Correo de solicitud de valoración enviado a {$email}.");
        } catch (\Throwable $e) {
            $this->dispatch('notify', message: '⚠️ No se pudo enviar el correo: ' . $e->getMessage(), type: 'error');
        }
    }

    /**
     * Envía el enlace de valoración general por WhatsApp a cualquier cliente antiguo (aunque no esté en el CRM).
     */
    public function sendQuickReviewRequest(): void
    {
        $this->validate([
            'quick_client_name' => 'required|string|min:2|max:120',
            'quick_client_phone' => 'required|string|min:6|max:30',
            'quick_brand' => 'required|in:nunez_and_son,javnx,mago_leugim',
        ], [
            'quick_client_name.required' => 'Escribe el nombre del cliente o pareja.',
            'quick_client_phone.required' => 'Introduce su teléfono de WhatsApp.',
        ]);

        $brandInfo = Setting::getBrandInfo($this->quick_brand);
        $brandName = $brandInfo['name'] ?? 'Núñez and Son';
        $reviewUrl = url('/valorar/' . $this->quick_brand);
        $name = trim($this->quick_client_name);

        $msg = "¡Hola {$name}! 👋✨\n\n"
            . "Estamos renovando nuestra web con opiniones reales de los eventos que hemos hecho y nos encantaría contar con la vuestra.\n\n"
            . "Si tenéis *1 minutito*, podéis dejarnos vuestra valoración aquí (incluso podéis subir una foto de recuerdo):\n\n"
            . "⭐ {$reviewUrl}\n\n"
            . "¡Nos ayudáis un montón! Un abrazo enorme de parte de *{$brandName}* 🎧💛";

        $senderBrand = $this->whatsapp_sender !== '' ? $this->whatsapp_sender : $this->quick_brand;

        if (EvolutionWhatsAppService::isEnabled()) {
            $sent = EvolutionWhatsAppService::sendTextMessage($this->quick_client_phone, $msg, $senderBrand);
            if (!empty($sent['success'])) {
                $this->quick_client_name = '';
                $this->quick_client_phone = '';
                $this->dispatch('notify', message: "🚀 Enlace de valoración enviado por WhatsApp a {$name}.");
                return;
            }
            $errMsg = $sent['error'] ?? $sent['message'] ?? 'No se pudo enviar por pasarela.';
            $this->dispatch('notify', message: "⚠️ {$errMsg}", type: 'error');
            return;
        }

        $waUrl = WhatsAppTemplateService::getLink($this->quick_client_phone, $msg);
        $this->dispatch('open-external-url', url: $waUrl);
        $this->dispatch('notify', message: "💬 Abriendo WhatsApp para enviar el enlace a {$name}.");
    }

    /**
     * Marca manualmente como ya solicitada la valoración (o descartada temporalmente).
     */
    public function markReviewRequested(int $eventId): void
    {
        $event = Event::find($eventId);
        if ($event) {
            $event->update(['review_requested_at' => now()]);
            $this->dispatch('notify', message: '✅ Marcado como solicitud enviada.');
        }
    }

    public function approveReview(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        $review->update([
            'status' => 'approved',
            'allow_public_display' => true,
            'approved_at' => $review->approved_at ?: now(),
        ]);
        $this->dispatch('notify', message: '✅ Reseña publicada en la web y widget.');
    }

    public function hideReview(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        $review->update(['status' => 'hidden']);
        $this->dispatch('notify', message: '👁️ Reseña ocultada de la web pública.');
    }

    public function toggleFeatured(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        $newVal = !$review->is_featured;
        $review->update(['is_featured' => $newVal]);
        $this->dispatch('notify', message: $newVal ? '📌 Reseña fijada como destacada.' : 'Reseña quitada de destacadas.');
    }

    public function deleteReview(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        if ($review->photo_path && Storage::disk('public')->exists($review->photo_path)) {
            Storage::disk('public')->delete($review->photo_path);
        }
        $review->delete();
        $this->dispatch('notify', message: '🗑️ Reseña eliminada permanentemente.');
    }

    public function openCreateModal(string $defaultSource = 'bodas_net'): void
    {
        $this->resetValidation();
        $this->editingReviewId = null;
        $this->form_event_id = null;
        $this->form_brand = $this->brandFilter !== 'all' ? $this->brandFilter : Setting::getDetectedBrand();
        $this->form_source = $defaultSource;
        $this->form_author_name = '';
        $this->form_event_name = '';
        $this->form_event_date = '';
        $this->form_event_location = '';
        $this->form_rating = 5;
        $this->form_title = '';
        $this->form_comment = '';
        $this->form_external_url = '';
        $this->form_status = 'approved';
        $this->form_is_featured = false;
        $this->form_photo = null;
        $this->existing_photo_url = null;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        $this->resetValidation();
        $this->editingReviewId = $review->id;
        $this->form_event_id = $review->event_id;
        $this->form_brand = $review->brand ?: 'nunez_and_son';
        $this->form_source = $review->source ?: 'direct';
        $this->form_author_name = (string) $review->author_name;
        $this->form_event_name = (string) ($review->event_name ?? '');
        $this->form_event_date = $review->event_date ? $review->event_date->format('Y-m-d') : '';
        $this->form_event_location = (string) ($review->event_location ?? '');
        $this->form_rating = (int) $review->rating;
        $this->form_title = (string) ($review->title ?? '');
        $this->form_comment = (string) $review->comment;
        $this->form_external_url = (string) ($review->external_url ?? '');
        $this->form_status = (string) $review->status;
        $this->form_is_featured = (bool) $review->is_featured;
        $this->form_photo = null;
        $this->existing_photo_url = $review->photo_url;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->form_photo = null;
    }

    public function saveReview(): void
    {
        $this->validate([
            'form_brand' => 'required|in:nunez_and_son,javnx,mago_leugim',
            'form_source' => 'required|in:direct,bodas_net,google,instagram,whatsapp',
            'form_author_name' => 'required|string|min:2|max:150',
            'form_rating' => 'required|integer|min:1|max:5',
            'form_comment' => 'required|string|min:5|max:3000',
            'form_title' => 'nullable|string|max:180',
            'form_event_name' => 'nullable|string|max:180',
            'form_event_location' => 'nullable|string|max:180',
            'form_event_date' => 'nullable|date',
            'form_external_url' => 'nullable|url|max:500',
            'form_status' => 'required|in:pending,approved,hidden',
            'form_photo' => 'nullable|image|max:5120',
        ]);

        $data = [
            'event_id' => $this->form_event_id ?: null,
            'brand' => $this->form_brand,
            'source' => $this->form_source,
            'author_name' => trim($this->form_author_name),
            'event_name' => trim($this->form_event_name) ?: null,
            'event_date' => $this->form_event_date ?: null,
            'event_location' => trim($this->form_event_location) ?: null,
            'rating' => $this->form_rating,
            'title' => trim($this->form_title) ?: null,
            'comment' => trim($this->form_comment),
            'external_url' => trim($this->form_external_url) ?: null,
            'status' => $this->form_status,
            'is_featured' => $this->form_is_featured,
            'allow_public_display' => true,
            'allow_social_share' => true,
        ];

        if ($this->form_status === 'approved') {
            $data['approved_at'] = now();
        }

        if ($this->form_photo) {
            $data['photo_path'] = $this->form_photo->store('reviews', 'public');
        }

        if ($this->editingReviewId) {
            $review = EventReview::find($this->editingReviewId);
            if ($review) {
                $review->update($data);
            }
            $this->dispatch('notify', message: '✅ Reseña actualizada correctamente.');
        } else {
            EventReview::create($data);
            $this->dispatch('notify', message: '✅ Reseña añadida correctamente.');
        }

        $this->closeFormModal();
    }

    public function openReplyModal(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        $this->replyingReviewId = $review->id;
        $this->reply_text = (string) ($review->admin_reply ?? '');
        $this->showReplyModal = true;
    }

    public function saveReply(): void
    {
        if (!$this->replyingReviewId) {
            return;
        }
        $review = EventReview::find($this->replyingReviewId);
        if ($review) {
            $clean = trim($this->reply_text);
            $review->update([
                'admin_reply' => $clean !== '' ? $clean : null,
                'admin_replied_at' => $clean !== '' ? now() : null,
            ]);
        }
        $this->showReplyModal = false;
        $this->dispatch('notify', message: '💬 Respuesta pública guardada.');
    }

    public function openSocialCardModal(int $id): void
    {
        $review = EventReview::find($id);
        if (!$review) {
            return;
        }
        $brandInfo = Setting::getBrandInfo($review->brand);
        $brandCfg = EventReview::getBrandReviewSettings($review->brand);
        $sourceInfo = $review->source_info;

        $copyText = "⭐ " . str_repeat('★', $review->rating) . " ¡Gracias de corazón, {$review->author_name}!\n\n"
            . "“" . trim($review->comment) . "”\n\n"
            . ($review->event_location ? "📍 {$review->event_location}\n" : "")
            . ($review->event_date ? "📅 " . $review->event_date->format('d/m/Y') . "\n" : "")
            . "\n" . ($brandCfg['default_hashtags'] ?? '');

        $metaCfg = SocialPublishService::getMetaConfig($review->brand);
        $this->socialPublishFeedback = null;
        $this->socialPublishOk = false;

        $this->socialReviewData = [
            'id' => $review->id,
            'brand' => $review->brand,
            'author_name' => $review->author_name,
            'rating' => (int) $review->rating,
            'title' => (string) ($review->title ?? ''),
            'comment' => (string) $review->comment,
            'event_location' => (string) ($review->event_location ?? ''),
            'event_date' => $review->event_date ? $review->event_date->format('d/m/Y') : '',
            'photo_url' => $review->photo_url,
            'source_label' => ($sourceInfo['icon'] ?? '⭐') . ' ' . ($sourceInfo['label'] ?? 'Cliente Verificado'),
            'brand_name' => $brandInfo['name'] ?? 'Núñez and Son',
            'brand_subtitle' => $brandInfo['subtitle'] ?? 'DJ & Sonido',
            'brand_logo' => $brandInfo['logo_url'] ?? null,
            'instagram_handle' => $brandCfg['instagram_handle'] ?? '@nunezandson',
            'copy_text' => $copyText,
            'facebook_ready' => (bool) $metaCfg['facebook_ready'],
            'instagram_ready' => (bool) $metaCfg['instagram_ready'],
            'published_to_instagram_at' => $review->published_to_instagram_at?->format('d/m/Y H:i'),
            'published_to_facebook_at' => $review->published_to_facebook_at?->format('d/m/Y H:i'),
        ];

        $this->showSocialModal = true;
    }

    /**
     * Publica directamente la tarjeta generada en el Canvas a Facebook Page o Instagram Business (Meta Graph API).
     */
    public function publishSocialCard(int $reviewId, string $platform, string $dataUrl, string $caption, bool $asStory = false): void
    {
        $review = EventReview::find($reviewId);
        if (!$review) {
            $this->socialPublishOk = false;
            $this->socialPublishFeedback = 'Reseña no encontrada.';
            return;
        }

        $saved = SocialPublishService::saveCardImageFromDataUrl($dataUrl, $review->id);
        if (empty($saved['ok'])) {
            $this->socialPublishOk = false;
            $this->socialPublishFeedback = $saved['message'] ?? 'No se pudo preparar la imagen.';
            return;
        }

        if ($platform === 'facebook') {
            $res = SocialPublishService::publishToFacebook($review->brand, $saved['url'], $caption);
            if (!empty($res['ok'])) {
                $review->update([
                    'published_to_facebook_at' => now(),
                    'facebook_post_id' => $res['post_id'] ?? null,
                ]);
                if ($this->socialReviewData) {
                    $this->socialReviewData['published_to_facebook_at'] = now()->format('d/m/Y H:i');
                }
            }
        } elseif ($platform === 'instagram') {
            $res = SocialPublishService::publishToInstagram($review->brand, $saved['url'], $caption, $asStory);
            if (!empty($res['ok'])) {
                $review->update([
                    'published_to_instagram_at' => now(),
                    'instagram_media_id' => $res['media_id'] ?? null,
                ]);
                if ($this->socialReviewData) {
                    $this->socialReviewData['published_to_instagram_at'] = now()->format('d/m/Y H:i');
                }
            }
        } else {
            $res = ['ok' => false, 'message' => 'Plataforma no soportada.'];
        }

        $this->socialPublishOk = (bool) ($res['ok'] ?? false);
        $this->socialPublishFeedback = (string) ($res['message'] ?? '');

        if ($this->socialPublishOk) {
            $this->dispatch('notify', message: $this->socialPublishFeedback);
        }
    }

    public function closeSocialCardModal(): void
    {
        $this->showSocialModal = false;
        $this->socialReviewData = null;
        $this->socialPublishFeedback = null;
    }

    public function render()
    {
        EventReview::ensureTableExists();

        $all = EventReview::with('event')->orderByDesc('is_featured')->orderByDesc('created_at')->get();

        $counts = [
            'all' => $all->count(),
            'pending' => $all->where('status', 'pending')->count(),
            'approved' => $all->where('status', 'approved')->count(),
            'hidden' => $all->where('status', 'hidden')->count(),
            'bodas_clicks' => $all->where('clicked_bodas_net', true)->count(),
            'google_clicks' => $all->where('clicked_google', true)->count(),
        ];

        $approvedPool = $all->where('status', 'approved');
        $avgRating = $approvedPool->count() > 0 ? round($approvedPool->avg('rating'), 2) : ($all->count() > 0 ? round($all->avg('rating'), 2) : 0);

        $filtered = $all;
        if ($this->statusFilter !== 'all') {
            $filtered = $filtered->where('status', $this->statusFilter);
        }
        if ($this->brandFilter !== 'all') {
            $filtered = $filtered->where('brand', $this->brandFilter);
        }
        if ($this->sourceFilter !== 'all') {
            $filtered = $filtered->where('source', $this->sourceFilter);
        }
        if (!empty(trim($this->search))) {
            $q = mb_strtolower(trim($this->search));
            $filtered = $filtered->filter(function ($r) use ($q) {
                $haystack = mb_strtolower(implode(' ', array_filter([
                    $r->author_name,
                    $r->event_name,
                    $r->event_location,
                    $r->title,
                    $r->comment,
                    $r->admin_reply,
                ])));
                return str_contains($haystack, $q);
            });
        }

        $recentEvents = Event::orderByDesc('event_date')->limit(60)->get(['id', 'name', 'event_date', 'location', 'brand']);

        // TODOS los eventos realizados / completados (o cuya fecha ya pasó) que todavía NO tienen reseña
        $reviewedEventIds = $all->pluck('event_id')->filter()->unique()->values()->all();
        $eventsAwaitingReview = Event::with('client')
            ->where(function ($q) {
                $q->where('status', 'completed')
                  ->orWhere(function ($q2) {
                      $q2->whereNotNull('event_date')
                         ->whereDate('event_date', '<=', now()->toDateString())
                         ->whereNotIn('status', ['cancelled', 'rejected', 'no_response', 'on_hold', 'draft']);
                  });
            })
            ->when(!empty($reviewedEventIds), fn ($q) => $q->whereNotIn('id', $reviewedEventIds))
            ->orderByDesc('event_date')
            ->limit(50)
            ->get();

        return view('livewire.admin.review-manager', [
            'reviews' => $filtered->values(),
            'counts' => $counts,
            'avgRating' => $avgRating,
            'brands' => Setting::getAvailableBrands(),
            'sources' => EventReview::SOURCES,
            'recentEvents' => $recentEvents,
            'eventsAwaitingReview' => $eventsAwaitingReview,
            'gatewayActive' => EvolutionWhatsAppService::isEnabled(),
            'widgetIframeUrl' => url('/widget/reviews?brand=' . urlencode($this->widgetBrand) . '&theme=' . urlencode($this->widgetTheme) . '&limit=' . $this->widgetLimit),
            'widgetScriptUrl' => url('/widget/reviews.js'),
            'publicReviewsUrl' => url('/opiniones/' . $this->widgetBrand),
            'publicFormUrl' => url('/valorar/' . $this->widgetBrand),
        ])->layout('components.layouts.app', ['header' => 'Reseñas y Valoraciones']);
    }
}
