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
     * Script inteligente que sincroniza directamente las secciones nativas de testimonios
     * de nunezandson.com (#testimonios) y javnxdj.com (#opiniones) manteniendo el diseño original
     * de cada web y añadiendo SEO Schema.org + botón de dejar opinión / Bodas.net.
     * GET /widget/native-sync.js?brand=nunez_and_son|javnx
     */
    public function nativeSyncScript(Request $request): Response
    {
        $brandKey = $this->resolveBrand($request->query('brand'));
        $baseUrl = rtrim(url('/'), '/');

        $js = <<<JS
(function () {
    var brand = '{$brandKey}';
    var apiBase = '{$baseUrl}';

    function esc(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function starsHtml(rating) {
        var n = Math.max(1, Math.min(5, parseInt(rating, 10) || 5));
        return '★'.repeat(n) + '☆'.repeat(5 - n);
    }

    function injectSchema(payload) {
        if (!payload || !payload.stats || payload.stats.total < 1) return;
        try {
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
            var s = document.createElement('script');
            s.type = 'application/ld+json';
            s.text = JSON.stringify(ld);
            document.head.appendChild(s);
        } catch (e) {}
    }

    function buildActionBar(payload, styleMode) {
        var reviewUrl = payload.brand.review_form_url || (apiBase + '/valorar/' + brand);
        var bodasUrl = payload.brand.bodas_net_profile_url || '';
        var googleUrl = payload.brand.google_review_url || '';
        var allReviewsUrl = apiBase + '/opiniones/' + brand;

        var wrap = document.createElement('div');
        wrap.className = 'ns-reviews-cta-bar';
        wrap.style.cssText = 'margin-top:32px;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:12px;';

        var btnStyleBase = 'display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s ease;letter-spacing:.02em;';

        var html = '<a href="' + esc(reviewUrl) + '" target="_blank" rel="noopener noreferrer" style="' + btnStyleBase + 'background:linear-gradient(135deg,#d4af37,#f59e0b);color:#09090b;box-shadow:0 8px 24px rgba(212,175,55,.25);">⭐ ¿Ya celebraste tu evento? Déjanos tu opinión</a>';

        if (bodasUrl) {
            html += '<a href="' + esc(bodasUrl) + '" target="_blank" rel="noopener noreferrer" style="' + btnStyleBase + 'background:rgba(244,63,94,.12);color:#fda4af;border:1px solid rgba(244,63,94,.35);">💍 Opiniones en Bodas.net</a>';
        }
        if (googleUrl) {
            html += '<a href="' + esc(googleUrl) + '" target="_blank" rel="noopener noreferrer" style="' + btnStyleBase + 'background:rgba(59,130,246,.12);color:#93c5fd;border:1px solid rgba(59,130,246,.35);">🔍 Opiniones en Google</a>';
        }
        if (payload.stats && payload.stats.total > 6) {
            html += '<a href="' + esc(allReviewsUrl) + '" target="_blank" rel="noopener noreferrer" style="' + btnStyleBase + 'background:rgba(255,255,255,.06);color:#e2e8f0;border:1px solid rgba(255,255,255,.15);">Ver todas (' + payload.stats.total + ') →</a>';
        }

        wrap.innerHTML = html;
        return wrap;
    }

    function renderNunezAndSon(section, payload) {
        var grid = section.querySelector('.testimonios-grid');
        if (!grid) return;

        if (payload.reviews && payload.reviews.length > 0) {
            grid.innerHTML = payload.reviews.map(function (r) {
                var meta = [r.event_location, r.event_date].filter(Boolean).join(' · ') || 'Evento verificado';
                var avatarHtml = r.photo_url
                    ? '<img src="' + esc(r.photo_url) + '" alt="' + esc(r.author_name) + '" style="width:100%;height:100%;object-fit:cover;">'
                    : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#d4af37,#92400e);color:#09090b;font-weight:800;font-size:13px;">' + esc(r.author_initials) + '</div>';

                var replyHtml = r.admin_reply
                    ? '<div style="margin-top:12px;padding:10px 12px;border-left:2px solid #d4af37;background:rgba(255,255,255,.03);font-size:12px;color:#cbd5e1;border-radius:0 8px 8px 0;"><strong style="color:#d4af37;display:block;margin-bottom:2px;">Respuesta del equipo:</strong>' + esc(r.admin_reply) + '</div>'
                    : '';

                return '<div class="testimonio">'
                    + '<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px;">'
                    + '<span style="color:#f59e0b;font-size:15px;letter-spacing:2px;">' + starsHtml(r.rating) + '</span>'
                    + '<span style="font-size:11px;padding:3px 10px;border-radius:999px;background:rgba(212,175,55,.12);color:#e5c76b;border:1px solid rgba(212,175,55,.28);font-weight:600;">' + esc(r.source_icon + ' ' + r.source_label) + '</span>'
                    + '</div>'
                    + (r.title ? '<div style="font-weight:700;color:#fff;margin-bottom:6px;font-size:15px;">“' + esc(r.title) + '”</div>' : '')
                    + '<p class="testimonio-texto">' + esc(r.comment) + '</p>'
                    + replyHtml
                    + '<div class="testimonio-autor" style="margin-top:16px;">'
                    + '<div class="testimonio-avatar">' + avatarHtml + '</div>'
                    + '<div>'
                    + '<div class="testimonio-nombre">' + esc(r.author_name) + '</div>'
                    + '<div class="testimonio-evento">' + esc(meta) + '</div>'
                    + '</div></div></div>';
            }).join('');
        }

        if (!section.querySelector('.ns-reviews-cta-bar')) {
            section.appendChild(buildActionBar(payload, 'nunez'));
        }
    }

    function renderJavnx(section, payload) {
        var grid = section.querySelector('.grid');
        if (!grid) return;

        if (payload.reviews && payload.reviews.length > 0) {
            grid.innerHTML = payload.reviews.map(function (r) {
                var meta = [r.event_location, r.event_date].filter(Boolean).join(' · ') || 'Evento verificado';
                var avatarHtml = r.photo_url
                    ? '<img src="' + esc(r.photo_url) + '" alt="' + esc(r.author_name) + '" class="w-10 h-10 rounded-full object-cover border border-amber-400/40">'
                    : '<div class="w-10 h-10 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs">' + esc(r.author_initials) + '</div>';

                var replyHtml = r.admin_reply
                    ? '<div class="text-[11px] text-gray-300 bg-white/5 border-l-2 border-amber-400 px-3 py-2 rounded-r-lg"><strong class="text-amber-400 block">JAVNX DJ respondió:</strong>' + esc(r.admin_reply) + '</div>'
                    : '';

                return '<div class="p-8 rounded-3xl bg-zinc-950 border border-amber-500/30 space-y-4 relative shadow-xl">'
                    + '<div class="flex justify-between items-center gap-2">'
                    + '<div class="text-amber-400 text-sm tracking-widest">' + starsHtml(r.rating) + '</div>'
                    + '<span class="text-[10px] bg-amber-500/10 text-amber-300 border border-amber-500/30 px-2.5 py-1 rounded-full font-bold">' + esc(r.source_icon + ' ' + r.source_label) + '</span>'
                    + '</div>'
                    + (r.title ? '<h3 class="text-sm font-bold text-white">“' + esc(r.title) + '”</h3>' : '')
                    + '<p class="text-gray-200 text-xs italic leading-relaxed font-light">"' + esc(r.comment) + '"</p>'
                    + replyHtml
                    + '<div class="pt-4 border-t border-white/10 flex items-center gap-3">'
                    + avatarHtml
                    + '<div><div class="text-xs font-bold text-white">' + esc(r.author_name) + '</div>'
                    + '<div class="text-[10px] text-gray-400">' + esc(meta) + '</div></div>'
                    + '</div></div>';
            }).join('');
        }

        if (!section.querySelector('.ns-reviews-cta-bar')) {
            section.appendChild(buildActionBar(payload, 'javnx'));
        }
    }

    function run() {
        fetch(apiBase + '/api/reviews?brand=' + encodeURIComponent(brand) + '&limit=6')
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (payload) {
                if (!payload || !payload.brand) return;
                injectSchema(payload);

                var nunezSec = document.getElementById('testimonios');
                var javnxSec = document.getElementById('opiniones');

                if (nunezSec && brand === 'nunez_and_son') {
                    renderNunezAndSon(nunezSec, payload);
                } else if (javnxSec) {
                    renderJavnx(javnxSec, payload);
                } else if (nunezSec) {
                    renderNunezAndSon(nunezSec, payload);
                }
            })
            .catch(function () {});
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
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
