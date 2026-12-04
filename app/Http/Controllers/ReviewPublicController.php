<?php

namespace App\Http\Controllers;

use App\Models\EventReview;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Controlador público para exponer las reseñas aprobadas en la web corporativa externa
 * (API JSON con CORS, Widget embebible iframe/JS y Página Pública de Opiniones con SEO Schema.org).
 */
class ReviewPublicController extends Controller
{
    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept, Origin',
        ];
    }

    private function resolveBrand(?string $brand = null): string
    {
        $clean = trim(strtolower((string) $brand));
        if (in_array($clean, ['nunez_and_son', 'javnx', 'mago_leugim'], true)) {
            return $clean;
        }
        if (in_array($clean, ['nunez', 'nunezandson'], true)) {
            return 'nunez_and_son';
        }
        return Setting::getDetectedBrand();
    }

    /**
     * Endpoint JSON público (con CORS abierto) para consumir reseñas desde cualquier web.
     * GET /api/reviews?brand=nunez_and_son&limit=12
     */
    public function apiIndex(Request $request): JsonResponse
    {
        EventReview::ensureTableExists();
        $brandKey = $this->resolveBrand($request->query('brand'));
        $limit = max(1, min(50, (int) $request->query('limit', 12)));

        $stats = EventReview::getPublishedStats($brandKey);
        $brandInfo = Setting::getBrandInfo($brandKey);
        $brandCfg = EventReview::getBrandReviewSettings($brandKey);

        $reviews = EventReview::published()
            ->forBrand($brandKey)
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function (EventReview $r) {
                $src = $r->source_info;
                return [
                    'id' => $r->id,
                    'author_name' => $r->author_name,
                    'author_initials' => $r->author_initials,
                    'rating' => (int) $r->rating,
                    'title' => $r->title,
                    'comment' => $r->comment,
                    'event_name' => $r->event_name,
                    'event_location' => $r->event_location,
                    'event_date' => $r->event_date?->format('d/m/Y'),
                    'photo_url' => $r->photo_url,
                    'source' => $r->source,
                    'source_label' => $src['label'] ?? 'Verificado',
                    'source_icon' => $src['icon'] ?? '⭐',
                    'external_url' => $r->external_url,
                    'is_featured' => (bool) $r->is_featured,
                    'admin_reply' => $r->admin_reply,
                    'created_at' => $r->created_at?->toIso8601String(),
                ];
            })
            ->values();

        return response()->json([
            'brand' => [
                'key' => $brandKey,
                'name' => $brandInfo['name'] ?? 'Núñez and Son',
                'subtitle' => $brandInfo['subtitle'] ?? '',
                'bodas_net_profile_url' => $brandCfg['bodas_net_profile_url'] ?: $brandCfg['bodas_net_url'],
                'google_review_url' => $brandCfg['google_review_url'],
                'review_form_url' => url('/valorar/' . $brandKey),
            ],
            'stats' => $stats,
            'reviews' => $reviews,
        ], 200, $this->corsHeaders());
    }

    /**
     * Vista HTML embebible para <iframe> en la web corporativa.
     * GET /widget/reviews?brand=nunez_and_son&theme=dark&limit=9
     */
    public function widget(Request $request)
    {
        EventReview::ensureTableExists();
        $brandKey = $this->resolveBrand($request->query('brand'));
        $theme = $request->query('theme') === 'light' ? 'light' : 'dark';
        $limit = max(1, min(30, (int) $request->query('limit', 9)));

        $stats = EventReview::getPublishedStats($brandKey);
        $brandInfo = Setting::getBrandInfo($brandKey);
        $brandCfg = EventReview::getBrandReviewSettings($brandKey);

        $reviews = EventReview::published()
            ->forBrand($brandKey)
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return response()
            ->view('reviews.widget', [
                'brandKey' => $brandKey,
                'brand' => $brandInfo,
                'brandCfg' => $brandCfg,
                'stats' => $stats,
                'reviews' => $reviews,
                'theme' => $theme,
            ])
            ->header('X-Frame-Options', 'ALLOWALL');
    }

    /**
     * Script JS embebible de 1 sola línea que monta el iframe auto-ajustable e inyecta JSON-LD SEO en la web externa.
     * GET /widget/reviews.js
     */
    public function widgetScript(): Response
    {
        $baseUrl = rtrim(url('/'), '/');

        $js = <<<JS
(function () {
    var container = document.getElementById('ns-reviews-widget');
    if (!container) return;

    var brand = container.getAttribute('data-brand') || 'nunez_and_son';
    var theme = container.getAttribute('data-theme') || 'dark';
    var limit = container.getAttribute('data-limit') || '9';

    var iframe = document.createElement('iframe');
    iframe.src = '{$baseUrl}/widget/reviews?brand=' + encodeURIComponent(brand) + '&theme=' + encodeURIComponent(theme) + '&limit=' + encodeURIComponent(limit);
    iframe.style.width = '100%';
    iframe.style.minHeight = '420px';
    iframe.style.border = '0';
    iframe.style.borderRadius = '20px';
    iframe.style.overflow = 'hidden';
    iframe.setAttribute('loading', 'lazy');
    iframe.setAttribute('title', 'Opiniones verificadas de clientes');
    container.innerHTML = '';
    container.appendChild(iframe);

    window.addEventListener('message', function (event) {
        if (event.data && event.data.type === 'ns-reviews-resize' && event.data.height) {
            iframe.style.height = (parseInt(event.data.height, 10) + 16) + 'px';
        }
    });

    // Inyectar JSON-LD AggregateRating para SEO (estrellas en Google)
    fetch('{$baseUrl}/api/reviews?brand=' + encodeURIComponent(brand) + '&limit=5')
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (payload) {
            if (!payload || !payload.stats || payload.stats.total < 1) return;
            var ld = {
                '@context': 'https://schema.org',
                '@type': 'LocalBusiness',
                'name': payload.brand.name,
                'aggregateRating': {
                    '@type': 'AggregateRating',
                    'ratingValue': String(payload.stats.average),
                    'reviewCount': String(payload.stats.total),
                    'bestRating': '5',
                    'worstRating': '1'
                }
            };
            var script = document.createElement('script');
            script.type = 'application/ld+json';
            script.text = JSON.stringify(ld);
            document.head.appendChild(script);
        })
        .catch(function () {});
})();
JS;

        return response($js, 200, array_merge($this->corsHeaders(), [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => 'public, max-age=300',
        ]));
    }

    /**
     * Página pública dedicada de opiniones verificadas para enlazar desde redes, web o WhatsApp.
     * GET /opiniones/{brand?}
     */
    public function publicPage(?string $brand = null)
    {
        EventReview::ensureTableExists();
        $brandKey = $this->resolveBrand($brand);
        $stats = EventReview::getPublishedStats($brandKey);
        $brandInfo = Setting::getBrandInfo($brandKey);
        $brandCfg = EventReview::getBrandReviewSettings($brandKey);

        $reviews = EventReview::published()
            ->forBrand($brandKey)
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->get();

        return view('reviews.public-page', [
            'brandKey' => $brandKey,
            'brand' => $brandInfo,
            'brandCfg' => $brandCfg,
            'stats' => $stats,
            'reviews' => $reviews,
        ]);
    }
}
