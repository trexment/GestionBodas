<?php

namespace App\Livewire\Admin;

use App\Models\Event;
use App\Models\EventReview;
use App\Models\Setting;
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

    // Pestaña activa: 'reviews' | 'settings' | 'widget'
    public string $activeTab = 'reviews';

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

    // Configuración de enlaces externos por marca (Bodas.net, Google, Instagram)
    public string $settingsBrand = 'nunez_and_son';
    public string $cfg_bodas_net_url = '';
    public string $cfg_bodas_net_profile_url = '';
    public string $cfg_google_review_url = '';
    public string $cfg_instagram_handle = '';
    public string $cfg_default_hashtags = '';
    public bool $cfg_auto_approve_five_stars = false;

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
        $this->loadBrandSettings($detected);
    }

    public function setActiveTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['reviews', 'settings', 'widget'], true) ? $tab : 'reviews';
    }

    public function loadBrandSettings(string $brandKey): void
    {
        $this->settingsBrand = $brandKey;
        $cfg = EventReview::getBrandReviewSettings($brandKey);
        $this->cfg_bodas_net_url = $cfg['bodas_net_url'];
        $this->cfg_bodas_net_profile_url = $cfg['bodas_net_profile_url'];
        $this->cfg_google_review_url = $cfg['google_review_url'];
        $this->cfg_instagram_handle = $cfg['instagram_handle'];
        $this->cfg_default_hashtags = $cfg['default_hashtags'];
        $this->cfg_auto_approve_five_stars = (bool) $cfg['auto_approve_five_stars'];
    }

    public function saveBrandSettings(): void
    {
        $this->validate([
            'cfg_bodas_net_url' => 'nullable|url|max:500',
            'cfg_bodas_net_profile_url' => 'nullable|url|max:500',
            'cfg_google_review_url' => 'nullable|url|max:500',
            'cfg_instagram_handle' => 'nullable|string|max:80',
            'cfg_default_hashtags' => 'nullable|string|max:400',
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

        $this->dispatch('notify', message: '✅ Enlaces de Bodas.net, Google y redes guardados correctamente.');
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

        $this->socialReviewData = [
            'id' => $review->id,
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
        ];

        $this->showSocialModal = true;
    }

    public function closeSocialCardModal(): void
    {
        $this->showSocialModal = false;
        $this->socialReviewData = null;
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

        return view('livewire.admin.review-manager', [
            'reviews' => $filtered->values(),
            'counts' => $counts,
            'avgRating' => $avgRating,
            'brands' => Setting::getAvailableBrands(),
            'sources' => EventReview::SOURCES,
            'recentEvents' => $recentEvents,
            'widgetIframeUrl' => url('/widget/reviews?brand=' . urlencode($this->widgetBrand) . '&theme=' . urlencode($this->widgetTheme) . '&limit=' . $this->widgetLimit),
            'widgetScriptUrl' => url('/widget/reviews.js'),
            'publicReviewsUrl' => url('/opiniones/' . $this->widgetBrand),
            'publicFormUrl' => url('/valorar/' . $this->widgetBrand),
        ])->layout('components.layouts.app', ['header' => 'Reseñas y Valoraciones']);
    }
}
