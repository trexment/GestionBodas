<div class="min-h-screen bg-gradient-to-b from-[#080d16] via-[#0c1324] to-[#080d16] py-8 sm:py-12 px-4">
    @php
        $ratingLabels = [
            1 => 'Mejorable — Cuéntanos en qué fallamos',
            2 => 'Regular — Queremos mejorar',
            3 => 'Bien — Gracias por tu sinceridad',
            4 => '¡Genial! Nos alegra muchísimo',
            5 => '¡Inolvidable! 100% Recomendables ✨',
        ];
        $brandName = $brand['name'] ?? 'Núñez and Son';
        $brandSubtitle = $brand['subtitle'] ?? 'DJ & Sonido';
        $logoUrl = $brand['logo_url'] ?? \App\Models\Setting::getLogoUrl();
        $bodasNetUrl = $reviewSettings['bodas_net_url'] ?? '';
        $googleReviewUrl = $reviewSettings['google_review_url'] ?? '';
    @endphp

    <div class="max-w-2xl mx-auto">
        <!-- CABECERA DE MARCA -->
        <div class="text-center mb-7">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandName }}" class="h-16 sm:h-20 mx-auto mb-3 object-contain drop-shadow-lg">
            @else
                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-gradient-to-tr from-indigo-500 via-purple-600 to-amber-500 flex items-center justify-center shadow-xl">
                    <span class="text-3xl">🎧</span>
                </div>
            @endif
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $brandName }}</h1>
            <p class="text-xs sm:text-sm font-semibold uppercase tracking-widest text-amber-400/90 mt-1">{{ $brandSubtitle }}</p>
        </div>

        @if($submitted)
            <!-- ========================================================== -->
            <!-- PANTALLA DE AGRADECIMIENTO + PUENTE 1 CLIC BODAS.NET / GOOGLE -->
            <!-- ========================================================== -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6 text-center"
                 x-data="{
                    copiedTarget: null,
                    commentText: @js($savedComment),
                    copyAndOpen(url, target) {
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(this.commentText).catch(() => {});
                        } else {
                            const ta = document.createElement('textarea');
                            ta.value = this.commentText;
                            document.body.appendChild(ta);
                            ta.select();
                            try { document.execCommand('copy'); } catch (e) {}
                            document.body.removeChild(ta);
                        }
                        this.copiedTarget = target;
                        $wire.trackExternalClick(target);
                        if (url) {
                            setTimeout(() => { window.open(url, '_blank', 'noopener,noreferrer'); }, 350);
                        }
                    },
                    copyOnly() {
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(this.commentText).catch(() => {});
                        }
                        this.copiedTarget = 'clipboard';
                        setTimeout(() => { if (this.copiedTarget === 'clipboard') this.copiedTarget = null; }, 3500);
                    }
                 }">
                <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/15 border border-emerald-500/40 flex items-center justify-center text-3xl">
                    💛
                </div>

                <div>
                    <h2 class="text-2xl font-extrabold text-white">¡Muchísimas gracias, {{ $author_name }}!</h2>
                    <p class="text-sm text-slate-300 mt-2 max-w-lg mx-auto leading-relaxed">
                        Hemos recibido vuestra valoración correctamente. Para todo el equipo de <strong class="text-white">{{ $brandName }}</strong> es una alegría enorme leer vuestras palabras.
                    </p>
                </div>

                <!-- Resumen de lo enviado -->
                <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-4 text-left space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-amber-400 text-lg tracking-wider">
                            @for($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $savedRating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <button type="button" @click="copyOnly()" class="text-[11px] font-bold text-indigo-400 hover:text-indigo-300 cursor-pointer">
                            📋 Copiar texto
                        </button>
                    </div>
                    <p class="text-sm text-slate-200 italic leading-relaxed whitespace-pre-line">"{{ $savedComment }}"</p>
                </div>

                <!-- PUENTE MÁGICO A BODAS.NET Y GOOGLE (SOLO PARA 4-5 ESTRELLAS) -->
                @if($savedRating >= 4 && (!empty($bodasNetUrl) || !empty($googleReviewUrl)))
                    <div class="bg-gradient-to-br from-amber-500/10 via-rose-500/10 to-indigo-500/10 border border-amber-400/30 rounded-3xl p-5 sm:p-6 space-y-4">
                        <div>
                            <span class="inline-block text-[10px] font-black uppercase tracking-widest bg-amber-400/20 text-amber-300 px-2.5 py-1 rounded-full mb-2">
                                ✨ Solo te llevará 5 segundos
                            </span>
                            <h3 class="text-base sm:text-lg font-extrabold text-white">
                                ¿Nos ayudas a que más parejas nos encuentren?
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                                Al pulsar el botón <strong class="text-amber-300">copiamos tu comentario automáticamente</strong> y te abrimos la página. ¡Solo tendrás que darle a <strong>Pegar y Publicar</strong>!
                            </p>
                        </div>

                        <div class="grid grid-cols-1 {{ (!empty($bodasNetUrl) && !empty($googleReviewUrl)) ? 'sm:grid-cols-2' : '' }} gap-3">
                            @if(!empty($bodasNetUrl))
                                <button type="button"
                                        @click="copyAndOpen(@js($bodasNetUrl), 'bodas_net')"
                                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white font-extrabold text-sm py-3.5 px-4 rounded-2xl shadow-lg shadow-rose-900/30 transition cursor-pointer">
                                    <span>💍</span>
                                    <span>Copiar y pegar en Bodas.net →</span>
                                </button>
                            @endif

                            @if(!empty($googleReviewUrl))
                                <button type="button"
                                        @click="copyAndOpen(@js($googleReviewUrl), 'google')"
                                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-sm py-3.5 px-4 rounded-2xl shadow-lg shadow-blue-900/30 transition cursor-pointer">
                                    <span>🔍</span>
                                    <span>Copiar y pegar en Google →</span>
                                </button>
                            @endif
                        </div>

                        <div x-show="copiedTarget" x-cloak class="bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs font-bold px-3.5 py-2.5 rounded-xl">
                            ✅ ¡Comentario copiado al portapapeles! En la pestaña que se abre, solo pulsa <strong>Pegar</strong>.
                        </div>
                    </div>
                @endif

                <div class="pt-2">
                    <a href="{{ route('public.reviews', ['brand' => $brandKey]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-white transition">
                        <span>⭐ Ver todas las opiniones de {{ $brandName }}</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        @else
            <!-- ========================================================== -->
            <!-- FORMULARIO DE VALORACIÓN DEL EVENTO                         -->
            <!-- ========================================================== -->
            <form wire:submit.prevent="submitReview" class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5 sm:p-8 shadow-2xl space-y-6">
                <!-- Contexto del evento -->
                <div class="text-center border-b border-slate-800 pb-5">
                    @if($event)
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 px-3 py-1 rounded-full mb-2.5">
                            <span>{{ $event->event_type_icon }}</span>
                            <span>{{ $event->name }}</span>
                            @if($event->event_date)
                                <span class="opacity-70">• {{ $event->event_date->format('d/m/Y') }}</span>
                            @endif
                        </span>
                    @endif
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white">¿Qué tal fue vuestra experiencia?</h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">
                        Vuestra opinión nos ayuda a seguir dando el 200% en cada celebración.
                    </p>
                </div>

                <!-- 1. ESTRELLAS PRINCIPALES -->
                <div class="bg-slate-950/70 border border-slate-800 rounded-2xl p-5 text-center space-y-3">
                    <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400 block">
                        Valoración General
                    </label>
                    <div class="flex items-center justify-center gap-2 sm:gap-3">
                        @for($star = 1; $star <= 5; $star++)
                            <button type="button"
                                    wire:click="setRating({{ $star }})"
                                    class="text-4xl sm:text-5xl transition-transform duration-150 hover:scale-110 active:scale-95 cursor-pointer focus:outline-none {{ $star <= $rating ? 'text-amber-400 drop-shadow-[0_0_10px_rgba(251,191,36,0.45)]' : 'text-slate-700 hover:text-slate-500' }}"
                                    aria-label="{{ $star }} estrellas">
                                ★
                            </button>
                        @endfor
                    </div>
                    <p class="text-sm font-bold {{ $rating >= 4 ? 'text-amber-300' : 'text-slate-300' }}">
                        {{ $ratingLabels[$rating] ?? '' }}
                    </p>
                    @error('rating') <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- 2. VALORACIÓN RÁPIDA POR APARTADOS -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach([
                        ['field' => 'rating_music', 'icon' => '🎵', 'label' => 'Música y Fiesta'],
                        ['field' => 'rating_service', 'icon' => '🤝', 'label' => 'Trato y Cercanía'],
                        ['field' => 'rating_setup', 'icon' => '🎛️', 'label' => 'Sonido y Montaje'],
                    ] as $sub)
                        @php $subVal = $this->{$sub['field']}; @endphp
                        <div class="bg-slate-950/50 border border-slate-800/80 rounded-2xl p-3 text-center">
                            <span class="text-[11px] font-bold text-slate-300 block mb-1.5">{{ $sub['icon'] }} {{ $sub['label'] }}</span>
                            <div class="flex items-center justify-center gap-1">
                                @for($s = 1; $s <= 5; $s++)
                                    <button type="button"
                                            wire:click="setSubRating('{{ $sub['field'] }}', {{ $s }})"
                                            class="text-xl transition hover:scale-110 cursor-pointer {{ $s <= $subVal ? 'text-amber-400' : 'text-slate-700' }}">
                                        ★
                                    </button>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- 3. DATOS DEL CLIENTE / EVENTO -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Vuestro nombre * <span class="text-slate-500 font-normal">(como aparecerá firmado)</span></label>
                        <input type="text"
                               wire:model="author_name"
                               placeholder="Ej: Noelia y Jon"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        @error('author_name') <p class="text-xs text-rose-400 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Finca / Lugar <span class="text-slate-500 font-normal">(opcional)</span></label>
                        <input type="text"
                               wire:model="event_location"
                               placeholder="Ej: Palacios Vinos de Finca, Nalda"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>

                    @if(!$event)
                        <div>
                            <label class="block text-xs font-bold text-slate-300 mb-1.5">Evento / Celebración <span class="text-slate-500 font-normal">(opcional)</span></label>
                            <input type="text"
                                   wire:model="event_name"
                                   placeholder="Ej: Boda en Logroño"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-300 mb-1.5">Fecha del evento <span class="text-slate-500 font-normal">(opcional)</span></label>
                            <input type="date"
                                   wire:model="event_date"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-amber-400">
                        </div>
                    @endif
                </div>

                <!-- 4. TITULAR Y COMENTARIO -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Titular breve <span class="text-slate-500 font-normal">(opcional)</span></label>
                        <input type="text"
                               wire:model="title"
                               placeholder="Ej: ¡La mejor fiesta de nuestras vidas!"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Vuestro comentario *</label>
                        <textarea wire:model="comment"
                                  rows="4"
                                  placeholder="Cuéntanos qué es lo que más os gustó de la música, el trato, la iluminación o el ambiente con vuestros invitados..."
                                  class="w-full px-3.5 py-3 text-sm bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400 leading-relaxed"></textarea>
                        @error('comment') <p class="text-xs text-rose-400 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- 5. FOTO OPCIONAL DE RECUERDO -->
                <div class="bg-slate-950/60 border border-dashed border-slate-700 rounded-2xl p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <label class="text-xs font-bold text-slate-200 flex items-center gap-1.5">
                                <span>📸</span>
                                <span>¿Queréis añadir una foto de recuerdo? (Opcional)</span>
                            </label>
                            <p class="text-[11px] text-slate-400 mt-0.5">Queda genial junto a vuestra reseña. Máximo 5 MB.</p>
                        </div>

                        <label class="inline-flex items-center justify-center gap-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold px-3.5 py-2 rounded-xl border border-slate-700 cursor-pointer transition shrink-0">
                            <span>⬆️ Elegir foto</span>
                            <input type="file" wire:model="photo" accept="image/*" class="hidden">
                        </label>
                    </div>

                    <div wire:loading wire:target="photo" class="mt-2 text-xs text-amber-300 font-semibold">
                        ⏳ Subiendo fotografía...
                    </div>

                    @if($photo)
                        <div class="mt-3 flex items-center gap-3 bg-slate-900 p-2 rounded-xl border border-slate-800">
                            <img src="{{ $photo->temporaryUrl() }}" alt="Vista previa" class="w-16 h-16 object-cover rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-emerald-400">✅ Fotografía lista</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $photo->getClientOriginalName() }}</p>
                            </div>
                            <button type="button" wire:click="removePhoto" class="text-xs font-bold text-rose-400 hover:text-rose-300 px-2 py-1 cursor-pointer">
                                ✕ Quitar
                            </button>
                        </div>
                    @endif
                    @error('photo') <p class="text-xs text-rose-400 mt-1.5 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- 6. CONSENTIMIENTOS DE PUBLICACIÓN -->
                <div class="space-y-2.5 bg-slate-950/50 border border-slate-800/80 rounded-2xl p-4">
                    <label class="flex items-start gap-2.5 cursor-pointer text-xs text-slate-300">
                        <input type="checkbox" wire:model="allow_public_display" class="mt-0.5 rounded border-slate-600 bg-slate-900 text-amber-500 focus:ring-amber-400">
                        <span>Autorizo a <strong class="text-white">{{ $brandName }}</strong> a mostrar mi valoración y nombre en su página web.</span>
                    </label>
                    <label class="flex items-start gap-2.5 cursor-pointer text-xs text-slate-300">
                        <input type="checkbox" wire:model="allow_social_share" class="mt-0.5 rounded border-slate-600 bg-slate-900 text-amber-500 focus:ring-amber-400">
                        <span>Autorizo a compartir mi comentario (y foto si la adjunto) en sus redes sociales.</span>
                    </label>
                </div>

                <!-- BOTÓN ENVIAR -->
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 hover:from-amber-400 hover:to-rose-400 text-slate-950 font-black text-base shadow-xl shadow-amber-900/30 transition transform active:scale-[0.99] cursor-pointer disabled:opacity-60">
                    <span wire:loading.remove wire:target="submitReview">⭐ Enviar mi Valoración</span>
                    <span wire:loading wire:target="submitReview">⏳ Enviando valoración...</span>
                </button>
            </form>
        @endif

        <p class="text-center text-[11px] text-slate-500 mt-6">
            © {{ date('Y') }} {{ $brandName }} • Plataforma verificada de clientes
        </p>
    </div>
</div>
