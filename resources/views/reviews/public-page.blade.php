<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $brandName = $brand['name'] ?? 'Núñez and Son';
        $brandSubtitle = $brand['subtitle'] ?? 'DJ & Sonido para Eventos';
        $logoUrl = $brand['logo_url'] ?? \App\Models\Setting::getLogoUrl();
        $bodasUrl = $brandCfg['bodas_net_profile_url'] ?: $brandCfg['bodas_net_url'];
        $googleUrl = $brandCfg['google_review_url'] ?? '';
    @endphp
    <title>Opiniones y Valoraciones - {{ $brandName }}</title>
    <link rel="icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>

    @if($stats['total'] > 0)
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'name' => $brandName,
                'aggregateRating' => [
                    '@type' => 'AggregateRating',
                    'ratingValue' => (string) $stats['average'],
                    'reviewCount' => (string) $stats['total'],
                    'bestRating' => '5',
                    'worstRating' => '1',
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        </script>
    @endif
</head>
<body class="min-h-screen bg-gradient-to-b from-[#070b14] via-[#0c1324] to-[#070b14] text-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14 space-y-10">
        <!-- Hero de Marca -->
        <header class="text-center space-y-4">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandName }}" class="h-20 mx-auto object-contain drop-shadow-xl">
            @endif
            <div>
                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Opiniones de {{ $brandName }}</h1>
                <p class="text-xs sm:text-sm uppercase tracking-widest text-amber-400 font-bold mt-1">{{ $brandSubtitle }}</p>
            </div>

            <!-- Resumen de puntuación -->
            <div class="inline-flex flex-wrap items-center justify-center gap-4 bg-slate-900/90 border border-slate-800 rounded-3xl px-6 py-4 shadow-xl">
                <div class="text-center">
                    <span class="text-4xl font-black text-amber-400 block leading-none">{{ $stats['average_formatted'] }}</span>
                    <span class="text-amber-400 text-sm tracking-tighter">★★★★★</span>
                </div>
                <div class="h-10 w-px bg-slate-800 hidden sm:block"></div>
                <div class="text-left">
                    <p class="text-sm font-extrabold text-white">{{ $stats['total'] }} {{ $stats['total'] === 1 ? 'valoración verificada' : 'valoraciones verificadas' }}</p>
                    <p class="text-xs text-slate-400">Bodas, fiestas privadas y eventos reales</p>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ url('/valorar/' . $brandKey) }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-slate-950 font-black text-sm px-6 py-3 rounded-2xl shadow-lg shadow-amber-900/30 transition">
                    <span>⭐</span>
                    <span>Escribir mi valoración</span>
                </a>
                @if(!empty($bodasUrl))
                    <a href="{{ $bodasUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 border border-rose-500/30 font-bold text-sm px-5 py-3 rounded-2xl transition">
                        <span>💍</span>
                        <span>Ver escaparate en Bodas.net</span>
                    </a>
                @endif
                @if(!empty($googleUrl))
                    <a href="{{ $googleUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-blue-500/15 hover:bg-blue-500/25 text-blue-300 border border-blue-500/30 font-bold text-sm px-5 py-3 rounded-2xl transition">
                        <span>🔍</span>
                        <span>Opiniones en Google</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- Grid de opiniones -->
        @if($reviews->isEmpty())
            <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-12 text-center space-y-3">
                <span class="text-4xl block">✨</span>
                <p class="text-lg font-bold text-white">¡Aún estamos estrenando nuestro muro de opiniones!</p>
                <p class="text-sm text-slate-400">Si ya celebraste tu boda o evento con nosotros, nos encantará leer tu experiencia.</p>
            </div>
        @else
            <main class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($reviews as $review)
                    @php $src = $review->source_info; @endphp
                    <article class="bg-slate-900/90 border border-slate-800 hover:border-amber-500/40 rounded-3xl p-6 flex flex-col justify-between gap-4 shadow-lg transition">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-amber-400 text-lg tracking-tight">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ $src['icon'] }} {{ $src['label'] }}
                                </span>
                            </div>

                            @if($review->title)
                                <h2 class="text-base font-extrabold text-white leading-snug">“{{ $review->title }}”</h2>
                            @endif

                            <p class="text-sm text-slate-300 leading-relaxed whitespace-pre-line">{{ $review->comment }}</p>

                            @if($review->photo_url)
                                <img src="{{ $review->photo_url }}" alt="{{ $review->author_name }}" class="w-full h-44 object-cover rounded-2xl border border-slate-800">
                            @endif

                            @if($review->admin_reply)
                                <div class="text-xs rounded-xl p-3 border-l-2 border-amber-500 bg-slate-950/80 text-slate-300">
                                    <strong class="block text-amber-400 mb-0.5">{{ $brandName }} respondió:</strong>
                                    {{ $review->admin_reply }}
                                </div>
                            @endif
                        </div>

                        <footer class="flex items-center justify-between gap-2 pt-3 border-t border-slate-800">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-xs font-black flex items-center justify-center shrink-0">
                                    {{ $review->author_initials }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-white truncate">{{ $review->author_name }}</p>
                                    <p class="text-xs text-slate-400 truncate">
                                        {{ collect([$review->event_location, $review->event_date?->format('d/m/Y')])->filter()->implode(' • ') ?: 'Evento verificado' }}
                                    </p>
                                </div>
                            </div>
                            @if($review->external_url)
                                <a href="{{ $review->external_url }}" target="_blank" rel="noopener noreferrer" class="text-[11px] font-bold text-amber-400 hover:underline shrink-0">Original ↗</a>
                            @endif
                        </footer>
                    </article>
                @endforeach
            </main>
        @endif

        <footer class="text-center text-xs text-slate-500 pt-6 border-t border-slate-800/60">
            © {{ date('Y') }} {{ $brandName }} • Todas las opiniones mostradas corresponden a clientes reales.
        </footer>
    </div>
</body>
</html>
