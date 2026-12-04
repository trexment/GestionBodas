<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Servicio de publicación directa en Facebook Pages e Instagram Business mediante Meta Graph API.
 */
class SocialPublishService
{
    public const GRAPH_VERSION = 'v21.0';

    /**
     * Obtiene la configuración de Meta (Facebook/Instagram) para una marca.
     */
    public static function getMetaConfig(?string $brandKey = null): array
    {
        $brandKey = $brandKey ?: Setting::getDetectedBrand();
        $prefix = 'reviews_' . $brandKey . '_meta_';

        $pageId = trim((string) Setting::get($prefix . 'page_id', ''));
        $igId = trim((string) Setting::get($prefix . 'instagram_id', ''));
        $token = trim((string) Setting::get($prefix . 'access_token', ''));

        return [
            'brand' => $brandKey,
            'page_id' => $pageId,
            'instagram_id' => $igId,
            'access_token' => $token,
            'facebook_ready' => $pageId !== '' && $token !== '',
            'instagram_ready' => $igId !== '' && $token !== '',
        ];
    }

    /**
     * Guarda las credenciales de Meta para una marca.
     */
    public static function saveMetaConfig(string $brandKey, string $pageId, string $instagramId, string $accessToken): void
    {
        $prefix = 'reviews_' . $brandKey . '_meta_';
        Setting::set($prefix . 'page_id', trim($pageId));
        Setting::set($prefix . 'instagram_id', trim($instagramId));
        Setting::set($prefix . 'access_token', trim($accessToken));
    }

    /**
     * Verifica la validez del token y los IDs de Página de Facebook / Instagram Business.
     */
    public static function testConnection(string $brandKey): array
    {
        $cfg = self::getMetaConfig($brandKey);
        if (empty($cfg['access_token'])) {
            return [
                'ok' => false,
                'message' => 'Falta configurar el Access Token de Meta para esta marca.',
            ];
        }

        $results = [];
        $hasAnyOk = false;

        if (!empty($cfg['page_id'])) {
            try {
                $resp = Http::timeout(12)->get("https://graph.facebook.com/" . self::GRAPH_VERSION . "/{$cfg['page_id']}", [
                    'fields' => 'id,name,instagram_business_account',
                    'access_token' => $cfg['access_token'],
                ]);
                if ($resp->successful()) {
                    $json = $resp->json();
                    $hasAnyOk = true;
                    $igDetected = $json['instagram_business_account']['id'] ?? null;
                    $results[] = "✅ Facebook Page: " . ($json['name'] ?? $cfg['page_id'])
                        . ($igDetected ? " (IG Business ID detectado: {$igDetected})" : "");
                } else {
                    $err = $resp->json('error.message') ?? $resp->body();
                    $results[] = "❌ Error Facebook Page: {$err}";
                }
            } catch (\Throwable $e) {
                $results[] = "❌ Error de red Facebook: " . $e->getMessage();
            }
        }

        if (!empty($cfg['instagram_id'])) {
            try {
                $resp = Http::timeout(12)->get("https://graph.facebook.com/" . self::GRAPH_VERSION . "/{$cfg['instagram_id']}", [
                    'fields' => 'id,username,name',
                    'access_token' => $cfg['access_token'],
                ]);
                if ($resp->successful()) {
                    $json = $resp->json();
                    $hasAnyOk = true;
                    $igLabel = !empty($json['username']) ? '@' . $json['username'] : ($json['name'] ?? $cfg['instagram_id']);
                    $results[] = "✅ Instagram Business: {$igLabel}";
                } else {
                    $err = $resp->json('error.message') ?? $resp->body();
                    $results[] = "❌ Error Instagram Business: {$err}";
                }
            } catch (\Throwable $e) {
                $results[] = "❌ Error de red Instagram: " . $e->getMessage();
            }
        }

        if (empty($results)) {
            return [
                'ok' => false,
                'message' => 'Indica al menos el ID de Página de Facebook o el ID de Instagram Business.',
            ];
        }

        return [
            'ok' => $hasAnyOk,
            'message' => implode(' | ', $results),
        ];
    }

    /**
     * Guarda una imagen PNG/JPG recibida en Data URL base64 desde el Canvas y devuelve su URL pública HTTPS.
     */
    public static function saveCardImageFromDataUrl(string $dataUrl, int $reviewId): array
    {
        if (!preg_match('/^data:image\/(png|jpeg|jpg);base64,(.+)$/s', trim($dataUrl), $matches)) {
            return ['ok' => false, 'message' => 'Formato de imagen no válido.'];
        }

        $ext = $matches[1] === 'png' ? 'png' : 'jpg';
        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) < 500) {
            return ['ok' => false, 'message' => 'No se pudo decodificar la imagen generada.'];
        }

        // Meta Instagram API prefiere JPEG (especialmente si es grande). Convertimos a JPEG de alta calidad si GD existe.
        if ($ext === 'png' && function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $im = @imagecreatefromstring($binary);
            if ($im !== false) {
                ob_start();
                imagejpeg($im, null, 92);
                $jpgData = ob_get_clean();
                imagedestroy($im);
                if (!empty($jpgData)) {
                    $binary = $jpgData;
                    $ext = 'jpg';
                }
            }
        }

        $filename = 'reviews/social-cards/review-' . $reviewId . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(5)) . '.' . $ext;
        Storage::disk('public')->put($filename, $binary);

        return [
            'ok' => true,
            'path' => $filename,
            'url' => url('/storage/' . $filename),
        ];
    }

    /**
     * Publica una tarjeta de reseña (foto + texto) directamente en la Página de Facebook.
     */
    public static function publishToFacebook(string $brandKey, string $publicImageUrl, string $caption): array
    {
        $cfg = self::getMetaConfig($brandKey);
        if (!$cfg['facebook_ready']) {
            return [
                'ok' => false,
                'message' => 'Facebook no está configurado para esta marca. Añade el Page ID y Access Token en Enlaces & Redes.',
            ];
        }

        try {
            $resp = Http::timeout(25)->asForm()->post("https://graph.facebook.com/" . self::GRAPH_VERSION . "/{$cfg['page_id']}/photos", [
                'url' => $publicImageUrl,
                'caption' => $caption,
                'published' => 'true',
                'access_token' => $cfg['access_token'],
            ]);

            if ($resp->successful()) {
                $postId = (string) ($resp->json('post_id') ?: $resp->json('id') ?: '');
                return [
                    'ok' => true,
                    'post_id' => $postId,
                    'message' => '✅ Publicación subida correctamente a tu Página de Facebook.',
                ];
            }

            $err = $resp->json('error.message') ?? $resp->body();
            return [
                'ok' => false,
                'message' => 'Error publicando en Facebook: ' . $err,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Error de conexión con Facebook: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Publica una tarjeta de reseña (foto + texto) directamente en Instagram Business (Feed o Story).
     */
    public static function publishToInstagram(string $brandKey, string $publicImageUrl, string $caption, bool $asStory = false): array
    {
        $cfg = self::getMetaConfig($brandKey);
        if (!$cfg['instagram_ready']) {
            return [
                'ok' => false,
                'message' => 'Instagram Business no está configurado para esta marca. Añade el Instagram Business ID y Access Token en Enlaces & Redes.',
            ];
        }

        try {
            // Paso 1: Crear Media Container
            $payload = [
                'image_url' => $publicImageUrl,
                'access_token' => $cfg['access_token'],
            ];
            if ($asStory) {
                $payload['media_type'] = 'STORIES';
            } else {
                $payload['caption'] = $caption;
            }

            $createResp = Http::timeout(25)->asForm()->post(
                "https://graph.facebook.com/" . self::GRAPH_VERSION . "/{$cfg['instagram_id']}/media",
                $payload
            );

            if (!$createResp->successful()) {
                $err = $createResp->json('error.message') ?? $createResp->body();
                return [
                    'ok' => false,
                    'message' => 'Error preparando publicación en Instagram: ' . $err,
                ];
            }

            $creationId = (string) ($createResp->json('id') ?? '');
            if ($creationId === '') {
                return [
                    'ok' => false,
                    'message' => 'Instagram no devolvió un ID de contenedor válido.',
                ];
            }

            // Pequeña espera para que Meta procese la imagen remota
            usleep(1200000);

            // Paso 2: Publicar Media Container
            $publishResp = Http::timeout(25)->asForm()->post(
                "https://graph.facebook.com/" . self::GRAPH_VERSION . "/{$cfg['instagram_id']}/media_publish",
                [
                    'creation_id' => $creationId,
                    'access_token' => $cfg['access_token'],
                ]
            );

            if ($publishResp->successful()) {
                $mediaId = (string) ($publishResp->json('id') ?? '');
                return [
                    'ok' => true,
                    'media_id' => $mediaId,
                    'message' => $asStory
                        ? '✅ Story publicada correctamente en Instagram.'
                        : '✅ Post publicado correctamente en tu Feed de Instagram.',
                ];
            }

            $err = $publishResp->json('error.message') ?? $publishResp->body();
            return [
                'ok' => false,
                'message' => 'Error publicando en Instagram: ' . $err,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Error de conexión con Instagram: ' . $e->getMessage(),
            ];
        }
    }
}
