<div class="space-y-6">
    <!-- CABECERA PRINCIPAL -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight flex items-center gap-2.5">
                <span>⭐</span>
                <span>Reseñas y Valoraciones de Clientes</span>
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-1">
                Recoge opiniones tras cada evento, publícalas automáticamente en tu web, impúlsalas hacia Bodas.net / Google y crea tarjetas para Instagram.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="setActiveTab('request')" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-slate-950 font-black text-xs px-4 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                <span>📨</span>
                <span>Pedir Valoración a Clientes</span>
                @if(isset($eventsAwaitingReview) && $eventsAwaitingReview->count() > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-slate-950/20 text-slate-950 font-black">{{ $eventsAwaitingReview->count() }}</span>
                @endif
            </button>
            <a href="{{ $publicReviewsUrl }}" target="_blank" class="inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-200 border border-gray-200 dark:border-slate-700 font-bold text-xs px-3.5 py-2.5 rounded-xl shadow-2xs transition">
                <span>🌐</span>
                <span>Ver Página Pública</span>
            </a>
            <button type="button" wire:click="openCreateModal('bodas_net')" class="inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 hover:bg-indigo-50 dark:hover:bg-slate-700 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800 font-bold text-xs px-3.5 py-2.5 rounded-xl shadow-2xs transition cursor-pointer">
                <span>➕</span>
                <span>Importar de Bodas.net / Google</span>
            </button>
        </div>
    </div>

    <!-- TARJETAS KPI -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">Nota Media</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl sm:text-3xl font-black text-amber-500">{{ $avgRating > 0 ? number_format($avgRating, 1, ',', '.') : '—' }}</span>
                <span class="text-sm text-amber-400">★★★★★</span>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">Publicadas en Web</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $counts['approved'] }}</span>
                <span class="text-xs text-gray-400">de {{ $counts['all'] }}</span>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border {{ $counts['pending'] > 0 ? 'border-amber-300 dark:border-amber-700' : 'border-gray-200 dark:border-slate-800' }} rounded-2xl p-4 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">Pendientes de Revisar</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl sm:text-3xl font-black {{ $counts['pending'] > 0 ? 'text-amber-500' : 'text-gray-700 dark:text-slate-300' }}">{{ $counts['pending'] }}</span>
                @if($counts['pending'] > 0)
                    <button type="button" wire:click="$set('statusFilter', 'pending')" class="text-[11px] font-bold text-amber-600 dark:text-amber-400 hover:underline cursor-pointer">Ver →</button>
                @endif
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">Puente Bodas.net</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl sm:text-3xl font-black text-rose-500">{{ $counts['bodas_clicks'] }}</span>
                <span class="text-[11px] text-gray-400">clics 💍</span>
            </div>
        </div>

        <div class="col-span-2 lg:col-span-1 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">Puente Google</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl sm:text-3xl font-black text-blue-500">{{ $counts['google_clicks'] }}</span>
                <span class="text-[11px] text-gray-400">clics 🔍</span>
            </div>
        </div>
    </div>

    <!-- PESTAÑAS PRINCIPALES -->
    <div class="flex items-center gap-2 overflow-x-auto scrollbar-none pb-1 border-b border-gray-200 dark:border-slate-800"
         x-on:open-external-url.window="window.open($event.detail.url, '_blank', 'noopener,noreferrer')">
        <button type="button" wire:click="setActiveTab('reviews')" class="px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-extrabold transition whitespace-nowrap cursor-pointer flex items-center gap-2 {{ $activeTab === 'reviews' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800/80' }}">
            <span>⭐ Reseñas Recibidas</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'reviews' ? 'bg-white/20 text-white' : 'bg-gray-200 dark:bg-slate-800 text-gray-600 dark:text-slate-300' }}">{{ $counts['all'] }}</span>
        </button>

        <button type="button" wire:click="setActiveTab('request')" class="px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-extrabold transition whitespace-nowrap cursor-pointer flex items-center gap-2 {{ $activeTab === 'request' ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-amber-700 dark:text-amber-300 hover:bg-amber-50 dark:hover:bg-slate-800/80' }}">
            <span>📨 Pedir Valoraciones</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'request' ? 'bg-slate-950/20 text-slate-950 font-black' : 'bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300 font-black' }}">{{ isset($eventsAwaitingReview) ? $eventsAwaitingReview->count() : 0 }}</span>
        </button>

        <button type="button" wire:click="setActiveTab('settings')" class="px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-extrabold transition whitespace-nowrap cursor-pointer flex items-center gap-2 {{ $activeTab === 'settings' ? 'bg-rose-600 text-white shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800/80' }}">
            <span>💍 Enlaces Bodas.net, Google & Redes</span>
        </button>

        <button type="button" wire:click="setActiveTab('widget')" class="px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-extrabold transition whitespace-nowrap cursor-pointer flex items-center gap-2 {{ $activeTab === 'widget' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800/80' }}">
            <span>🌐 Publicar en tu Web (Widget)</span>
        </button>
    </div>

    <!-- ====================================================================== -->
    <!-- PESTAÑA NUEVA: PEDIR VALORACIONES A CLIENTES (EVENTOS PASADOS + LIBRE) -->
    <!-- ====================================================================== -->
    @if($activeTab === 'request')
        <div class="space-y-6">
            <!-- Selector de cuenta WhatsApp para envíos -->
            @if($gatewayActive)
                <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                    <div>
                        <p class="text-xs font-extrabold text-gray-900 dark:text-white">💬 Cuenta de WhatsApp remitente</p>
                        <p class="text-[11px] text-gray-500 dark:text-slate-400">Elige desde qué número enviar las solicitudes de valoración (por defecto usa el de la marca de cada evento).</p>
                    </div>
                    <select wire:model.live="whatsapp_sender" class="px-3 py-2 text-xs font-bold bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white shrink-0">
                        <option value="">✨ Automática (según la marca del evento)</option>
                        @foreach($brands as $bKey => $bDef)
                            <option value="{{ $bKey }}">{{ $bDef['icon'] }} {{ $bDef['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- BLOQUE A: EVENTOS YA REALIZADOS EN EL PANEL -->
            <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 dark:border-slate-800 pb-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                            <span>🎉</span>
                            <span>Tus Eventos Realizados (pendientes de valoración)</span>
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                            Cada cliente recibe su enlace privado con el nombre de su evento ya pre-rellenado. Solo tiene que poner estrellas y escribir su opinión.
                        </p>
                    </div>
                    <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300 shrink-0">
                        {{ $eventsAwaitingReview->count() }} {{ $eventsAwaitingReview->count() === 1 ? 'evento' : 'eventos' }}
                    </span>
                </div>

                @if($eventsAwaitingReview->isEmpty())
                    <div class="bg-gray-50 dark:bg-slate-950/60 border border-dashed border-gray-200 dark:border-slate-800 rounded-2xl p-6 text-center text-xs text-gray-500 dark:text-slate-400">
                        🎉 ¡Todos los eventos realizados que están registrados en la app ya tienen valoración (o todavía no hay eventos marcados como completados/pasados)! Puedes enviar el enlace a cualquier cliente antiguo usando el formulario de abajo.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                        @foreach($eventsAwaitingReview as $ev)
                            @php
                                $evPhone = $ev->client?->phone ?: $ev->partner_phone;
                                $evEmail = $ev->client?->email ?: $ev->client_contact_email;
                            @endphp
                            <div class="bg-gray-50/80 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 flex flex-col justify-between gap-3" x-data="{ copiedEv: false }">
                                <div class="space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <a href="{{ route('admin.events.show', $ev->id) }}" class="font-extrabold text-sm text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 leading-tight">
                                            {{ $ev->event_type_icon }} {{ $ev->name }}
                                        </a>
                                        <span class="text-[11px] font-bold text-gray-500 dark:text-slate-400 shrink-0">
                                            📅 {{ $ev->event_date?->format('d/m/Y') ?: 'S/F' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 dark:text-slate-300">
                                        👤 <strong>{{ $ev->client?->name ?: 'Sin cliente asignado' }}</strong>
                                        @if($evPhone) <span class="text-gray-400">• {{ $evPhone }}</span> @endif
                                    </p>
                                    @if($ev->location)
                                        <p class="text-[11px] text-gray-500 dark:text-slate-400">📍 {{ $ev->location }}</p>
                                    @endif
                                    @if(!empty($ev->review_requested_at))
                                        <span class="inline-block text-[10px] font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded-full">
                                            ✅ Enlace enviado el {{ \Carbon\Carbon::parse($ev->review_requested_at)->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-2 pt-2 border-t border-gray-200/70 dark:border-slate-800">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($evPhone)
                                            <button type="button"
                                                    wire:click="requestReviewForEvent({{ $ev->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-3 py-2 rounded-xl shadow-2xs transition cursor-pointer inline-flex items-center justify-center gap-1">
                                                <span wire:loading.remove wire:target="requestReviewForEvent({{ $ev->id }})">{{ $gatewayActive ? '🚀 Enviar WhatsApp' : '💬 Abrir WhatsApp' }}</span>
                                                <span wire:loading wire:target="requestReviewForEvent({{ $ev->id }})">⏳ Enviando...</span>
                                            </button>
                                        @endif

                                        @if($evEmail)
                                            <button type="button"
                                                    wire:click="sendReviewEmailForEvent({{ $ev->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-3 py-2 rounded-xl shadow-2xs transition cursor-pointer inline-flex items-center gap-1"
                                                    title="Enviar correo a {{ $evEmail }}">
                                                <span wire:loading.remove wire:target="sendReviewEmailForEvent({{ $ev->id }})">📧 Email</span>
                                                <span wire:loading wire:target="sendReviewEmailForEvent({{ $ev->id }})">⏳</span>
                                            </button>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between text-[11px]">
                                        <button type="button"
                                                @click="navigator.clipboard.writeText(@js($ev->public_review_url)); copiedEv = true; setTimeout(() => copiedEv = false, 2000)"
                                                class="font-bold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer">
                                            <span x-show="!copiedEv">📋 Copiar enlace privado</span>
                                            <span x-show="copiedEv" x-cloak class="text-emerald-600 dark:text-emerald-400">✅ ¡Copiado!</span>
                                        </button>
                                        <a href="{{ $ev->public_review_url }}" target="_blank" class="font-bold text-amber-600 dark:text-amber-400 hover:underline">
                                            👁️ Ver formulario ↗
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- BLOQUE B: ENVIAR A CUALQUIER CLIENTE ANTIGUO (AUNQUE NO ESTÉ EN LA APP) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <form wire:submit.prevent="sendQuickReviewRequest" class="lg:col-span-7 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
                    <div>
                        <h3 class="text-base font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                            <span>📲</span>
                            <span>Enviar a cualquier cliente antiguo (que no esté en la app)</span>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                            Perfecto para bodas o eventos de antes de usar esta plataforma. Escribe su nombre y WhatsApp y les llega el mensaje listo con el enlace para rellenar su valoración.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Nombre / Pareja *</label>
                            <input type="text" wire:model="quick_client_name" placeholder="Ej: Laura y Carlos" class="w-full px-3 py-2.5 text-xs sm:text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                            @error('quick_client_name') <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Teléfono WhatsApp *</label>
                            <input type="text" wire:model="quick_client_phone" placeholder="Ej: 666 123 456" class="w-full px-3 py-2.5 text-xs sm:text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                            @error('quick_client_phone') <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Marca</label>
                            <select wire:model="quick_brand" class="w-full px-3 py-2.5 text-xs sm:text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                @foreach($brands as $bKey => $bDef)
                                    <option value="{{ $bKey }}">{{ $bDef['icon'] }} {{ $bDef['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm px-6 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                        <span wire:loading.remove wire:target="sendQuickReviewRequest">{{ $gatewayActive ? '🚀 Enviar invitación por WhatsApp ahora' : '💬 Abrir WhatsApp con mensaje listo' }}</span>
                        <span wire:loading wire:target="sendQuickReviewRequest">⏳ Enviando...</span>
                    </button>
                </form>

                <!-- Enlaces directos universales para pegar donde quieras -->
                <div class="lg:col-span-5 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-3">
                    <h3 class="text-base font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                        <span>🔗</span>
                        <span>Enlaces Directos de Valoración</span>
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400">
                        Puedes copiar cualquiera de estos enlaces y pegarlo en un grupo de WhatsApp, bio de Instagram o email:
                    </p>

                    <div class="space-y-2">
                        @foreach($brands as $bKey => $bDef)
                            @php $bUrl = url('/valorar/' . $bKey); @endphp
                            <div class="bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 rounded-xl p-2.5 flex items-center justify-between gap-2" x-data="{ cp: false }">
                                <div class="min-w-0">
                                    <span class="text-[11px] font-extrabold text-gray-900 dark:text-white block">{{ $bDef['icon'] }} {{ $bDef['name'] }}</span>
                                    <span class="text-[10px] text-gray-500 dark:text-slate-400 truncate block">{{ $bUrl }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" @click="navigator.clipboard.writeText(@js($bUrl)); cp = true; setTimeout(() => cp = false, 2000)" class="text-[11px] font-bold bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1.5 rounded-lg cursor-pointer">
                                        <span x-show="!cp">📋 Copiar</span>
                                        <span x-show="cp" x-cloak>✅</span>
                                    </button>
                                    <a href="{{ $bUrl }}" target="_blank" class="text-[11px] font-bold bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-slate-300 px-2 py-1.5 rounded-lg">↗</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- PESTAÑA 1: GESTIÓN Y MODERACIÓN DE RESEÑAS                             -->
    <!-- ====================================================================== -->
    @if($activeTab === 'reviews')
        <!-- BANDEJA INTELIGENTE: EVENTOS CELEBRADOS SIN VALORACIÓN TODAVÍA -->
        @if(isset($eventsAwaitingReview) && $eventsAwaitingReview->isNotEmpty())
            <div class="bg-gradient-to-r from-amber-50 via-orange-50/70 to-indigo-50/60 dark:from-amber-950/30 dark:via-slate-900 dark:to-indigo-950/30 border border-amber-300/80 dark:border-amber-800/70 rounded-3xl p-4 sm:p-5 shadow-xs space-y-3"
                 x-data="{ openPendingEvents: true }"
                 x-on:open-external-url.window="window.open($event.detail.url, '_blank', 'noopener,noreferrer')">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="text-xl p-2 bg-amber-100 dark:bg-amber-900/60 rounded-xl">🎉</span>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-amber-950 dark:text-amber-200 flex items-center gap-2">
                                <span>Eventos celebrados pendientes de pedir valoración</span>
                                <span class="px-2 py-0.2 rounded-full text-[10px] bg-amber-500 text-slate-950 font-black">{{ $eventsAwaitingReview->count() }}</span>
                            </h3>
                            <p class="text-[11px] text-amber-800/90 dark:text-slate-400">
                                Eventos pasados de los últimos meses que aún no han dejado reseña. Pídesela en 1 clic por WhatsApp.
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="openPendingEvents = !openPendingEvents" class="text-xs font-bold text-amber-800 dark:text-amber-300 hover:underline cursor-pointer">
                        <span x-show="openPendingEvents">Ocultar ▲</span>
                        <span x-show="!openPendingEvents" x-cloak>Mostrar ▼</span>
                    </button>
                </div>

                <div x-show="openPendingEvents" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-2.5">
                    @foreach($eventsAwaitingReview as $ev)
                        <div class="bg-white/95 dark:bg-slate-900/95 border border-amber-200/80 dark:border-slate-800 rounded-2xl p-3 flex flex-col justify-between gap-2.5 shadow-2xs" x-data="{ copiedEv: false }">
                            <div class="min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <a href="{{ route('admin.events.show', $ev->id) }}" class="font-extrabold text-xs text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 truncate">
                                        {{ $ev->event_type_icon }} {{ $ev->name }}
                                    </a>
                                    <span class="text-[10px] font-bold text-gray-500 dark:text-slate-400 shrink-0">
                                        {{ $ev->event_date?->format('d/m/Y') }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate mt-0.5">
                                    👤 {{ $ev->client?->name ?: 'Sin cliente' }} @if($ev->location) • 📍 {{ $ev->location }} @endif
                                </p>
                                @if(!empty($ev->review_requested_at))
                                    <span class="inline-block mt-1 text-[10px] font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 px-2 py-0.2 rounded-full">
                                        ✅ Pedida el {{ \Carbon\Carbon::parse($ev->review_requested_at)->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-1.5 pt-1 border-t border-gray-100 dark:border-slate-800">
                                <button type="button"
                                        @click="navigator.clipboard.writeText(@js($ev->public_review_url)); copiedEv = true; setTimeout(() => copiedEv = false, 2000)"
                                        class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer">
                                    <span x-show="!copiedEv">📋 Copiar enlace</span>
                                    <span x-show="copiedEv" x-cloak class="text-emerald-600">✅ ¡Copiado!</span>
                                </button>

                                <button type="button"
                                        wire:click="requestReviewForEvent({{ $ev->id }})"
                                        wire:loading.attr="disabled"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-[11px] px-3 py-1.5 rounded-xl shadow-2xs transition cursor-pointer inline-flex items-center gap-1">
                                    <span wire:loading.remove wire:target="requestReviewForEvent({{ $ev->id }})">{{ $gatewayActive ? '🚀 Pedir por WA' : '💬 Abrir WA' }}</span>
                                    <span wire:loading wire:target="requestReviewForEvent({{ $ev->id }})">⏳</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Barra de filtros -->
        <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl p-3.5 sm:p-4 space-y-3 shadow-2xs">
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <input type="text"
                           wire:model.live.debounce.250ms="search"
                           placeholder="Buscar por pareja, finca, comentario..."
                           class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 rounded-xl text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <span class="absolute left-3 top-2.5 text-gray-400 text-xs">🔍</span>
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach([
                        'all' => 'Todas (' . $counts['all'] . ')',
                        'pending' => '⏳ Pendientes (' . $counts['pending'] . ')',
                        'approved' => '✅ Publicadas (' . $counts['approved'] . ')',
                        'hidden' => '👁️ Ocultas (' . $counts['hidden'] . ')',
                    ] as $stKey => $stLabel)
                        <button type="button" wire:click="$set('statusFilter', '{{ $stKey }}')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ $statusFilter === $stKey ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">
                            {{ $stLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-100 dark:border-slate-800/80 text-xs">
                <!-- Filtro Marca -->
                <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none">
                    <span class="text-[11px] font-bold uppercase text-gray-400">Marca:</span>
                    <button type="button" wire:click="$set('brandFilter', 'all')" class="px-2.5 py-1 rounded-lg font-bold cursor-pointer {{ $brandFilter === 'all' ? 'bg-slate-800 text-white dark:bg-indigo-600' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300' }}">Todas</button>
                    @foreach($brands as $bKey => $bDef)
                        <button type="button" wire:click="$set('brandFilter', '{{ $bKey }}')" class="px-2.5 py-1 rounded-lg font-bold cursor-pointer whitespace-nowrap {{ $brandFilter === $bKey ? 'bg-slate-800 text-white dark:bg-indigo-600' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300' }}">
                            {{ $bDef['icon'] }} {{ $bDef['name'] }}
                        </button>
                    @endforeach
                </div>

                <!-- Filtro Origen -->
                <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none">
                    <span class="text-[11px] font-bold uppercase text-gray-400">Origen:</span>
                    <button type="button" wire:click="$set('sourceFilter', 'all')" class="px-2.5 py-1 rounded-lg font-bold cursor-pointer {{ $sourceFilter === 'all' ? 'bg-fuchsia-600 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300' }}">Todos</button>
                    @foreach($sources as $sKey => $sDef)
                        <button type="button" wire:click="$set('sourceFilter', '{{ $sKey }}')" class="px-2.5 py-1 rounded-lg font-bold cursor-pointer whitespace-nowrap {{ $sourceFilter === $sKey ? 'bg-fuchsia-600 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300' }}">
                            {{ $sDef['icon'] }} {{ $sDef['short_label'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Listado de tarjetas de reseñas -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @forelse($reviews as $review)
                @php
                    $srcInfo = $review->source_info;
                    $bInfo = $brands[$review->brand] ?? ['icon' => '👑', 'name' => $review->brand];
                @endphp
                <div class="bg-white dark:bg-slate-900 border {{ $review->status === 'pending' ? 'border-amber-300 dark:border-amber-700/80' : ($review->is_featured ? 'border-indigo-300 dark:border-indigo-700/80' : 'border-gray-200 dark:border-slate-800') }} rounded-3xl p-4 sm:p-5 shadow-sm flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <!-- Top Row: Autor, Estrellas y Badges -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($review->photo_url)
                                    <img src="{{ $review->photo_url }}" alt="{{ $review->author_name }}" class="w-12 h-12 rounded-2xl object-cover border border-gray-200 dark:border-slate-700 shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-black text-sm flex items-center justify-center shrink-0">
                                        {{ $review->author_initials }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-extrabold text-sm sm:text-base text-gray-900 dark:text-white truncate flex items-center gap-1.5">
                                        <span>{{ $review->author_name }}</span>
                                        @if($review->is_featured)
                                            <span class="text-[10px] bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300 px-1.5 py-0.2 rounded-full font-black">📌 Destacada</span>
                                        @endif
                                    </h3>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[11px] text-gray-500 dark:text-slate-400">
                                        @if($review->event_location)
                                            <span>📍 {{ $review->event_location }}</span>
                                        @endif
                                        @if($review->event_date)
                                            <span>• 📅 {{ $review->event_date->format('d/m/Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <div class="text-amber-400 text-base tracking-tight leading-none">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <span class="text-[10px] text-gray-400 block mt-1">{{ $review->created_at?->format('d/m/Y') }}</span>
                            </div>
                        </div>

                        <!-- Badges de estado, marca, origen y consentimientos -->
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $review->status_badge_class }}">
                                {{ $review->status_label }}
                            </span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $srcInfo['badge_class'] }}">
                                {{ $srcInfo['icon'] }} {{ $srcInfo['label'] }}
                            </span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700">
                                {{ $bInfo['icon'] }} {{ $bInfo['name'] }}
                            </span>
                            @if($review->clicked_bodas_net)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300">💍 Fue a Bodas.net</span>
                            @endif
                            @if($review->clicked_google)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300">🔍 Fue a Google</span>
                            @endif
                            @if($review->published_to_instagram_at)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-fuchsia-100 dark:bg-fuchsia-950/60 text-fuchsia-700 dark:text-fuchsia-300" title="Publicada el {{ $review->published_to_instagram_at->format('d/m/Y H:i') }}">📸 En Instagram</span>
                            @endif
                            @if($review->published_to_facebook_at)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300" title="Publicada el {{ $review->published_to_facebook_at->format('d/m/Y H:i') }}">📘 En Facebook</span>
                            @endif
                            @if(!$review->allow_public_display)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-300 border border-rose-200 dark:border-rose-800">🔒 Solo feedback interno</span>
                            @endif
                        </div>

                        <!-- Comentario -->
                        <div class="bg-gray-50 dark:bg-slate-950/70 border border-gray-100 dark:border-slate-800/80 rounded-2xl p-3.5 space-y-1.5">
                            @if($review->title)
                                <p class="text-xs sm:text-sm font-extrabold text-gray-900 dark:text-white">“{{ $review->title }}”</p>
                            @endif
                            <p class="text-xs sm:text-sm text-gray-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $review->comment }}</p>

                            @if($review->rating_music || $review->rating_service || $review->rating_setup)
                                <div class="flex flex-wrap items-center gap-3 pt-2 mt-2 border-t border-gray-200/60 dark:border-slate-800 text-[11px] text-gray-500 dark:text-slate-400">
                                    @if($review->rating_music) <span>🎵 Música: <strong class="text-amber-500">{{ $review->rating_music }}/5</strong></span> @endif
                                    @if($review->rating_service) <span>🤝 Trato: <strong class="text-amber-500">{{ $review->rating_service }}/5</strong></span> @endif
                                    @if($review->rating_setup) <span>🎛️ Montaje: <strong class="text-amber-500">{{ $review->rating_setup }}/5</strong></span> @endif
                                </div>
                            @endif
                        </div>

                        <!-- Respuesta oficial si existe -->
                        @if($review->admin_reply)
                            <div class="bg-indigo-50/70 dark:bg-indigo-950/30 border-l-4 border-indigo-500 rounded-r-xl px-3.5 py-2.5 text-xs">
                                <span class="font-extrabold text-indigo-700 dark:text-indigo-300 block mb-0.5">💬 Respuesta de {{ $bInfo['name'] }}:</span>
                                <p class="text-gray-700 dark:text-slate-300 whitespace-pre-line">{{ $review->admin_reply }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Barra de acciones -->
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-gray-100 dark:border-slate-800">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if($review->status !== 'approved')
                                <button type="button" wire:click="approveReview({{ $review->id }})" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-3 py-1.5 rounded-xl shadow-2xs transition cursor-pointer">
                                    ✅ Publicar en Web
                                </button>
                            @else
                                <button type="button" wire:click="hideReview({{ $review->id }})" class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold px-2.5 py-1.5 rounded-xl transition cursor-pointer">
                                    👁️ Ocultar
                                </button>
                            @endif

                            <button type="button" wire:click="openSocialCardModal({{ $review->id }})" class="bg-gradient-to-r from-fuchsia-600 to-pink-600 hover:from-fuchsia-700 hover:to-pink-700 text-white text-xs font-extrabold px-3 py-1.5 rounded-xl shadow-2xs transition cursor-pointer">
                                🎨 Tarjeta Redes
                            </button>

                            <button type="button" wire:click="openReplyModal({{ $review->id }})" class="bg-indigo-50 dark:bg-indigo-950/60 hover:bg-indigo-100 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800 text-xs font-bold px-2.5 py-1.5 rounded-xl transition cursor-pointer">
                                💬 {{ $review->admin_reply ? 'Editar Respuesta' : 'Responder' }}
                            </button>
                        </div>

                        <div class="flex items-center gap-1">
                            <button type="button" wire:click="toggleFeatured({{ $review->id }})" class="p-1.5 rounded-lg border {{ $review->is_featured ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-gray-50 dark:bg-slate-800 text-gray-500 border-gray-200 dark:border-slate-700 hover:text-indigo-600' }} text-xs cursor-pointer" title="Destacar primero en la web">
                                📌
                            </button>
                            <button type="button" wire:click="openEditModal({{ $review->id }})" class="p-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 text-xs cursor-pointer" title="Editar">
                                ✏️
                            </button>
                            <button type="button" wire:click="deleteReview({{ $review->id }})" wire:confirm="¿Eliminar permanentemente esta reseña de '{{ $review->author_name }}'?" class="p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 text-xs cursor-pointer" title="Eliminar">
                                🗑️
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-10 text-center space-y-3">
                    <span class="text-4xl block">⭐</span>
                    <h3 class="text-base font-extrabold text-gray-900 dark:text-white">Todavía no han entrado reseñas en esta vista</h3>
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 max-w-lg mx-auto">
                        Tus clientes las rellenan desde su móvil en 1 minuto mediante un enlace privado (y si dan 4-5 ⭐ se les copia automáticamente para pegarla en Bodas.net o Google). Pulsa abajo para enviárselo a tus eventos ya realizados:
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                        <button type="button" wire:click="setActiveTab('request')" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-slate-950 font-black text-xs px-5 py-2.5 rounded-xl shadow-sm cursor-pointer">
                            📨 Pedir Valoración a mis Clientes →
                        </button>
                        <button type="button" wire:click="openCreateModal('bodas_net')" class="inline-flex items-center gap-1.5 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 font-bold text-xs px-4 py-2.5 rounded-xl cursor-pointer">
                            ➕ Importar una que ya tengo en Bodas.net
                        </button>
                    </div>
                </div>
            @endforelse
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- PESTAÑA 2: ENLACES DE BODAS.NET, GOOGLE REVIEWS Y REDES                -->
    <!-- ====================================================================== -->
    @if($activeTab === 'settings')
        <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-6 max-w-4xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-slate-800 pb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-gray-900 dark:text-white">💍 Puente automático a Bodas.net y Google Reviews</h2>
                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                        Cuando un cliente deje 4 o 5 estrellas, le aparecerá un botón de <strong>1 clic</strong> que copia su comentario automáticamente y le abre vuestra página de Bodas.net o Google para pegarlo en 5 segundos.
                    </p>
                </div>

                <!-- Selector de Marca -->
                <div class="flex items-center gap-1.5 bg-gray-100 dark:bg-slate-950 p-1 rounded-xl shrink-0">
                    @foreach($brands as $bKey => $bDef)
                        <button type="button" wire:click="loadBrandSettings('{{ $bKey }}')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer {{ $settingsBrand === $bKey ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-xs' : 'text-gray-500 dark:text-slate-400' }}">
                            {{ $bDef['icon'] }} {{ $bDef['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <form wire:submit.prevent="saveBrandSettings" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                            💍 Enlace directo de "Pedir Opinión" en Bodas.net
                        </label>
                        <input type="url" wire:model="cfg_bodas_net_url" placeholder="https://www.bodas.net/shared/rate/..." class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                        <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-1">
                            Lo encuentras en tu panel de empresas de Bodas.net → <strong>Opiniones → Pedir opiniones → Copiar enlace</strong>.
                        </p>
                        @error('cfg_bodas_net_url') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                            🔗 URL de vuestro Escaparate en Bodas.net <span class="font-normal text-gray-400">(opcional, para enlazar el sello en vuestro widget)</span>
                        </label>
                        <input type="url" wire:model="cfg_bodas_net_profile_url" placeholder="https://www.bodas.net/musica/nunez-and-son--e..." class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                        @error('cfg_bodas_net_profile_url') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                            🔍 Enlace directo para dejar reseña en Google (Google Business Profile)
                        </label>
                        <input type="url" wire:model="cfg_google_review_url" placeholder="https://g.page/r/XXXXX/review" class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                        <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-1">
                            Lo obtienes buscando tu empresa en Google → <strong>Solicitar reseñas → Copiar enlace</strong>.
                        </p>
                        @error('cfg_google_review_url') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                            📸 Usuario de Instagram (aparece en las tarjetas gráficas)
                        </label>
                        <input type="text" wire:model="cfg_instagram_handle" placeholder="@nunezandson" class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                            🏷️ Hashtags por defecto para redes sociales
                        </label>
                        <input type="text" wire:model="cfg_default_hashtags" placeholder="#NunezAndSon #DJBodas #BodasLaRioja" class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                    </div>
                </div>

                <label class="flex items-start gap-2.5 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 rounded-2xl p-4 cursor-pointer">
                    <input type="checkbox" wire:model="cfg_auto_approve_five_stars" class="mt-0.5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-xs text-gray-700 dark:text-slate-300">
                        <strong class="block text-gray-900 dark:text-white">Auto-publicar automáticamente las reseñas de 5 estrellas</strong>
                        Si está desactivado (recomendado), todas las reseñas pasarán primero a <em>Pendientes</em> para que las aprobéis manualmente con 1 clic. Las reseñas de 1 a 4 estrellas <strong>siempre</strong> requieren aprobación manual.
                    </span>
                </label>

                <!-- CONEXIÓN DIRECTA META GRAPH API (INSTAGRAM BUSINESS & FACEBOOK PAGES) -->
                <div class="pt-5 border-t border-gray-200 dark:border-slate-800 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                                <span>🤖</span>
                                <span>Publicación Directa en Instagram Business y Facebook (Meta Graph API)</span>
                            </h3>
                            <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-0.5">
                                Opcional: si introduces tus credenciales de Meta Developers, podrás publicar las tarjetas de reseñas con 1 clic directamente en tu Página de Facebook y Feed/Stories de Instagram.
                            </p>
                        </div>
                        <button type="button" wire:click="testMetaConnection" wire:loading.attr="disabled" class="inline-flex items-center gap-1.5 bg-slate-900 dark:bg-slate-800 hover:bg-indigo-600 text-white font-bold text-xs px-3.5 py-2 rounded-xl border border-slate-700 transition cursor-pointer shrink-0">
                            <span wire:loading.remove wire:target="testMetaConnection">🔌 Probar Conexión Meta</span>
                            <span wire:loading wire:target="testMetaConnection">⏳ Comprobando...</span>
                        </button>
                    </div>

                    @if($metaTestResult)
                        <div class="p-3 rounded-xl text-xs font-bold border {{ $metaTestOk ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-800 dark:text-rose-300 border-rose-200 dark:border-rose-800' }}">
                            {{ $metaTestResult }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                                📘 Facebook Page ID
                            </label>
                            <input type="text" wire:model="cfg_meta_page_id" placeholder="Ej: 104928374650123" class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white font-mono">
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                                📸 Instagram Business Account ID
                            </label>
                            <input type="text" wire:model="cfg_meta_instagram_id" placeholder="Ej: 17841405793187218" class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white font-mono">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-extrabold text-gray-700 dark:text-slate-200 mb-1.5">
                                🔑 Meta Page Access Token (permisos: <code class="text-[11px]">pages_manage_posts</code>, <code class="text-[11px]">instagram_basic</code>, <code class="text-[11px]">instagram_content_publish</code>)
                            </label>
                            <input type="password" wire:model="cfg_meta_access_token" placeholder="EAA..." class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white font-mono">
                            <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-1">
                                Consejo: si pones primero solo el <strong>Facebook Page ID</strong> y el <strong>Access Token</strong> y pulsas <em>Probar Conexión</em>, el sistema detectará automáticamente tu <strong>Instagram Business Account ID</strong> si la cuenta está vinculada.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm px-6 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                        💾 Guardar Configuración de {{ $brands[$settingsBrand]['name'] ?? $settingsBrand }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- PESTAÑA 3: WIDGET PARA TU WEB + ENLACE GENERAL                         -->
    <!-- ====================================================================== -->
    @if($activeTab === 'widget')
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <!-- Panel de configuración y códigos -->
            <div class="xl:col-span-5 space-y-4">
                <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-4">
                    <h2 class="text-base font-extrabold text-gray-900 dark:text-white">🌐 Personalizar Widget para tu Web</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Marca</label>
                            <select wire:model.live="widgetBrand" class="w-full px-3 py-2 text-xs font-bold bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                @foreach($brands as $bKey => $bDef)
                                    <option value="{{ $bKey }}">{{ $bDef['icon'] }} {{ $bDef['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Estilo Visual</label>
                            <select wire:model.live="widgetTheme" class="w-full px-3 py-2 text-xs font-bold bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                <option value="dark">🌙 Oscuro Elegante</option>
                                <option value="light">☀️ Claro / Blanco</option>
                            </select>
                        </div>
                    </div>

                    @php
                        $embedScriptCode = '<div id="ns-reviews-widget" data-brand="' . $widgetBrand . '" data-theme="' . $widgetTheme . '" data-limit="' . $widgetLimit . '"></div>' . "\n" . '<script src="' . $widgetScriptUrl . '" async></script>';
                        $embedIframeCode = '<iframe src="' . $widgetIframeUrl . '" style="width:100%;min-height:540px;border:0;border-radius:20px;" loading="lazy" title="Opiniones de Clientes"></iframe>';
                    @endphp

                    <!-- Opción 1: Script (Recomendado + SEO estrellas Google) -->
                    <div class="space-y-1.5" x-data="{ copied: false }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-emerald-600 dark:text-emerald-400">Opción 1: Script Inteligente + SEO Google (Recomendado)</span>
                            <button type="button"
                                    @click="navigator.clipboard.writeText($refs.scriptCode.value); copied = true; setTimeout(() => copied = false, 2500)"
                                    class="text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded-lg cursor-pointer">
                                <span x-show="!copied">📋 Copiar</span>
                                <span x-show="copied" x-cloak>✅ ¡Copiado!</span>
                            </button>
                        </div>
                        <textarea x-ref="scriptCode" readonly rows="3" class="w-full font-mono text-[11px] bg-slate-950 text-emerald-300 border border-slate-800 rounded-xl p-3">{{ $embedScriptCode }}</textarea>
                        <p class="text-[11px] text-gray-500 dark:text-slate-400">
                            Compatible con WordPress (bloque HTML personalizado / Elementor), HTML propio o Wix. Añade automáticamente los datos estructurados para mostrar estrellas en Google.
                        </p>
                    </div>

                    <!-- Opción 2: Iframe directo -->
                    <div class="space-y-1.5 pt-2 border-t border-gray-100 dark:border-slate-800" x-data="{ copied: false }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-gray-700 dark:text-slate-300">Opción 2: Iframe directo</span>
                            <button type="button"
                                    @click="navigator.clipboard.writeText($refs.iframeCode.value); copied = true; setTimeout(() => copied = false, 2500)"
                                    class="text-[11px] font-bold bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1 rounded-lg cursor-pointer">
                                <span x-show="!copied">📋 Copiar</span>
                                <span x-show="copied" x-cloak>✅ ¡Copiado!</span>
                            </button>
                        </div>
                        <textarea x-ref="iframeCode" readonly rows="3" class="w-full font-mono text-[11px] bg-slate-950 text-indigo-300 border border-slate-800 rounded-xl p-3">{{ $embedIframeCode }}</textarea>
                    </div>

                    <!-- Enlaces públicos directos -->
                    <div class="pt-3 border-t border-gray-100 dark:border-slate-800 space-y-2 text-xs">
                        <p class="font-extrabold text-gray-700 dark:text-slate-200">🔗 Enlaces Públicos Directos:</p>
                        <div class="flex items-center justify-between gap-2 bg-gray-50 dark:bg-slate-950 px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-800">
                            <span class="truncate text-gray-600 dark:text-slate-300"><strong>Página Opiniones:</strong> {{ $publicReviewsUrl }}</span>
                            <a href="{{ $publicReviewsUrl }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 font-bold shrink-0">Abrir ↗</a>
                        </div>
                        <div class="flex items-center justify-between gap-2 bg-gray-50 dark:bg-slate-950 px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-800">
                            <span class="truncate text-gray-600 dark:text-slate-300"><strong>Formulario Abierto:</strong> {{ $publicFormUrl }}</span>
                            <a href="{{ $publicFormUrl }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 font-bold shrink-0">Abrir ↗</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vista Previa en Vivo -->
            <div class="xl:col-span-7 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl p-4 sm:p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-gray-900 dark:text-white">👁️ Vista Previa en Vivo del Widget</h3>
                    <a href="{{ $widgetIframeUrl }}" target="_blank" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Abrir en pantalla completa ↗</a>
                </div>
                <iframe src="{{ $widgetIframeUrl }}" class="w-full h-[560px] rounded-2xl border border-gray-200 dark:border-slate-800"></iframe>
            </div>
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- MODAL CREAR / EDITAR RESEÑA (MANUAL / BODAS.NET / GOOGLE)              -->
    <!-- ====================================================================== -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
                <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-xs" wire:click="closeFormModal"></div>
                <div class="relative bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-5 sm:p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
                        <h3 class="text-base sm:text-lg font-extrabold text-gray-900 dark:text-white">
                            {{ $editingReviewId ? '✏️ Editar Reseña' : '➕ Añadir Reseña (Bodas.net / Google / Manual)' }}
                        </h3>
                        <button type="button" wire:click="closeFormModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-white text-lg cursor-pointer">✕</button>
                    </div>

                    <form wire:submit.prevent="saveReview" class="space-y-4 text-xs sm:text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Marca *</label>
                                <select wire:model="form_brand" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                    @foreach($brands as $bKey => $bDef)
                                        <option value="{{ $bKey }}">{{ $bDef['icon'] }} {{ $bDef['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Origen / Plataforma *</label>
                                <select wire:model="form_source" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                    @foreach($sources as $sKey => $sDef)
                                        <option value="{{ $sKey }}">{{ $sDef['icon'] }} {{ $sDef['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Nombre del Cliente / Pareja *</label>
                                <input type="text" wire:model="form_author_name" placeholder="Ej: Laura y Carlos" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                @error('form_author_name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Puntuación (1-5) *</label>
                                <div class="flex items-center gap-1.5 pt-1">
                                    @for($st = 1; $st <= 5; $st++)
                                        <button type="button" wire:click="$set('form_rating', {{ $st }})" class="text-2xl cursor-pointer {{ $st <= $form_rating ? 'text-amber-400' : 'text-gray-300 dark:text-slate-700' }}">★</button>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Lugar / Finca</label>
                                <input type="text" wire:model="form_event_location" placeholder="Ej: Finca Los Arcos, Logroño" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Fecha del Evento</label>
                                <input type="date" wire:model="form_event_date" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Vincular a un evento del panel (opcional)</label>
                            <select wire:model="form_event_id" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white text-xs">
                                <option value="">— Sin vincular a un evento específico —</option>
                                @foreach($recentEvents as $ev)
                                    <option value="{{ $ev->id }}">{{ $ev->name }} ({{ $ev->event_date ? $ev->event_date->format('d/m/Y') : 'S/F' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Titular (opcional)</label>
                            <input type="text" wire:model="form_title" placeholder="Ej: ¡Boda inolvidable!" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Comentario *</label>
                            <textarea wire:model="form_comment" rows="4" placeholder="Pega aquí la opinión del cliente..." class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white"></textarea>
                            @error('form_comment') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Estado</label>
                                <select wire:model="form_status" class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                                    <option value="approved">✅ Publicada en web</option>
                                    <option value="pending">⏳ Pendiente</option>
                                    <option value="hidden">👁️ Oculta</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Foto opcional</label>
                                <input type="file" wire:model="form_photo" accept="image/*" class="w-full text-xs text-gray-500 dark:text-slate-400">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1">Enlace a la opinión original (Bodas.net / Google) — Opcional</label>
                            <input type="url" wire:model="form_external_url" placeholder="https://www.bodas.net/..." class="w-full px-3 py-2 bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white">
                        </div>

                        <label class="flex items-center gap-2 text-xs font-bold text-gray-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" wire:model="form_is_featured" class="rounded border-gray-300 text-indigo-600">
                            <span>📌 Fijar como reseña destacada (aparece primero en la web)</span>
                        </label>

                        <div class="flex justify-end gap-2 pt-3 border-t border-gray-100 dark:border-slate-800">
                            <button type="button" wire:click="closeFormModal" class="px-4 py-2 rounded-xl text-xs font-bold bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300 cursor-pointer">Cancelar</button>
                            <button type="submit" class="px-5 py-2 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs cursor-pointer">💾 Guardar Reseña</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- MODAL RESPUESTA PÚBLICA                                                -->
    <!-- ====================================================================== -->
    @if($showReplyModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-xs" wire:click="$set('showReplyModal', false)"></div>
                <div class="relative bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl w-full max-w-lg p-6 shadow-2xl space-y-4">
                    <h3 class="text-base font-extrabold text-gray-900 dark:text-white">💬 Responder públicamente a la reseña</h3>
                    <textarea wire:model="reply_text" rows="4" placeholder="¡Mil gracias pareja! Fue un auténtico placer acompañaros en vuestro gran día..." class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-700 rounded-xl text-gray-900 dark:text-white"></textarea>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="$set('showReplyModal', false)" class="px-4 py-2 rounded-xl text-xs font-bold bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300 cursor-pointer">Cancelar</button>
                        <button type="button" wire:click="saveReply" class="px-5 py-2 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white cursor-pointer">Guardar Respuesta</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- MODAL ESTUDIO DE TARJETAS PARA REDES SOCIALES (INSTAGRAM STORY / POST) -->
    <!-- ====================================================================== -->
    @if($showSocialModal && $socialReviewData)
        <div class="fixed inset-0 z-50 overflow-y-auto"
             x-data="socialCardStudio(@js($socialReviewData))"
             x-init="$nextTick(() => renderCard())">
            <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
                <div class="fixed inset-0 bg-slate-950/85 backdrop-blur-sm" wire:click="closeSocialCardModal"></div>

                <div class="relative bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl w-full max-w-5xl max-h-[92vh] overflow-y-auto p-5 sm:p-6 shadow-2xl">
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3 mb-5">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                                <span>🎨</span>
                                <span>Generador de Tarjeta para Instagram / Facebook / WhatsApp</span>
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-slate-400">Personaliza el formato, descarga la imagen en HD o compártela directamente desde el móvil.</p>
                        </div>
                        <button type="button" wire:click="closeSocialCardModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-white text-xl cursor-pointer">✕</button>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <!-- Vista Previa Canvas -->
                        <div class="lg:col-span-6 flex flex-col items-center justify-center bg-slate-950/90 rounded-2xl p-4 border border-slate-800">
                            <canvas x-ref="canvas" class="max-h-[540px] w-auto rounded-2xl shadow-2xl border border-white/10"></canvas>
                        </div>

                        <!-- Controles y Copy -->
                        <div class="lg:col-span-6 space-y-4">
                            <!-- Formato -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-2">1. Formato de Imagen</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" @click="format = 'story'; renderCard()" :class="format === 'story' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-slate-700'" class="px-3 py-2.5 rounded-xl border text-xs font-bold transition cursor-pointer">
                                        📱 Story / Reel (9:16)
                                    </button>
                                    <button type="button" @click="format = 'post'; renderCard()" :class="format === 'post' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-slate-700'" class="px-3 py-2.5 rounded-xl border text-xs font-bold transition cursor-pointer">
                                        🖼️ Post Feed (4:5)
                                    </button>
                                </div>
                            </div>

                            <!-- Estilo -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-2">2. Estilo Visual</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button type="button" @click="theme = 'gold'; renderCard()" :class="theme === 'gold' ? 'ring-2 ring-amber-400 bg-slate-900 text-amber-300' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300'" class="px-2.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                                        ✨ Dorado Gala
                                    </button>
                                    <button type="button" @click="theme = 'neon'; renderCard()" :class="theme === 'neon' ? 'ring-2 ring-fuchsia-400 bg-indigo-950 text-fuchsia-300' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300'" class="px-2.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                                        🎧 Neón DJ
                                    </button>
                                    <button type="button" @click="theme = 'light'; renderCard()" :class="theme === 'light' ? 'ring-2 ring-indigo-500 bg-amber-50 text-slate-900' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300'" class="px-2.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                                        🤍 Editorial
                                    </button>
                                </div>
                            </div>

                            <!-- Foto de fondo opcional -->
                            <div class="bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 rounded-2xl p-3 flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-gray-700 dark:text-slate-300">📸 Foto de fondo (opcional)</span>
                                <div class="flex items-center gap-2">
                                    <label class="text-xs font-bold bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 px-3 py-1.5 rounded-lg cursor-pointer hover:bg-gray-100">
                                        Elegir foto
                                        <input type="file" accept="image/*" @change="loadLocalBg($event)" class="hidden">
                                    </label>
                                    <button type="button" x-show="bgImage" @click="bgImage = null; renderCard()" class="text-xs font-bold text-rose-500 cursor-pointer">Quitar</button>
                                </div>
                            </div>

                            <!-- Texto sugerido + hashtags -->
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <label class="text-xs font-extrabold uppercase tracking-wider text-gray-400">3. Texto y Hashtags para el Post</label>
                                    <button type="button" @click="copyCaption()" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer">
                                        <span x-show="!copiedCaption">📋 Copiar texto</span>
                                        <span x-show="copiedCaption" x-cloak>✅ ¡Copiado!</span>
                                    </button>
                                </div>
                                <textarea x-model="caption" rows="5" class="w-full text-xs bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 rounded-xl p-3 text-gray-800 dark:text-slate-200"></textarea>
                            </div>

                            <!-- Botones de descarga / compartir -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
                                <button type="button" @click="downloadPng()" class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-extrabold text-xs sm:text-sm shadow-md transition cursor-pointer">
                                    ⬇️ Descargar PNG HD
                                </button>
                                <button type="button" @click="shareNative()" class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-extrabold text-xs sm:text-sm shadow-md transition cursor-pointer">
                                    📱 Compartir desde Móvil
                                </button>
                            </div>

                            <!-- PUBLICACIÓN DIRECTA EN META (INSTAGRAM & FACEBOOK) -->
                            <div class="pt-3 border-t border-gray-200 dark:border-slate-800 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">4. Publicación Directa (API Meta)</span>
                                    @if(!($socialReviewData['facebook_ready'] ?? false) && !($socialReviewData['instagram_ready'] ?? false))
                                        <button type="button" wire:click="closeSocialCardModal(); setActiveTab('settings')" class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer">
                                            ⚙️ Configurar Meta →
                                        </button>
                                    @endif
                                </div>

                                @if(($socialReviewData['facebook_ready'] ?? false) || ($socialReviewData['instagram_ready'] ?? false))
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        @if($socialReviewData['instagram_ready'] ?? false)
                                            <button type="button"
                                                    @click="publishDirect('instagram')"
                                                    :disabled="publishing"
                                                    class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-fuchsia-600 via-pink-600 to-amber-500 hover:opacity-95 text-white font-extrabold text-xs shadow-sm transition cursor-pointer disabled:opacity-50">
                                                <span x-show="!publishing">📸 Publicar en Instagram (<span x-text="format === 'story' ? 'Story' : 'Feed'"></span>)</span>
                                                <span x-show="publishing" x-cloak>⏳ Publicando...</span>
                                            </button>
                                        @endif

                                        @if($socialReviewData['facebook_ready'] ?? false)
                                            <button type="button"
                                                    @click="publishDirect('facebook')"
                                                    :disabled="publishing"
                                                    class="w-full py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-sm transition cursor-pointer disabled:opacity-50">
                                                <span x-show="!publishing">📘 Publicar en Facebook</span>
                                                <span x-show="publishing" x-cloak>⏳ Publicando...</span>
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-[11px] text-gray-500 dark:text-slate-400 bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 rounded-xl p-2.5">
                                        Puedes descargar o compartir la imagen ya mismo. Si además quieres publicarla en 1 clic sin salir de la app, añade tus claves en <strong>Enlaces Bodas.net, Google & Redes → Meta Graph API</strong>.
                                    </p>
                                @endif

                                @if($socialPublishFeedback)
                                    <div class="p-2.5 rounded-xl text-xs font-bold border {{ $socialPublishOk ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800' }}">
                                        {{ $socialPublishFeedback }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@once
<script>
    function socialCardStudio(data) {
        return {
            data: data,
            format: 'story', // 'story' (1080x1920) | 'post' (1080x1350)
            theme: 'gold',   // 'gold' | 'neon' | 'light'
            caption: data.copy_text || '',
            copiedCaption: false,
            publishing: false,
            bgImage: null,

            init() {
                if (this.data.photo_url) {
                    const img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onload = () => {
                        this.bgImage = img;
                        this.renderCard();
                    };
                    img.src = this.data.photo_url;
                }
            },

            loadLocalBg(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        this.bgImage = img;
                        this.renderCard();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            },

            wrapText(ctx, text, maxWidth) {
                const words = (text || '').split(/\s+/);
                const lines = [];
                let line = '';
                for (let n = 0; n < words.length; n++) {
                    const testLine = line ? (line + ' ' + words[n]) : words[n];
                    if (ctx.measureText(testLine).width > maxWidth && line) {
                        lines.push(line);
                        line = words[n];
                    } else {
                        line = testLine;
                    }
                }
                if (line) lines.push(line);
                return lines;
            },

            renderCard() {
                const canvas = this.$refs.canvas;
                if (!canvas) return;
                const W = 1080;
                const H = this.format === 'story' ? 1920 : 1350;
                canvas.width = W;
                canvas.height = H;
                const ctx = canvas.getContext('2d');

                // 1. Fondo base según tema
                if (this.theme === 'gold') {
                    const grad = ctx.createLinearGradient(0, 0, W, H);
                    grad.addColorStop(0, '#070b14');
                    grad.addColorStop(0.5, '#111827');
                    grad.addColorStop(1, '#1b1309');
                    ctx.fillStyle = grad;
                    ctx.fillRect(0, 0, W, H);
                } else if (this.theme === 'neon') {
                    const grad = ctx.createLinearGradient(0, 0, W, H);
                    grad.addColorStop(0, '#0f0c29');
                    grad.addColorStop(0.5, '#302b63');
                    grad.addColorStop(1, '#24243e');
                    ctx.fillStyle = grad;
                    ctx.fillRect(0, 0, W, H);
                } else {
                    const grad = ctx.createLinearGradient(0, 0, 0, H);
                    grad.addColorStop(0, '#fffdf9');
                    grad.addColorStop(1, '#f3efe6');
                    ctx.fillStyle = grad;
                    ctx.fillRect(0, 0, W, H);
                }

                // 2. Foto de fondo (si existe) con overlay elegante
                if (this.bgImage) {
                    const imgRatio = this.bgImage.width / this.bgImage.height;
                    const canvasRatio = W / H;
                    let dw = W, dh = H, dx = 0, dy = 0;
                    if (imgRatio > canvasRatio) {
                        dw = H * imgRatio;
                        dx = -(dw - W) / 2;
                    } else {
                        dh = W / imgRatio;
                        dy = -(dh - H) / 2;
                    }
                    ctx.save();
                    ctx.globalAlpha = this.theme === 'light' ? 0.18 : 0.32;
                    ctx.drawImage(this.bgImage, dx, dy, dw, dh);
                    ctx.restore();

                    ctx.fillStyle = this.theme === 'light' ? 'rgba(255,253,249,0.55)' : 'rgba(6,10,20,0.68)';
                    ctx.fillRect(0, 0, W, H);
                }

                const isLight = this.theme === 'light';
                const accent = this.theme === 'neon' ? '#f472b6' : '#f59e0b';
                const textPrimary = isLight ? '#0f172a' : '#ffffff';
                const textSecondary = isLight ? '#475569' : '#cbd5e1';

                // 3. Marco decorativo elegante
                ctx.strokeStyle = isLight ? 'rgba(180, 145, 70, 0.35)' : (this.theme === 'neon' ? 'rgba(244, 114, 182, 0.35)' : 'rgba(245, 158, 11, 0.38)');
                ctx.lineWidth = 3;
                ctx.strokeRect(56, 56, W - 112, H - 112);

                // 4. Cabecera Marca
                ctx.textAlign = 'center';
                ctx.fillStyle = accent;
                ctx.font = '800 32px "Plus Jakarta Sans", sans-serif';
                ctx.fillText((this.data.brand_name || 'NÚÑEZ AND SON').toUpperCase(), W / 2, this.format === 'story' ? 190 : 155);

                ctx.fillStyle = textSecondary;
                ctx.font = '600 22px "Plus Jakarta Sans", sans-serif';
                ctx.fillText((this.data.brand_subtitle || 'DJ & SONIDO PARA EVENTOS').toUpperCase(), W / 2, this.format === 'story' ? 235 : 195);

                // 5. Estrellas doradas
                const stars = '★'.repeat(this.data.rating || 5) + '☆'.repeat(5 - (this.data.rating || 5));
                ctx.fillStyle = '#fbbf24';
                ctx.font = '700 68px sans-serif';
                ctx.fillText(stars, W / 2, this.format === 'story' ? 390 : 310);

                // Comillas decorativas
                ctx.fillStyle = accent;
                ctx.globalAlpha = 0.28;
                ctx.font = '900 180px Georgia, serif';
                ctx.fillText('“', W / 2, this.format === 'story' ? 540 : 445);
                ctx.globalAlpha = 1;

                // 6. Comentario auto-ajustable
                let rawComment = (this.data.comment || '').trim();
                if (rawComment.length > 360) {
                    rawComment = rawComment.substring(0, 357).trim() + '…';
                }
                const fontSize = rawComment.length > 240 ? 34 : (rawComment.length > 140 ? 40 : 46);
                const lineHeight = Math.round(fontSize * 1.48);
                ctx.font = `600 ${fontSize}px "Plus Jakarta Sans", sans-serif`;
                const lines = this.wrapText(ctx, `“${rawComment}”`, W - 210);

                const totalTextHeight = lines.length * lineHeight;
                const centerY = this.format === 'story' ? 980 : 730;
                let startY = centerY - (totalTextHeight / 2) + fontSize;

                ctx.fillStyle = textPrimary;
                lines.forEach((line, idx) => {
                    ctx.fillText(line, W / 2, startY + (idx * lineHeight));
                });

                // 7. Línea separadora y firma de los novios
                const footerBaseY = this.format === 'story' ? 1520 : 1085;
                ctx.strokeStyle = accent;
                ctx.lineWidth = 4;
                ctx.beginPath();
                ctx.moveTo(W / 2 - 70, footerBaseY - 75);
                ctx.lineTo(W / 2 + 70, footerBaseY - 75);
                ctx.stroke();

                ctx.fillStyle = textPrimary;
                ctx.font = '800 40px "Plus Jakarta Sans", sans-serif';
                ctx.fillText(this.data.author_name || 'Clientes Felices', W / 2, footerBaseY);

                const metaParts = [];
                if (this.data.event_location) metaParts.push('📍 ' + this.data.event_location);
                if (this.data.event_date) metaParts.push(this.data.event_date);
                if (metaParts.length > 0) {
                    ctx.fillStyle = textSecondary;
                    ctx.font = '600 25px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText(metaParts.join('  •  '), W / 2, footerBaseY + 46);
                }

                // 8. Handle Instagram abajo del todo
                ctx.fillStyle = accent;
                ctx.font = '800 26px "Plus Jakarta Sans", sans-serif';
                ctx.fillText(this.data.instagram_handle || '@nunezandson', W / 2, H - 105);
            },

            downloadPng() {
                const canvas = this.$refs.canvas;
                if (!canvas) return;
                const link = document.createElement('a');
                const safeAuthor = (this.data.author_name || 'resena').toLowerCase().replace(/[^a-z0-9]+/g, '-');
                link.download = `resena-${safeAuthor}-${this.format}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            },

            async shareNative() {
                const canvas = this.$refs.canvas;
                if (!canvas) return;
                this.copyCaption();
                if (navigator.share && canvas.toBlob) {
                    canvas.toBlob(async (blob) => {
                        if (!blob) return this.downloadPng();
                        const file = new File([blob], `resena-${this.format}.png`, { type: 'image/png' });
                        try {
                            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                                await navigator.share({
                                    title: 'Nueva Reseña ' + (this.data.brand_name || ''),
                                    text: this.caption,
                                    files: [file],
                                });
                                return;
                            }
                        } catch (e) {}
                        this.downloadPng();
                    }, 'image/png');
                } else {
                    this.downloadPng();
                }
            },

            copyCaption() {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(this.caption).catch(() => {});
                }
                this.copiedCaption = true;
                setTimeout(() => { this.copiedCaption = false; }, 2500);
            },

            async publishDirect(platform) {
                const canvas = this.$refs.canvas;
                if (!canvas || this.publishing) return;
                this.publishing = true;
                try {
                    const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                    const asStory = this.format === 'story';
                    await this.$wire.publishSocialCard(this.data.id, platform, dataUrl, this.caption, asStory);
                } finally {
                    this.publishing = false;
                }
            }
        };
    }
</script>
@endonce
