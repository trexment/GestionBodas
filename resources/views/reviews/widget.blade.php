<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opiniones de {{ $brand['name'] ?? 'Núñez and Son' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
    </style>
</head>
<body class="{{ $theme === 'light' ? 'bg-slate-50 text-slate-900' : 'bg-[#090e1a] text-slate-100' }} p-4 sm:p-6">
    @php
        $isLight = $theme === 'light';
        $brandName = $brand['name'] ?? 'Núñez and Son';
        $bodasUrl = $brandCfg['bodas_net_profile_url'] ?: $brandCfg['bodas_net_url'];
        $googleUrl = $brandCfg['google_review_url'] ?? '';
    @endphp

    <div class="max-w-6xl mx-auto space-y-5">
        <!-- Cabecera resumen -->
        <div class="{{ $isLight ? 'bg-white border-slate-200' : 'bg-slate-900/90 border-slate-800' }} border rounded-3xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="text-center px-3.5 py-2 rounded-2xl {{ $isLight ? 'bg-amber-50 border border-amber-200' : 'bg-amber-500/10 border border-amber-500/30' }}">
                    <div class="text-3xl font-black text-amber-500 leading-none">{{ $stats['average_formatted'] }}</div>
                    <div class="text-amber-400 text-xs mt-1 tracking-tighter">★★★★★</div>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                        Opiniones verificadas de {{ $brandName }}
                    </h2>
                    <p class="text-xs {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} mt-0.5">
                        Basado en <strong>{{ $stats['total'] }}</strong> {{ $stats['total'] === 1 ? 'valoración real de clientes' : 'valoraciones reales de clientes' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if(!empty($bodasUrl))
                    <a href="{{ $bodasUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold px-3.5 py-2 rounded-xl border {{ $isLight ? 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100' : 'bg-rose-500/10 text-rose-300 border-rose-500/30 hover:bg-rose-500/20' }} transition">
                        <span>💍</span>
                        <span>Ver en Bodas.net</span>
                    </a>
                @endif
                @if(!empty($googleUrl))
                    <a href="{{ $googleUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold px-3.5 py-2 rounded-xl border {{ $isLight ? 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100' : 'bg-blue-500/10 text-blue-300 border-blue-500/30 hover:bg-blue-500/20' }} transition">
                        <span>🔍</span>
                        <span>Google</span>
                    </a>
                @endif
                <a href="{{ url('/valorar/' . $brandKey) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-extrabold px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition shadow-xs">
                    <span>⭐</span>
                    <span>Dejar mi opinión</span>
                </a>
            </div>
        </div>

        <!-- Cuadrícula de reseñas -->
        @if($reviews->isEmpty())
            <div class="{{ $isLight ? 'bg-white border-slate-200 text-slate-500' : 'bg-slate-900/70 border-slate-800 text-slate-400' }} border rounded-3xl p-8 text-center text-sm">
                Aún no hay reseñas publicadas para {{ $brandName }}. ¡Sé el primero en compartir tu experiencia!
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($reviews as $review)
                    @php $src = $review->source_info; @endphp
                    <article class="{{ $isLight ? 'bg-white border-slate-200' : 'bg-slate-900/90 border-slate-800' }} border rounded-3xl p-5 flex flex-col justify-between gap-4 shadow-sm">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="text-amber-400 text-base tracking-tight">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $isLight ? 'bg-slate-100 text-slate-600' : 'bg-slate-800 text-slate-300' }}">
                                    {{ $src['icon'] }} {{ $src['short_label'] }}
                                </span>
                            </div>

                            @if($review->title)
                                <h3 class="text-sm font-extrabold {{ $isLight ? 'text-slate-900' : 'text-white' }} leading-snug">
                                    “{{ $review->title }}”
                                </h3>
                            @endif

                            <p class="text-xs sm:text-sm {{ $isLight ? 'text-slate-600' : 'text-slate-300' }} leading-relaxed whitespace-pre-line">
                                {{ $review->comment }}
                            </p>

                            @if($review->photo_url)
                                <img src="{{ $review->photo_url }}" alt="{{ $review->author_name }}" class="w-full h-36 object-cover rounded-2xl border {{ $isLight ? 'border-slate-200' : 'border-slate-800' }}">
                            @endif

                            @if($review->admin_reply)
                                <div class="text-[11px] rounded-xl p-2.5 border-l-2 border-amber-500 {{ $isLight ? 'bg-amber-50/70 text-slate-700' : 'bg-slate-950/70 text-slate-300' }}">
                                    <strong class="block text-amber-500 mb-0.5">{{ $brandName }} respondió:</strong>
                                    {{ $review->admin_reply }}
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-2.5 pt-3 border-t {{ $isLight ? 'border-slate-100' : 'border-slate-800' }}">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-xs font-black flex items-center justify-center shrink-0">
                                {{ $review->author_initials }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold {{ $isLight ? 'text-slate-900' : 'text-white' }} truncate">{{ $review->author_name }}</p>
                                <p class="text-[10px] {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} truncate">
                                    {{ collect([$review->event_location, $review->event_date?->format('m/Y')])->filter()->implode(' • ') ?: 'Evento verificado' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        function sendHeight() {
            if (window.parent && window.parent !== window) {
                window.parent.postMessage({
                    type: 'ns-reviews-resize',
                    height: document.documentElement.scrollHeight
                }, '*');
            }
        }
        window.addEventListener('load', sendHeight);
        window.addEventListener('resize', sendHeight);
        setTimeout(sendHeight, 300);
        setTimeout(sendHeight, 1000);
    </script>
</body>
</html>
