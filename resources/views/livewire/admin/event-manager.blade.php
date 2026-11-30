<div>
    <!-- Flash Messages (Inline Alert) -->
    @if (session()->has('message'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-5 rounded-2xl shadow-xs flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-lg">✅</span>
                <span class="text-xs sm:text-sm font-bold">{{ session('message') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-black p-1 text-sm">&times;</button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 mb-5 rounded-2xl shadow-xs flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-lg">⚠️</span>
                <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-black p-1 text-sm">&times;</button>
        </div>
    @endif

    <!-- Header Actions -->
    <div class="mb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-gray-800 dark:text-white tracking-tight">Próximos Eventos</h2>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">Planificación, asignación de DJ / Asistente y seguimiento integral.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <button type="button" wire:click="openFairModal" class="flex-1 sm:flex-none bg-gradient-to-r from-amber-500 to-rose-600 hover:from-amber-600 hover:to-rose-700 text-white font-extrabold py-2.5 px-4 rounded-xl shadow-md shadow-rose-500/20 text-xs sm:text-sm transition flex items-center justify-center gap-2 cursor-pointer">
                <span>🎪</span>
                <span>Feria de Novios (Masivo)</span>
            </button>
            <button type="button" wire:click="syncEmailLeads" wire:loading.attr="disabled" class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 disabled:opacity-60 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-emerald-600/20 text-xs sm:text-sm transition flex items-center justify-center gap-2 cursor-pointer">
                <span wire:loading.remove wire:target="syncEmailLeads">📩</span>
                <span wire:loading wire:target="syncEmailLeads" class="animate-spin">🔄</span>
                <span wire:loading.remove wire:target="syncEmailLeads">Sincronizar Leads</span>
                <span wire:loading wire:target="syncEmailLeads">Sincronizando...</span>
            </button>
            <button wire:click="openCreateModal" class="flex-1 sm:flex-none bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold py-2.5 px-5 rounded-xl shadow-md shadow-indigo-600/20 text-xs sm:text-sm transition flex items-center justify-center gap-2 cursor-pointer">
                <span>➕</span>
                <span>Nuevo Evento</span>
            </button>
        </div>
    </div>

    <!-- ALERTA GLOBAL DE SEGUIMIENTO (SI HAY EVENTOS SIN RESPUESTA) -->
    @if(($urgentNoResponseCount ?? 0) > 0)
        <div class="bg-gradient-to-r from-purple-50 via-rose-50 to-amber-50 dark:from-purple-950/40 dark:via-rose-950/40 dark:to-slate-900 border border-purple-200 dark:border-purple-800 p-4 mb-5 rounded-2xl shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="text-2xl p-2 bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300 rounded-xl shrink-0">⏳</span>
                <div>
                    <h4 class="text-xs sm:text-sm font-extrabold text-purple-950 dark:text-purple-200 flex items-center gap-2">
                        <span>Tienes {{ $urgentNoResponseCount }} {{ $urgentNoResponseCount === 1 ? 'cliente sin respuesta que requiere' : 'clientes sin respuesta que requieren' }} reactivación</span>
                        <span class="text-[10px] bg-rose-600 text-white font-black px-2 py-0.5 rounded-full uppercase tracking-wider animate-pulse">¡Atención!</span>
                    </h4>
                    <p class="text-[11px] text-purple-800 dark:text-purple-300 mt-0.5">Llevan más de 2 días sin contestar tras el presupuesto. Envía un WhatsApp táctico con psicología inversa para saber si cerramos la fecha.</p>
                </div>
            </div>
            <button type="button" wire:click="setStatusFilter('no_response')" class="w-full sm:w-auto bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-xs whitespace-nowrap transition cursor-pointer">
                Filtrar Sin Respuesta →
            </button>
        </div>
    @endif

    <!-- ALERTA GLOBAL DE EVENTOS EN ESPERA CON MÁS DE 30 DÍAS (FIN DE PLAZO DE PRESUPUESTO) -->
    @if(($expiredOnHoldCount ?? 0) > 0)
        <div class="bg-gradient-to-r from-amber-50 via-orange-50 to-rose-50 dark:from-amber-950/40 dark:via-orange-950/40 dark:to-slate-900 border border-amber-300 dark:border-amber-700 p-4 mb-5 rounded-2xl shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="text-2xl p-2 bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 rounded-xl shrink-0">⌛</span>
                <div>
                    <h4 class="text-xs sm:text-sm font-extrabold text-amber-950 dark:text-amber-200 flex items-center gap-2">
                        <span>Tienes {{ $expiredOnHoldCount }} {{ $expiredOnHoldCount === 1 ? 'evento en espera con más de 30 días en pausa' : 'eventos en espera con más de 30 días en pausa' }}</span>
                        <span class="text-[10px] bg-amber-600 text-white font-black px-2 py-0.5 rounded-full uppercase tracking-wider">Plazo 30d cumplido</span>
                    </h4>
                    <p class="text-[11px] text-amber-800 dark:text-amber-300 mt-0.5">Envíales el aviso de finalización del plazo del presupuesto por si más adelante desean solicitar uno nuevo con las tarifas vigentes.</p>
                </div>
            </div>
            <button type="button" wire:click="setStatusFilter('on_hold')" class="w-full sm:w-auto bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-xs whitespace-nowrap transition cursor-pointer">
                Ver En Espera (+30d) →
            </button>
        </div>
    @endif

    <!-- ========================================================== -->
    <!-- BARRA DE BÚSQUEDA Y CONTROL (Buscador, Temporadas, Responsable y Vista) -->
    <!-- ========================================================== -->
    <div class="bg-white/90 dark:bg-slate-900/90 border border-gray-200 dark:border-slate-800 rounded-3xl p-3.5 sm:p-4 mb-4 shadow-sm backdrop-blur-xs space-y-3">
        <!-- Fila 1: Buscador en tiempo real + Selector de Modo de Vista -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
            <!-- Buscador Instantáneo -->
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 dark:text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text"
                       wire:model.live.debounce.250ms="search"
                       placeholder="Buscar por cliente, evento, lugar, fecha, teléfono, notas..."
                       class="w-full pl-10 pr-9 py-2.5 text-xs sm:text-sm bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 rounded-2xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" />
                @if(!empty($search))
                    <button type="button"
                            wire:click="clearSearch"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-slate-200 cursor-pointer text-xs"
                            title="Limpiar búsqueda">
                        ✕
                    </button>
                @endif
            </div>

            <!-- Conmutador de Modo de Vista (Auto, Tarjetas, Tabla) -->
            <div class="inline-flex items-center bg-gray-100 dark:bg-slate-950 p-1 rounded-2xl border border-gray-200 dark:border-slate-800 shrink-0 self-end sm:self-auto">
                <button type="button"
                        wire:click="setViewMode('auto')"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer flex items-center gap-1 {{ $view_mode === 'auto' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-xs' : 'text-gray-500 dark:text-slate-400 hover:text-gray-700' }}"
                        title="Adaptativo: Tarjetas en móvil y tabla en ordenador">
                    <span>📱 Auto</span>
                </button>
                <button type="button"
                        wire:click="setViewMode('cards')"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer flex items-center gap-1 {{ $view_mode === 'cards' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-xs' : 'text-gray-500 dark:text-slate-400 hover:text-gray-700' }}"
                        title="Ver siempre en tarjetas visuales">
                    <span>🗂️ Tarjetas</span>
                </button>
                <button type="button"
                        wire:click="setViewMode('table')"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer flex items-center gap-1 {{ $view_mode === 'table' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-xs' : 'text-gray-500 dark:text-slate-400 hover:text-gray-700' }}"
                        title="Ver siempre en tabla compacta">
                    <span>📄 Tabla</span>
                </button>
            </div>
        </div>

        <!-- Fila 2: Filtros de Temporada / Año y Responsable Comercial -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2.5 pt-2 border-t border-gray-100 dark:border-slate-800/80">
            <!-- Selector de Temporadas / Años -->
            <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none pb-1">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400 dark:text-slate-500 shrink-0 mr-1 flex items-center gap-1">
                    <span>📅</span> Temporada:
                </span>
                <button type="button"
                        wire:click="setYearFilter('all')"
                        class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $year_filter === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">
                    Todas ({{ $yearCounts['all'] ?? 0 }})
                </button>
                @foreach($availableYears as $yr)
                    <button type="button"
                            wire:click="setYearFilter('{{ $yr }}')"
                            class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1 {{ $year_filter == $yr ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">
                        <span>{{ $yr }}</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $year_filter == $yr ? 'bg-white/20 text-white font-black' : 'font-extrabold opacity-75' }}">
                            {{ $yearCounts[$yr] ?? 0 }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Selector de "Atendido por" -->
            <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none pb-1">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400 dark:text-slate-500 shrink-0 mr-1 flex items-center gap-1">
                    <span>👤</span> Atendido por:
                </span>
                <button type="button"
                        wire:click="setManagerFilter('all')"
                        class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $manager_filter === 'all' ? 'bg-purple-600 text-white shadow-xs' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">
                    Todos
                </button>
                <button type="button"
                        wire:click="setManagerFilter('Miguel')"
                        class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1 {{ $manager_filter === 'Miguel' ? 'bg-purple-600 text-white shadow-xs' : 'bg-purple-50 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300 hover:bg-purple-100 border border-purple-200 dark:border-purple-800' }}">
                    <span>👑 Miguel</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $manager_filter === 'Miguel' ? 'bg-white/20 text-white font-black' : 'font-extrabold opacity-75' }}">
                        {{ $managerCounts['Miguel'] ?? 0 }}
                    </span>
                </button>
                <button type="button"
                        wire:click="setManagerFilter('Fran')"
                        class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1 {{ $manager_filter === 'Fran' ? 'bg-purple-600 text-white shadow-xs' : 'bg-purple-50 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300 hover:bg-purple-100 border border-purple-200 dark:border-purple-800' }}">
                    <span>🎧 Fran</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $manager_filter === 'Fran' ? 'bg-white/20 text-white font-black' : 'font-extrabold opacity-75' }}">
                        {{ $managerCounts['Fran'] ?? 0 }}
                    </span>
                </button>
                <button type="button"
                        wire:click="setManagerFilter('Ezequiel')"
                        class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1 {{ $manager_filter === 'Ezequiel' ? 'bg-purple-600 text-white shadow-xs' : 'bg-purple-50 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300 hover:bg-purple-100 border border-purple-200 dark:border-purple-800' }}">
                    <span>🎩 Ezequiel</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $manager_filter === 'Ezequiel' ? 'bg-white/20 text-white font-black' : 'font-extrabold opacity-75' }}">
                        {{ $managerCounts['Ezequiel'] ?? 0 }}
                    </span>
                </button>
            </div>
        </div>

        <!-- Indicador de filtros activos si hay búsqueda o filtros aplicados -->
        @if(!empty($search) || $year_filter !== 'all' || $manager_filter !== 'all' || $source_filter !== 'all' || $status_filter !== 'all')
            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-100 dark:border-slate-800/80 text-xs text-gray-500 dark:text-slate-400">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="font-extrabold text-gray-700 dark:text-slate-300">Filtros activos:</span>
                    @if(!empty($search))
                        <span class="bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 px-2 py-0.5 rounded-lg border border-indigo-200 dark:border-indigo-800 font-semibold inline-flex items-center gap-1">
                            🔍 "{{ $search }}"
                            <button type="button" wire:click="clearSearch" class="hover:text-indigo-900 cursor-pointer">✕</button>
                        </span>
                    @endif
                    @if($year_filter !== 'all')
                        <span class="bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 px-2 py-0.5 rounded-lg border border-indigo-200 dark:border-indigo-800 font-semibold inline-flex items-center gap-1">
                            📅 {{ $year_filter }}
                            <button type="button" wire:click="setYearFilter('all')" class="hover:text-indigo-900 cursor-pointer">✕</button>
                        </span>
                    @endif
                    @if($manager_filter !== 'all')
                        <span class="bg-purple-50 dark:bg-purple-950/50 text-purple-700 dark:text-purple-300 px-2 py-0.5 rounded-lg border border-purple-200 dark:border-purple-800 font-semibold inline-flex items-center gap-1">
                            👤 {{ $manager_filter }}
                            <button type="button" wire:click="setManagerFilter('all')" class="hover:text-purple-900 cursor-pointer">✕</button>
                        </span>
                    @endif
                    @if($source_filter !== 'all')
                        <span class="bg-fuchsia-50 dark:bg-fuchsia-950/50 text-fuchsia-700 dark:text-fuchsia-300 px-2 py-0.5 rounded-lg border border-fuchsia-200 dark:border-fuchsia-800 font-semibold inline-flex items-center gap-1">
                            🎯 {{ $source_filter }}
                            <button type="button" wire:click="setSourceFilter('all')" class="hover:text-fuchsia-900 cursor-pointer">✕</button>
                        </span>
                    @endif
                    @if($status_filter !== 'all')
                        <span class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-lg border border-slate-200 dark:border-slate-700 font-semibold inline-flex items-center gap-1">
                            ⚡ {{ $status_filter }}
                            <button type="button" wire:click="setStatusFilter('all')" class="hover:text-slate-900 cursor-pointer">✕</button>
                        </span>
                    @endif
                    <button type="button" wire:click="resetAllFilters" class="text-indigo-600 dark:text-indigo-400 hover:underline font-bold text-[11px] ml-1 cursor-pointer">
                        Restablecer todos
                    </button>
                </div>
                <span class="text-[11px] font-bold text-gray-600 dark:text-slate-300">
                    {{ $events->count() }} {{ $events->count() === 1 ? 'evento encontrado' : 'eventos encontrados' }}
                </span>
            </div>
        @endif
    </div>

    <!-- FILTROS RÁPIDOS POR ESTADO + INTERRUPTORES (SWITCHES) PARA OCULTAR/MOSTRAR COMPLETADOS Y CANCELADOS -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-4 w-full">
        <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none pb-1">
            <button type="button" wire:click="setStatusFilter('all')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $status_filter === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-gray-600 dark:text-gray-300 hover:bg-gray-100 border border-gray-200 dark:border-slate-700' }}">
                {{ (!$show_completed && !$show_cancelled) ? 'Activos' : 'Todos' }} ({{ $statusCounts['all'] ?? 0 }})
            </button>
            <button type="button" wire:click="setStatusFilter('no_response')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1.5 {{ $status_filter === 'no_response' ? 'bg-purple-600 text-white shadow-xs' : 'bg-purple-50 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300 hover:bg-purple-100 border border-purple-200 dark:border-purple-800' }}">
                <span>⏳ Sin Respuesta</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ ($statusCounts['no_response'] ?? 0) > 0 ? 'bg-purple-200 dark:bg-purple-800 text-purple-900 dark:text-white font-black' : 'opacity-60' }}">{{ $statusCounts['no_response'] ?? 0 }}</span>
            </button>
            <button type="button" wire:click="setStatusFilter('on_hold')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1.5 {{ $status_filter === 'on_hold' ? 'bg-cyan-600 text-white shadow-xs' : 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-800 dark:text-cyan-300 hover:bg-cyan-100 border border-cyan-200 dark:border-cyan-800' }}">
                <span>⏸️ En Espera</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ ($statusCounts['on_hold'] ?? 0) > 0 ? 'bg-cyan-200 dark:bg-cyan-800 text-cyan-900 dark:text-white font-black' : 'opacity-60' }}">{{ $statusCounts['on_hold'] ?? 0 }}</span>
                @if(($expiredOnHoldCount ?? 0) > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[9px] bg-amber-500 text-white font-black" title="Con más de 30 días en pausa">+30d: {{ $expiredOnHoldCount }}</span>
                @endif
            </button>
            <button type="button" wire:click="setStatusFilter('confirmed')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $status_filter === 'confirmed' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-50 border border-gray-200 dark:border-slate-700' }}">
                🟢 Confirmados ({{ $statusCounts['confirmed'] ?? 0 }})
            </button>
            <button type="button" wire:click="setStatusFilter('draft')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $status_filter === 'draft' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-amber-800 dark:text-amber-300 hover:bg-amber-50 border border-gray-200 dark:border-slate-700' }}">
                📝 Borradores ({{ $statusCounts['draft'] ?? 0 }})
            </button>
            @if($show_completed || $status_filter === 'completed')
                <button type="button" wire:click="setStatusFilter('completed')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $status_filter === 'completed' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-blue-800 dark:text-blue-300 hover:bg-blue-50 border border-gray-200 dark:border-slate-700' }}">
                    🔵 Completados ({{ $statusCounts['completed'] ?? 0 }})
                </button>
            @endif
            @if($show_cancelled || in_array($status_filter, ['cancelled', 'rejected'], true))
                <button type="button" wire:click="setStatusFilter('cancelled')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ in_array($status_filter, ['cancelled', 'rejected'], true) ? 'bg-rose-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-rose-700 dark:text-rose-300 hover:bg-rose-50 border border-rose-200 dark:border-rose-800' }}">
                    🔴 Cancelados ({{ $statusCounts['cancelled'] ?? 0 }})
                </button>
            @endif
        </div>

        <!-- INTERRUPTORES (SWITCHES) PARA MOSTRAR / OCULTAR COMPLETADOS Y CANCELADOS -->
        <div class="flex flex-wrap items-center gap-3 bg-white/80 dark:bg-slate-900/90 border border-gray-200 dark:border-slate-800 px-3.5 py-2 rounded-2xl shadow-2xs shrink-0">
            <!-- Switch Completados -->
            <button type="button"
                    wire:click="toggleShowCompleted"
                    class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer select-none transition {{ $show_completed ? 'text-blue-700 dark:text-blue-300' : 'text-gray-500 dark:text-slate-400 hover:text-gray-700 dark:hover:text-slate-200' }}"
                    title="{{ $show_completed ? 'Ocultar eventos completados' : 'Mostrar eventos completados' }}">
                <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $show_completed ? 'bg-blue-600' : 'bg-gray-300 dark:bg-slate-700' }}">
                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition-transform duration-200 {{ $show_completed ? 'translate-x-4' : 'translate-x-1' }}"></span>
                </span>
                <span>🔵 Completados ({{ $statusCounts['completed'] ?? 0 }})</span>
            </button>

            <span class="h-4 w-px bg-gray-200 dark:bg-slate-800"></span>

            <!-- Switch Cancelados -->
            <button type="button"
                    wire:click="toggleShowCancelled"
                    class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer select-none transition {{ $show_cancelled ? 'text-rose-700 dark:text-rose-300' : 'text-gray-500 dark:text-slate-400 hover:text-gray-700 dark:hover:text-slate-200' }}"
                    title="{{ $show_cancelled ? 'Ocultar eventos cancelados' : 'Mostrar eventos cancelados' }}">
                <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $show_cancelled ? 'bg-rose-600' : 'bg-gray-300 dark:bg-slate-700' }}">
                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition-transform duration-200 {{ $show_cancelled ? 'translate-x-4' : 'translate-x-1' }}"></span>
                </span>
                <span>🔴 Cancelados ({{ $statusCounts['cancelled'] ?? 0 }})</span>
            </button>
        </div>
    </div>

    <!-- FILTRO RÁPIDO POR PROCEDENCIA / CANAL DE ENTRADA (LEAD SOURCE) -->
    <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none pb-2 mb-4 w-full">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400 dark:text-slate-500 shrink-0 mr-1 flex items-center gap-1">
            <span>🎯</span> Canal:
        </span>
        <button type="button" wire:click="setSourceFilter('all')" class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $source_filter === 'all' ? 'bg-fuchsia-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-gray-600 dark:text-gray-300 hover:bg-gray-100 border border-gray-200 dark:border-slate-700' }}">
            Todos ({{ $sourceCounts['all'] ?? 0 }})
        </button>
        @foreach($leadSources as $sKey => $sDef)
            @php
                $sCount = $sourceCounts[$sKey] ?? 0;
            @endphp
            @if($sCount > 0 || $source_filter === $sKey)
                <button type="button" wire:click="setSourceFilter('{{ $sKey }}')" class="px-2.5 py-1 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer flex items-center gap-1 {{ $source_filter === $sKey ? ($sDef['active_class'] ?? 'bg-indigo-600 text-white shadow-xs') : ($sDef['badge_class'] ?? 'bg-gray-50 border border-gray-200') }}">
                    <span>{{ $sDef['icon'] }}</span>
                    <span>{{ $sDef['short_label'] ?? $sDef['label'] }}</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $source_filter === $sKey ? 'bg-white/20 text-white font-black' : 'font-extrabold opacity-80' }}">
                        {{ $sCount }}
                    </span>
                </button>
            @endif
        @endforeach
        @if($source_filter !== 'all')
            <button type="button" wire:click="setSourceFilter('all')" class="text-[11px] text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 underline px-1 cursor-pointer" title="Limpiar filtro de canal">
                ✕ Quitar filtro
            </button>
        @endif
    </div>

    <!-- ========================================================== -->
    <!-- VISTA MÓVIL Y TABLET: TARJETAS RESPONSIVAS (O MODO TARJETAS) -->
    <!-- ========================================================== -->
    <div class="{{ $view_mode === 'cards' ? 'block' : ($view_mode === 'auto' ? 'block lg:hidden' : 'hidden') }} {{ $view_mode === 'cards' ? 'grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6' : 'space-y-3 mb-6' }}">
        @forelse($events as $event)
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-3.5 sm:p-4 border border-gray-200 dark:border-slate-800 shadow-sm hover:shadow-md transition space-y-3">
                
                <!-- Encabezado de Tarjeta: Bloque Calendario + Título y Badges -->
                <div class="flex items-start gap-3">
                    <!-- Bloque Calendario Visual -->
                    <div class="flex flex-col items-center justify-between w-14 sm:w-16 h-16 sm:h-18 bg-white dark:bg-slate-800 rounded-2xl border border-indigo-200/90 dark:border-indigo-900/60 shrink-0 text-center shadow-xs overflow-hidden">
                        <div class="w-full bg-indigo-600 dark:bg-indigo-500 text-white text-[9px] sm:text-[10px] font-black uppercase tracking-wider py-0.5 leading-tight">
                            {{ $event->event_date ? strtoupper(rtrim($event->event_date->translatedFormat('M'), '.')) : 'S/F' }}
                        </div>
                        <div class="flex-1 flex flex-col items-center justify-center py-0.5">
                            <span class="text-xl sm:text-2xl font-black text-gray-900 dark:text-white leading-none">
                                {{ $event->event_date ? $event->event_date->format('d') : '?' }}
                            </span>
                            <span class="text-[9px] font-bold text-gray-400 dark:text-slate-400 mt-0.5 leading-none">
                                {{ $event->event_date ? $event->event_date->format('Y') : '' }}
                            </span>
                        </div>
                    </div>

                    <!-- Título, Badges y Tipo -->
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('admin.events.show', $event->id) }}" class="group block">
                            <h3 class="font-extrabold text-sm sm:text-base text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 leading-snug transition flex items-center gap-1.5">
                                <span class="shrink-0">{{ $event->event_type_icon }}</span>
                                <span class="truncate">{{ $event->name }}</span>
                            </h3>
                        </a>

                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $event->status_badge_class }}">
                                {{ $event->status_icon }} {{ $event->status_label }}
                            </span>
                            @if($event->lead_source_info)
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $event->lead_source_info['badge_class'] }}" title="Canal: {{ $event->lead_source_info['label'] }}">
                                    {{ $event->lead_source_info['icon'] }} {{ $event->lead_source_info['short_label'] }}
                                </span>
                            @endif
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border bg-purple-50 dark:bg-purple-950/50 text-purple-900 dark:text-purple-200 border-purple-200 dark:border-purple-800" title="Atendido por {{ $event->manager_name }}">
                                {{ $event->manager_icon }} {{ $event->manager_name }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Avisos de Urgencia / Seguimiento -->
                @if($event->status === 'no_response')
                    <div class="flex flex-wrap items-center justify-between gap-2 bg-purple-50/80 dark:bg-purple-950/40 px-2.5 py-1.5 rounded-xl border border-purple-200 dark:border-purple-800/60">
                        <span class="text-[11px] font-semibold {{ $event->no_response_urgency_level === 'critical' ? 'text-rose-600 font-bold' : ($event->no_response_urgency_level === 'warning' ? 'text-amber-600 font-bold' : 'text-purple-700 dark:text-purple-300') }}">
                            ⏳ {{ $event->no_response_time_label }}
                        </span>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" wire:click="putEventOnHold({{ $event->id }})" class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-[10px] py-1 px-2 rounded-lg shadow-2xs transition inline-flex items-center gap-1 shrink-0 cursor-pointer" title="Pasar a En Espera (el cliente dijo que ya avisará)">
                                ⏸️ En Espera
                            </button>
                            @if($event->no_response_whatsapp_url)
                                <button type="button" onclick="window.open('{{ $event->no_response_whatsapp_url }}', '_blank')" wire:click="promptFollowup({{ $event->id }})" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-[11px] py-1 px-2.5 rounded-lg shadow-2xs transition inline-flex items-center gap-1 shrink-0 cursor-pointer">
                                    💬 Recordar
                                </button>
                            @else
                                <button type="button" wire:click="promptFollowup({{ $event->id }})" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-[11px] py-1 px-2.5 rounded-lg shadow-2xs transition inline-flex items-center gap-1 shrink-0 cursor-pointer">
                                    📧 Recordar Email
                                </button>
                            @endif
                        </div>
                    </div>
                @elseif($event->status === 'on_hold')
                    <div class="flex flex-wrap items-center justify-between gap-2 {{ $event->is_on_hold_expired ? 'bg-amber-50/90 dark:bg-amber-950/40 border-amber-300 dark:border-amber-800' : 'bg-cyan-50/80 dark:bg-cyan-950/40 border-cyan-200 dark:border-cyan-800/60' }} px-2.5 py-1.5 rounded-xl border">
                        <span class="text-[11px] font-bold {{ $event->is_on_hold_expired ? 'text-amber-800 dark:text-amber-300' : 'text-cyan-800 dark:text-cyan-300' }}">
                            ⏸️ {{ $event->on_hold_time_label }}
                            @if($event->is_on_hold_expired)
                                <span class="ml-1 text-[10px] bg-amber-600 text-white px-1.5 py-0.2 rounded font-black uppercase">Fin plazo 30d</span>
                            @endif
                        </span>
                        <div class="flex items-center gap-1 shrink-0">
                            @if($event->on_hold_expired_whatsapp_url)
                                <button type="button" onclick="window.open('{{ $event->on_hold_expired_whatsapp_url }}', '_blank')" wire:click="promptFollowup({{ $event->id }}, 'fin_plazo_presupuesto')" class="{{ $event->is_on_hold_expired ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-cyan-100 hover:bg-cyan-200 text-cyan-800 dark:bg-cyan-900/60 dark:text-cyan-200' }} font-extrabold text-[11px] py-1 px-2.5 rounded-lg shadow-2xs transition inline-flex items-center gap-1 shrink-0 cursor-pointer">
                                    ⌛ {{ $event->is_on_hold_expired ? 'Aviso Fin Plazo (30d)' : 'Aviso Fin Plazo' }}
                                </button>
                            @else
                                <button type="button" wire:click="promptFollowup({{ $event->id }}, 'fin_plazo_presupuesto')" class="{{ $event->is_on_hold_expired ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-cyan-100 hover:bg-cyan-200 text-cyan-800 dark:bg-cyan-900/60 dark:text-cyan-200' }} font-extrabold text-[11px] py-1 px-2.5 rounded-lg shadow-2xs transition inline-flex items-center gap-1 shrink-0 cursor-pointer">
                                    📧 {{ $event->is_on_hold_expired ? 'Email Fin Plazo (30d)' : 'Email Fin Plazo' }}
                                </button>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Detalles Rápidos: Lugar y Cliente con botones directos -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                    <!-- Lugar / Finca -->
                    <div class="bg-gray-50 dark:bg-slate-800/60 p-2.5 rounded-2xl border border-gray-100 dark:border-slate-800 flex items-center gap-2">
                        <span class="text-base shrink-0">📍</span>
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] text-gray-400 dark:text-gray-400 uppercase font-bold block">Lugar / Finca</span>
                            <span class="font-bold text-gray-800 dark:text-slate-200 truncate block" title="{{ $event->location }}">{{ $event->location ?: 'Por definir' }}</span>
                        </div>
                    </div>

                    <!-- Cliente con botones rápidos de contacto -->
                    <div class="bg-gray-50 dark:bg-slate-800/60 p-2.5 rounded-2xl border border-gray-100 dark:border-slate-800 flex items-center justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] text-gray-400 dark:text-gray-400 uppercase font-bold block">👤 Cliente</span>
                            <span class="font-bold text-gray-800 dark:text-slate-200 truncate block" title="{{ $event->client ? $event->client->name : 'Sin asignar' }}">
                                {{ $event->client ? $event->client->name : 'Sin asignar' }}
                            </span>
                        </div>
                        @if($event->client && $event->client->phone)
                            @php
                                $cPhone = preg_replace('/[^0-9]/', '', $event->client->phone);
                                if (strlen($cPhone) === 9 && in_array(substr($cPhone, 0, 1), ['6', '7'])) {
                                    $cPhone = '34' . $cPhone;
                                }
                            @endphp
                            <div class="flex items-center gap-1 shrink-0">
                                <a href="https://wa.me/{{ $cPhone }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 hover:bg-emerald-100 border border-emerald-300 dark:border-emerald-800 px-2 py-1 rounded-xl transition" title="Abrir chat de WhatsApp">
                                    💬 WA
                                </a>
                                <a href="tel:{{ $event->client->phone }}" class="inline-flex items-center text-[11px] font-bold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 border border-blue-300 dark:border-blue-800 px-2 py-1 rounded-xl transition" title="Llamar">
                                    📞
                                </a>
                            </div>
                        @elseif($event->client_contact_email)
                            <button type="button" wire:click="promptFollowup({{ $event->id }})" class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-950/60 hover:bg-indigo-100 border border-indigo-300 dark:border-indigo-800 px-2 py-1 rounded-xl transition shrink-0 cursor-pointer" title="{{ $event->client_contact_email }}">
                                📧 Email
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Montaje, Baile, Personal y Acciones Inferiores -->
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-gray-100 dark:border-slate-800/80">
                    <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                        @if($event->dj)
                            <span class="bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 font-bold px-2 py-0.5 rounded-lg border border-indigo-200 dark:border-indigo-900/60 inline-flex items-center gap-1">
                                🎧 {{ $event->dj->name }}
                            </span>
                        @endif
                        @php
                            $mobileAsts = $event->all_assistants;
                        @endphp
                        @if($mobileAsts->isNotEmpty())
                            <span class="bg-amber-50 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 font-bold px-2 py-0.5 rounded-lg border border-amber-200 dark:border-amber-900/60 inline-flex items-center gap-1" title="{{ $mobileAsts->pluck('name')->implode(', ') }}">
                                👷‍♂️ {{ $mobileAsts->pluck('name')->implode(', ') }}
                            </span>
                        @endif
                        @if($event->dance_start_time)
                            <span class="bg-purple-50 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300 font-bold px-2 py-0.5 rounded-lg border border-purple-200 dark:border-purple-900/50">
                                ⏰ {{ substr((string)$event->dance_start_time, 0, 5) }}h
                            </span>
                        @endif
                    </div>

                    <!-- Botón Principal Gestionar + Acciones Rápidas -->
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" wire:click="openEditModal({{ $event->id }})" class="p-2 rounded-xl bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-slate-700 text-xs transition cursor-pointer" title="Editar Evento">
                            ✏️
                        </button>
                        @if(auth()->user()->role === 'admin')
                            <button type="button" wire:click="deleteEvent({{ $event->id }})" wire:confirm="¿Estás seguro de que deseas eliminar permanentemente el evento '{{ $event->name }}'?" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-900/60 text-xs transition cursor-pointer" title="Eliminar Evento">
                                🗑️
                            </button>
                        @endif
                        <a href="{{ route('admin.events.show', $event->id) }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-xs px-3.5 py-2 rounded-xl shadow-xs transition">
                            <span>⚙️ Gestionar</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full p-8 text-center bg-white dark:bg-slate-900 rounded-3xl border border-gray-200 dark:border-slate-800 text-gray-500 dark:text-gray-400">
                <span class="text-4xl block mb-2">🔍</span>
                <p class="font-bold text-sm text-gray-800 dark:text-slate-200">No se han encontrado eventos con los filtros actuales</p>
                @if(!empty($search) || $year_filter !== 'all' || $manager_filter !== 'all' || $status_filter !== 'all' || $source_filter !== 'all')
                    <p class="text-xs text-gray-400 mt-1 mb-3">Prueba a buscar con otras palabras o restablece los filtros.</p>
                    <button type="button" wire:click="resetAllFilters" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs cursor-pointer">
                        Restablecer todos los filtros
                    </button>
                @else
                    <p class="text-xs text-gray-400 mt-1">Crea tu primer evento pulsando en el botón superior.</p>
                @endif
            </div>
        @endforelse
    </div>

    <!-- ========================================================== -->
    <!-- VISTA ESCRITORIO (>= 1024px) O MODO TABLA                -->
    <!-- ========================================================== -->
    <div class="{{ $view_mode === 'table' ? 'block overflow-x-auto' : ($view_mode === 'auto' ? 'hidden lg:block' : 'hidden') }} bg-white dark:bg-slate-900 shadow-sm rounded-3xl border border-gray-200 dark:border-slate-800 overflow-hidden mb-6">
        <div class="w-full">
            <table class="w-full divide-y divide-gray-200 dark:divide-slate-800 table-fixed text-left">
                <thead class="bg-gray-50 dark:bg-slate-950">
                    <tr>
                        <th class="w-[26%] px-3 py-3 text-left text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Evento y Personal</th>
                        <th class="w-[12%] px-2.5 py-3 text-left text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Fecha</th>
                        <th class="w-[16%] px-2.5 py-3 text-left text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Lugar</th>
                        <th class="w-[16%] px-2.5 py-3 text-left text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cliente</th>
                        <th class="w-[15%] px-2.5 py-3 text-left text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estado</th>
                        <th class="w-[15%] px-3 py-3 text-right text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-slate-900 divide-y divide-gray-200 dark:divide-slate-800">
                    @forelse($events as $event)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-slate-800/50 transition">
                            <td class="px-3 py-2.5 min-w-0">
                                <a href="{{ route('admin.events.show', $event->id) }}" class="flex items-center gap-1.5 min-w-0 group">
                                    <span class="text-sm shrink-0">{{ $event->event_type_icon }}</span>
                                    <span class="text-xs xl:text-sm font-extrabold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 truncate transition" title="{{ $event->name }}">{{ $event->name }}</span>
                                </a>
                                <div class="flex flex-wrap items-center gap-1 mt-1">
                                    <span class="text-[10px] bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold px-1.5 py-0.5 rounded-md">
                                        {{ $event->event_type_label }}
                                    </span>
                                    @if($event->lead_source_info)
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md border inline-flex items-center gap-0.5 {{ $event->lead_source_info['badge_class'] }}" title="Canal: {{ $event->lead_source_info['label'] }}">
                                            <span>{{ $event->lead_source_info['icon'] }}</span>
                                            <span>{{ $event->lead_source_info['short_label'] }}</span>
                                        </span>
                                    @endif
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md border inline-flex items-center gap-1 bg-purple-50 dark:bg-purple-950/50 text-purple-900 dark:text-purple-200 border-purple-200 dark:border-purple-800" title="Atendido por {{ $event->manager_name }}">
                                        <span>{{ $event->manager_icon }}</span>
                                        <span>{{ $event->manager_name }}</span>
                                    </span>
                                    @if($event->dj)
                                        <span class="text-[10px] text-indigo-700 dark:text-indigo-400 font-semibold inline-flex items-center gap-0.5 truncate max-w-full">
                                            🎧 {{ $event->dj->name }}
                                        </span>
                                    @endif
                                    @php
                                        $assignedAsts = $event->all_assistants;
                                    @endphp
                                    @if($assignedAsts->isNotEmpty())
                                        <span class="text-[10px] text-amber-700 dark:text-amber-400 font-semibold inline-flex items-center gap-0.5 truncate max-w-full" title="{{ $assignedAsts->pluck('name')->implode(', ') }}">
                                            👷‍♂️ {{ $assignedAsts->pluck('name')->implode(', ') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-2.5 py-2.5">
                                <div class="text-xs text-gray-900 dark:text-slate-200 font-bold">{{ $event->event_date ? $event->event_date->format('d/m/Y') : 'Por definir' }}</div>
                                @if($event->setup_date || $event->start_time)
                                    <div class="text-[10px] text-amber-800 dark:text-amber-300 font-bold flex items-center gap-1 mt-0.5 truncate" title="{{ $event->setup_schedule_label }}">
                                        <span>🚗</span>
                                        <span class="truncate">{{ $event->setup_schedule_label }}</span>
                                    </div>
                                @endif
                                @if($event->dance_start_time)
                                    <div class="text-[10px] text-purple-700 dark:text-purple-300 font-bold flex items-center gap-1 mt-0.5">
                                        <span>⏰</span>
                                        <span>{{ substr((string)$event->dance_start_time, 0, 5) }}h @if($event->dance_duration_hours)({{ (float)$event->dance_duration_hours }}h)@endif</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-2.5 py-2.5 text-xs text-gray-600 dark:text-slate-400 truncate" title="{{ $event->location }}">
                                📍 {{ $event->location }}
                            </td>
                            <td class="px-2.5 py-2.5 text-xs text-gray-600 dark:text-slate-400 min-w-0">
                                <div class="font-bold text-gray-800 dark:text-slate-200 truncate" title="{{ $event->client ? $event->client->name : 'Sin asignar' }}">{{ $event->client ? $event->client->name : 'Sin asignar' }}</div>
                                @if($event->client && $event->client->phone)
                                    @php
                                        $cPhone = preg_replace('/[^0-9]/', '', $event->client->phone);
                                        if (strlen($cPhone) === 9 && in_array(substr($cPhone, 0, 1), ['6', '7'])) {
                                            $cPhone = '34' . $cPhone;
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cPhone }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 hover:bg-emerald-100 border border-emerald-200 dark:border-emerald-800 px-1.5 py-0.5 rounded-lg mt-0.5 transition max-w-full truncate" title="Abrir chat de WhatsApp">
                                        💬 {{ $event->client->phone }}
                                    </a>
                                @elseif($event->client_contact_email)
                                    <button type="button" wire:click="promptFollowup({{ $event->id }})" class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 hover:bg-indigo-100 border border-indigo-200 dark:border-indigo-800 px-1.5 py-0.5 rounded-lg mt-0.5 transition max-w-full truncate cursor-pointer" title="Enviar seguimiento o correo a {{ $event->client_contact_email }}">
                                        📧 {{ $event->client_contact_email }}
                                    </button>
                                @endif
                            </td>
                            <td class="px-2.5 py-2.5">
                                <span class="px-2 py-0.5 inline-flex text-[10px] xl:text-[11px] leading-4 font-bold rounded-full border {{ $event->status_badge_class }}">
                                    {{ $event->status_icon }} {{ $event->status_label }}
                                </span>
                                @if($event->status === 'no_response')
                                    <div class="mt-1 flex flex-wrap items-center gap-1">
                                        <span class="text-[10px] font-semibold {{ $event->no_response_urgency_level === 'critical' ? 'text-rose-600 font-bold' : ($event->no_response_urgency_level === 'warning' ? 'text-amber-600 font-bold' : 'text-purple-600') }}">
                                            {{ $event->no_response_time_label }}
                                        </span>
                                        @if($event->no_response_whatsapp_url)
                                            <button type="button" onclick="window.open('{{ $event->no_response_whatsapp_url }}', '_blank')" wire:click="promptFollowup({{ $event->id }})" class="inline-flex items-center gap-0.5 text-[10px] bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:hover:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 px-1.5 py-0.5 rounded font-bold transition cursor-pointer" title="Enviar recordatorio táctico de WhatsApp (Técnica del NO)">
                                                💬 Recordar
                                            </button>
                                        @else
                                            <button type="button" wire:click="promptFollowup({{ $event->id }})" class="inline-flex items-center gap-0.5 text-[10px] bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 dark:hover:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300 border border-indigo-300 dark:border-indigo-800 px-1.5 py-0.5 rounded font-bold transition cursor-pointer" title="Enviar seguimiento táctico por Email">
                                                📧 Recordar Email
                                            </button>
                                        @endif
                                        <button type="button" wire:click="putEventOnHold({{ $event->id }})" class="inline-flex items-center gap-0.5 text-[10px] bg-cyan-50 hover:bg-cyan-100 dark:bg-cyan-950/60 dark:hover:bg-cyan-900/60 text-cyan-700 dark:text-cyan-300 border border-cyan-300 dark:border-cyan-800 px-1.5 py-0.5 rounded font-bold transition cursor-pointer" title="Pasar a En Espera (el cliente dijo que ya se pondrá en contacto)">
                                            ⏸️ En Espera
                                        </button>
                                    </div>
                                @elseif($event->status === 'on_hold')
                                    <div class="mt-1 flex flex-wrap items-center gap-1">
                                        <span class="text-[10px] font-bold {{ $event->is_on_hold_expired ? 'text-amber-700 dark:text-amber-300' : 'text-cyan-700 dark:text-cyan-300' }}">
                                            {{ $event->on_hold_time_label }}
                                        </span>
                                        @if($event->is_on_hold_expired)
                                            <span class="text-[9px] bg-amber-600 text-white font-black px-1.5 py-0.2 rounded uppercase" title="Han pasado más de 30 días en pausa: vence la validez del presupuesto">
                                                +30d · Fin plazo
                                            </span>
                                            @if($event->on_hold_expired_whatsapp_url)
                                                <button type="button" onclick="window.open('{{ $event->on_hold_expired_whatsapp_url }}', '_blank')" wire:click="promptFollowup({{ $event->id }}, 'fin_plazo_presupuesto')" class="inline-flex items-center gap-0.5 text-[10px] bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-200 border border-amber-400 dark:border-amber-700 px-1.5 py-0.5 rounded font-extrabold transition cursor-pointer" title="Enviar mensaje de fin de plazo del presupuesto (+30 días)">
                                                    ⌛ Aviso Fin Plazo
                                                </button>
                                            @else
                                                <button type="button" wire:click="promptFollowup({{ $event->id }}, 'fin_plazo_presupuesto')" class="inline-flex items-center gap-0.5 text-[10px] bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-200 border border-amber-400 dark:border-amber-700 px-1.5 py-0.5 rounded font-extrabold transition cursor-pointer" title="Enviar por Email aviso de fin de plazo del presupuesto (+30 días)">
                                                    📧 Aviso Fin Plazo
                                                </button>
                                            @endif
                                        @else
                                            <button type="button" wire:click="promptFollowup({{ $event->id }}, 'fin_plazo_presupuesto')" class="inline-flex items-center gap-0.5 text-[10px] bg-slate-100 hover:bg-cyan-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 px-1.5 py-0.5 rounded font-semibold transition cursor-pointer" title="Ver o enviar aviso de fin de plazo de presupuesto (30 días)">
                                                ⌛ Aviso 30d
                                            </button>
                                        @endif
                                    </div>
                                @elseif(in_array($event->status, ['rejected', 'cancelled']) && $event->cancellation_reason_display)
                                    <div class="mt-1 text-[10px] font-bold text-rose-700 dark:text-rose-300 bg-rose-50/80 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800/70 px-1.5 py-0.5 rounded-md truncate max-w-[180px]" title="Motivo: {{ $event->cancellation_reason_display }}">
                                        📌 {{ $event->cancellation_reason_display }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 text-right text-xs font-medium">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.events.show', $event->id) }}" class="inline-flex items-center gap-1 text-white bg-indigo-600 hover:bg-indigo-700 font-extrabold px-2.5 py-1.5 rounded-xl shadow-2xs transition text-[11px]">
                                        <span>⚙️</span>
                                        <span>Gestionar</span>
                                    </a>
                                    <button type="button" wire:click="openEditModal({{ $event->id }})" class="text-amber-600 hover:text-amber-900 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/60 border border-amber-200 dark:border-amber-800 px-2 py-1.5 rounded-xl transition cursor-pointer" title="Editar Evento">
                                        ✏️
                                    </button>
                                    @if(auth()->user()->role === 'admin')
                                        <button type="button" wire:click="deleteEvent({{ $event->id }})" wire:confirm="¿Estás seguro de que deseas eliminar permanentemente el evento '{{ $event->name }}' y todos sus presupuestos, contratos y música?" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 px-1.5 py-1.5 rounded-xl transition cursor-pointer" title="Eliminar Evento">
                                            🗑️
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <span class="text-3xl block mb-2">🔍</span>
                                <p class="font-bold text-sm text-gray-800 dark:text-slate-200">No se han encontrado eventos con los filtros actuales</p>
                                @if(!empty($search) || $year_filter !== 'all' || $manager_filter !== 'all' || $status_filter !== 'all' || $source_filter !== 'all')
                                    <p class="text-xs text-gray-400 mt-1 mb-3">Prueba a buscar con otras palabras o restablece los filtros.</p>
                                    <button type="button" wire:click="resetAllFilters" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs cursor-pointer">
                                        Restablecer todos los filtros
                                    </button>
                                @else
                                    <p class="text-xs text-gray-400 mt-1">Crea tu primer evento pulsando en el botón superior.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- MODAL DE CREACIÓN / EDICIÓN DE EVENTO (SCROLLABLE MÓVIL) -->
    <!-- ============================================== -->
    @if($showCreateModal)
    <div class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-3 sm:p-4 text-center">
            
            <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-xs transition-opacity" aria-hidden="true" wire:click="closeCreateModal"></div>
            
            <div class="relative bg-white dark:bg-slate-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full max-w-lg max-h-[90vh] flex flex-col border border-gray-200 dark:border-slate-800">
                
                <!-- Header Modal -->
                <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between bg-gray-50 dark:bg-slate-950">
                    <h3 class="text-base sm:text-lg font-black text-gray-900 dark:text-white flex items-center gap-2" id="modal-title">
                        <span>{{ $editing_event_id ? '✏️' : '✨' }}</span>
                        <span>{{ $editing_event_id ? 'Editar Evento: ' . $name : 'Crear Nuevo Evento' }}</span>
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-700 dark:hover:text-white p-1 rounded-xl text-lg font-black">&times;</button>
                </div>
                
                <!-- Formulario con scroll vertical garantizado en móviles -->
                <div class="p-5 overflow-y-auto flex-1 space-y-4">
                    <form wire:submit.prevent="saveEvent" id="createEventForm">
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-3">
                            <div class="sm:col-span-2">
                                <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold mb-1">Nombre del Evento *</label>
                                <input type="text" wire:model="name" placeholder="Ej: Boda Laura y Carlos / Enlace Marta y Javier" class="border dark:border-slate-700 rounded-xl w-full py-2 px-3 text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-800 text-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold mb-1">Marca / Perfil *</label>
                                <select wire:model.live="brand" class="border dark:border-slate-700 rounded-xl w-full py-2 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800">
                                    <option value="nunez_and_son">👑 Núñez & Son</option>
                                    <option value="javnx">🎧 JAVNX DJ</option>
                                    <option value="mago_leugim">🎩 Mago Leugim</option>
                                </select>
                                @error('brand') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold mb-1">Tipo *</label>
                                <select wire:model.live="event_type" class="border dark:border-slate-700 rounded-xl w-full py-2 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800">
                                    <option value="boda">💍 Boda</option>
                                    @if($event_type === 'video' || \App\Models\Setting::isVideoServiceEnabled($brand))
                                        <option value="video">📹 Vídeo / Videógrafo</option>
                                    @endif
                                    <option value="empresa">🏢 Empresa</option>
                                    <option value="cumpleanos">🎂 Cumpleaños</option>
                                    <option value="comunion">🕊️ Comunión</option>
                                    <option value="otro">🎉 Fiesta / Otro</option>
                                </select>
                                @error('event_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold mb-1">🎯 Procedencia *</label>
                                <select wire:model="lead_source" class="border dark:border-slate-700 rounded-xl w-full py-2 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800">
                                    @foreach($leadSources as $srcKey => $srcDef)
                                        <option value="{{ $srcKey }}">{{ $srcDef['icon'] }} {{ $srcDef['label'] }}</option>
                                    @endforeach
                                </select>
                                @error('lead_source') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Sección Exclusiva para Servicio de Vídeo / Colaboración -->
                        @if($event_type === 'video')
                            <div class="p-3.5 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50 dark:from-slate-800 dark:via-indigo-950/40 dark:to-purple-950/40 rounded-2xl border-2 border-indigo-200 dark:border-indigo-800 space-y-3 mb-3 shadow-xs">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xl">📹</span>
                                        <div>
                                            <h4 class="text-xs font-extrabold text-indigo-950 dark:text-indigo-200">Servicio de Videógrafo / Colaboración</h4>
                                            <p class="text-[10px] text-indigo-700 dark:text-indigo-300">Reserva la fecha con importe directo y sin necesidad de packs de DJ.</p>
                                        </div>
                                    </div>
                                    <span class="text-[10px] bg-indigo-600 text-white font-black px-2 py-0.5 rounded-full uppercase tracking-wider">Vídeo</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                    <div>
                                        <label class="block text-indigo-950 dark:text-indigo-300 text-xs font-bold mb-1">💶 Precio Acordado (€) *</label>
                                        <div class="relative">
                                            <input type="number" step="1" min="0" wire:model="agreed_price" placeholder="250" class="border border-indigo-300 dark:border-indigo-700 rounded-xl w-full py-1.5 px-3 text-gray-900 dark:text-white text-sm font-black bg-white dark:bg-slate-900 focus:ring-indigo-500 focus:border-indigo-500 pr-8">
                                            <span class="absolute right-3 top-2 text-xs font-bold text-gray-400">€</span>
                                        </div>
                                        <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5 block">Crea propuesta automática por este importe (ej. 250 €).</span>
                                        @error('agreed_price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-indigo-950 dark:text-indigo-300 text-xs font-bold mb-1">📌 Estado de la Reserva *</label>
                                        <select wire:model="initial_status" class="border border-indigo-300 dark:border-indigo-700 rounded-xl w-full py-2 px-3 text-gray-900 dark:text-white text-xs font-bold bg-white dark:bg-slate-900 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="confirmed">🟢 Confirmado (Bloquea la fecha en calendario)</option>
                                            <option value="draft">🟡 Borrador / Pendiente</option>
                                        </select>
                                        <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5 block">Confirmado reserva tu día de inmediato para que nadie más lo ocupe.</span>
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-indigo-200/60 dark:border-indigo-900/60">
                                    <label class="block text-indigo-950 dark:text-indigo-300 text-xs font-bold mb-1">🤝 ¿Quién te contrata? (Fotógrafo / Productora / Colega)</label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <div>
                                            <input type="text" wire:model="new_client_name" placeholder="Nombre (Ej: Jon Fotógrafo / Estudio X)" class="border border-indigo-200 dark:border-indigo-800 rounded-xl w-full py-1.5 px-3 text-xs bg-white dark:bg-slate-900 text-gray-900 dark:text-white font-semibold">
                                        </div>
                                        <div>
                                            <input type="text" wire:model="new_client_phone" placeholder="Teléfono / WhatsApp (Ej: 612345678)" class="border border-indigo-200 dark:border-indigo-800 rounded-xl w-full py-1.5 px-3 text-xs bg-white dark:bg-slate-900 text-gray-900 dark:text-white">
                                        </div>
                                    </div>
                                    <span class="text-[10px] text-indigo-700 dark:text-indigo-300 mt-1 block">Rellena esto si es un contacto nuevo, o selecciónalo abajo si ya existe.</span>
                                </div>
                            </div>
                        @endif
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold">Fecha del Evento</label>
                                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold">Opcional si aún no tienen día</span>
                                </div>
                                <input type="date" wire:model.live="event_date" class="border dark:border-slate-700 rounded-xl w-full py-2 px-3 text-gray-700 dark:text-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800 font-bold">
                                @if(!empty($this->formatted_event_date))
                                    <div class="mt-1 flex items-center gap-1.5 text-xs text-indigo-700 dark:text-indigo-300 font-bold bg-indigo-50 dark:bg-indigo-950/60 px-2.5 py-1 rounded-lg border border-indigo-200 dark:border-indigo-800">
                                        <span>📅</span>
                                        <span class="capitalize">{{ $this->formatted_event_date }}</span>
                                    </div>
                                @endif
                                @error('event_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold">Lugar / Finca / Salón</label>
                                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold">Opcional («Por definir»)</span>
                                </div>
                                <input type="text" wire:model="location" placeholder="Ej: Finca El Portón (o vacío si está por definir)" class="border dark:border-slate-700 rounded-xl w-full py-2 px-3 text-gray-700 dark:text-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800">
                                @error('location') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Horarios y Montaje (Formato 24h) -->
                        <div class="p-3.5 bg-purple-50/80 dark:bg-purple-950/40 rounded-2xl border border-purple-100 dark:border-purple-900/40 space-y-3 mb-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black uppercase text-purple-900 dark:text-purple-300 tracking-wider">⏰ Horarios & Montaje</span>
                                <span class="text-[10px] text-purple-700 dark:text-purple-300 font-bold bg-purple-200/70 dark:bg-purple-900/60 px-2 py-0.5 rounded-md">Formato 24h</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-amber-900 dark:text-amber-300 text-xs font-bold mb-1">📅 Fecha Montaje</label>
                                    <input type="date" wire:model.live="setup_date" class="border border-amber-300 dark:border-amber-700 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs bg-white dark:bg-slate-800">
                                    @if(!empty($this->formatted_setup_date))
                                        <div class="mt-1 text-[11px] font-bold text-amber-800 dark:text-amber-300 bg-amber-100/70 dark:bg-amber-950/60 px-2 py-0.5 rounded border border-amber-300 dark:border-amber-800">
                                            <span>🛠️ {{ $this->formatted_setup_date }}</span>
                                        </div>
                                    @else
                                        <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5 block">Opcional si es el mismo día</span>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-amber-900 dark:text-amber-300 text-xs font-bold mb-1">🚗 Hora Montaje (24h)</label>
                                    <input type="time" wire:model="start_time" class="border border-amber-300 dark:border-amber-700 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs bg-white dark:bg-slate-800 font-bold">
                                </div>
                            </div>

                            <!-- Fases: Ceremonia, Cóctel, Banquete -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-purple-200/60 dark:border-purple-900/60">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-0.5">💍 Ceremonia</label>
                                    <input type="time" wire:model="ceremony_time" class="border border-purple-200 dark:border-purple-800 rounded-xl w-full py-1 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold bg-white dark:bg-slate-800">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-0.5">🍸 Cóctel</label>
                                    <input type="time" wire:model="cocktail_time" class="border border-purple-200 dark:border-purple-800 rounded-xl w-full py-1 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold bg-white dark:bg-slate-800">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-0.5">🍽️ Banquete</label>
                                    <input type="time" wire:model="banquet_time" class="border border-purple-200 dark:border-purple-800 rounded-xl w-full py-1 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold bg-white dark:bg-slate-800">
                                </div>
                            </div>

                            <!-- Baile / Barra Libre (Con Fin Previsto, Presets y Detección 24h) -->
                            <div class="pt-2 border-t border-purple-200/60 dark:border-purple-900/60 space-y-2">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <div>
                                        <label class="block text-purple-900 dark:text-purple-300 text-xs font-bold mb-1">🎧 Inicio Baile</label>
                                        <input type="time" wire:model.live="dance_start_time" class="border border-purple-200 dark:border-purple-800 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold bg-white dark:bg-slate-800">
                                    </div>
                                    <div>
                                        <label class="block text-purple-900 dark:text-purple-300 text-xs font-bold mb-1">⏱️ Duración</label>
                                        <div class="relative">
                                            <input type="number" step="0.5" min="1" max="24" wire:model.live="dance_duration_hours" class="border border-purple-200 dark:border-purple-800 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold bg-white dark:bg-slate-800 pr-5">
                                            <span class="absolute right-2 top-1.5 text-[10px] text-gray-400 font-bold">h</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-purple-900 dark:text-purple-300 text-xs font-bold mb-1">🏁 Fin Previsto</label>
                                        <input type="time" wire:model="dance_end_time" readonly class="border border-purple-200/80 dark:border-purple-800/80 rounded-xl w-full py-1.5 px-2 text-purple-900 dark:text-purple-200 text-xs font-black bg-purple-100/50 dark:bg-purple-950/60 cursor-not-allowed" title="Calculado automáticamente">
                                    </div>
                                    <div>
                                        <label class="block text-purple-900 dark:text-purple-300 text-xs font-bold mb-1">🛑 Límite Finca</label>
                                        <input type="time" wire:model.live="max_end_time" class="border border-purple-200 dark:border-purple-800 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs font-bold bg-white dark:bg-slate-800" title="Hora máxima permitida por la finca">
                                    </div>
                                </div>

                                <!-- Presets de 1 Clic -->
                                <div class="bg-white/60 dark:bg-slate-900/60 p-2 rounded-xl border border-purple-100 dark:border-purple-900/40 space-y-1.5 text-[10px]">
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="text-purple-800 dark:text-purple-300 font-bold">Inicio rápido:</span>
                                        <button type="button" wire:click="setPresetDanceStartTime('18:00')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">18:00 (Tarde)</button>
                                        <button type="button" wire:click="setPresetDanceStartTime('23:30')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">23:30 (Noche)</button>
                                        <button type="button" wire:click="setPresetDanceStartTime('00:00')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">00:00 (Medianoche)</button>
                                        <button type="button" wire:click="setPresetDanceStartTime('00:30')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">00:30</button>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="text-purple-800 dark:text-purple-300 font-bold">Duración:</span>
                                        <button type="button" wire:click="setPresetDanceDuration(3)" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">3h</button>
                                        <button type="button" wire:click="setPresetDanceDuration(4)" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">4h</button>
                                        <button type="button" wire:click="setPresetDanceDuration(4.5)" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">4,5h</button>
                                        <button type="button" wire:click="setPresetDanceDuration(5)" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">5h</button>
                                        <button type="button" wire:click="setPresetDanceDuration(6)" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">6h</button>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="text-purple-800 dark:text-purple-300 font-bold">Límite finca:</span>
                                        <button type="button" wire:click="setPresetMaxEndTime('00:30')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">00:30</button>
                                        <button type="button" wire:click="setPresetMaxEndTime('04:00')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">04:00</button>
                                        <button type="button" wire:click="setPresetMaxEndTime('05:00')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">05:00</button>
                                        <button type="button" wire:click="setPresetMaxEndTime('06:00')" class="px-2 py-0.5 bg-purple-100 hover:bg-purple-200 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200 rounded font-bold cursor-pointer transition">06:00</button>
                                        <button type="button" wire:click="setPresetMaxEndTime(null)" class="px-2 py-0.5 bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-slate-300 rounded font-bold cursor-pointer transition">Sin límite</button>
                                    </div>
                                </div>

                                <!-- Avisos Inteligentes si se escribió hora en formato 12h (Mañana vs Tarde/Noche) -->
                                @if(!empty($this->suggested_dance_start_time_pm))
                                    <div class="p-2 bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-800 rounded-xl flex items-center justify-between text-xs gap-2">
                                        <div class="flex items-center gap-1.5 text-amber-900 dark:text-amber-200 font-semibold">
                                            <span>☀️</span>
                                            <span>Has puesto <strong>{{ $dance_start_time }}</strong> (de la mañana). ¿Querías poner por la tarde?</span>
                                        </div>
                                        <button type="button" wire:click="fix12hTime('dance_start_time', '{{ $this->suggested_dance_start_time_pm }}')" class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 active:scale-95 text-white font-bold rounded-lg text-xs shadow-xs cursor-pointer transition shrink-0 whitespace-nowrap">
                                            Cambiar a {{ $this->suggested_dance_start_time_pm }} (Tarde/Noche)
                                        </button>
                                    </div>
                                @endif

                                @if(!empty($this->suggested_max_end_time_am))
                                    <div class="p-2 bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-800 rounded-xl flex items-center justify-between text-xs gap-2">
                                        <div class="flex items-center gap-1.5 text-amber-900 dark:text-amber-200 font-semibold">
                                            <span>☀️</span>
                                            <span>Has puesto límite <strong>{{ $max_end_time }}</strong> (mediodía). ¿Querías poner medianoche / madrugada?</span>
                                        </div>
                                        <button type="button" wire:click="fix12hTime('max_end_time', '{{ $this->suggested_max_end_time_am }}')" class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 active:scale-95 text-white font-bold rounded-lg text-xs shadow-xs cursor-pointer transition shrink-0 whitespace-nowrap">
                                            Cambiar a {{ $this->suggested_max_end_time_am }} (Madrugada)
                                        </button>
                                    </div>
                                @endif

                                @if(!empty($this->dance_schedule_summary))
                                    <div class="p-2 bg-purple-100/70 dark:bg-purple-900/50 border border-purple-200 dark:border-purple-800 rounded-xl flex items-center justify-between text-xs text-purple-950 dark:text-purple-200 font-bold">
                                        <span class="flex items-center gap-1.5">
                                            <span>🎧</span>
                                            <span>Horario Previsto:</span>
                                        </span>
                                        <span class="text-xs font-black text-purple-800 dark:text-purple-100 bg-white dark:bg-purple-950 px-2 py-0.5 rounded-lg border border-purple-200 dark:border-purple-800 shadow-2xs">
                                            {{ $this->dance_schedule_summary }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold mb-1">Cliente Principal / Contratante (Opcional)</label>
                            <select wire:model="client_id" class="border dark:border-slate-700 rounded-xl w-full py-2 px-3 text-gray-700 dark:text-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800">
                                <option value="">-- Sin asignar --</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} {{ $c->phone ? '('.$c->phone.')' : '' }}</option>
                                @endforeach
                            </select>
                            @error('client_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Datos de la Pareja / Cónyuge (Especial Bodas o Pareja) -->
                        <div class="mb-3 bg-pink-50/60 dark:bg-pink-950/30 p-3 rounded-2xl border border-pink-100 dark:border-pink-900/40 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-pink-900 dark:text-pink-300 text-xs font-bold">💍 Datos de la Pareja / Cónyuge (Novio/Novia)</label>
                                <span class="text-[10px] text-pink-700 dark:text-pink-300 font-bold bg-pink-100 dark:bg-pink-900/60 px-2 py-0.5 rounded-md">Contacto adicional</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-0.5">Nombre y Apellidos</label>
                                    <input type="text" wire:model="partner_name" placeholder="Ej: Laura / Carlos" class="border border-pink-200 dark:border-pink-800 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs bg-white dark:bg-slate-800 font-semibold">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-0.5">Teléfono / WhatsApp</label>
                                    <input type="text" wire:model="partner_phone" placeholder="612345678" class="border border-pink-200 dark:border-pink-800 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs bg-white dark:bg-slate-800">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300 mb-0.5">Email (Opcional)</label>
                                    <input type="email" wire:model="partner_email" placeholder="pareja@email.com" class="border border-pink-200 dark:border-pink-800 rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs bg-white dark:bg-slate-800">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-0.5">
                                        <label class="block text-[11px] font-bold text-gray-700 dark:text-slate-300">DNI / NIF (Opcional)</label>
                                        @if(!empty($partner_dni) && isset($dniValidations['partner_dni']))
                                            @if($dniValidations['partner_dni']['valid'])
                                                <span class="text-[9px] font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/80 px-1.5 py-0.2 rounded border border-emerald-300 dark:border-emerald-800 flex items-center gap-0.5">
                                                    <span>✓</span> {{ $dniValidations['partner_dni']['type'] ?? 'DNI' }} Válido
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="relative">
                                        <input 
                                            type="text" 
                                            wire:model.live.debounce.300ms="partner_dni" 
                                            data-dni-input 
                                            placeholder="12345678Z" 
                                            class="border {{ !empty($partner_dni) && isset($dniValidations['partner_dni']) ? ($dniValidations['partner_dni']['valid'] ? 'border-emerald-500 focus:border-emerald-500' : 'border-amber-400 dark:border-amber-600 focus:border-amber-500 bg-amber-50/30') : 'border-pink-200 dark:border-pink-800' }} rounded-xl w-full py-1.5 px-2 text-gray-700 dark:text-slate-200 text-xs bg-white dark:bg-slate-800 uppercase font-mono transition"
                                        >
                                        @if(!empty($partner_dni) && isset($dniValidations['partner_dni']) && $dniValidations['partner_dni']['valid'])
                                            <div class="absolute right-2 top-1/2 -translate-y-1/2 text-emerald-500 font-bold text-xs pointer-events-none">
                                                ✓
                                            </div>
                                        @endif
                                    </div>
                                    @if(!empty($partner_dni) && isset($dniValidations['partner_dni']) && !$dniValidations['partner_dni']['valid'])
                                        <div class="mt-1 p-1 bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-800 rounded-lg flex items-center justify-between text-[10px] gap-1">
                                            <div class="text-amber-800 dark:text-amber-300 font-semibold leading-tight">
                                                <span>⚠️ {{ $dniValidations['partner_dni']['message'] ?? 'Letra incorrecta.' }}</span>
                                            </div>
                                            @if(!empty($dniValidations['partner_dni']['suggested']))
                                                <button 
                                                    type="button" 
                                                    wire:click="applyDniSuggestion('partner_dni', '{{ $dniValidations['partner_dni']['suggested'] }}')" 
                                                    class="px-2 py-0.5 bg-amber-600 hover:bg-amber-700 active:scale-95 text-white font-bold rounded text-[9px] shadow-xs cursor-pointer transition shrink-0 whitespace-nowrap"
                                                >
                                                    Corregir a {{ $dniValidations['partner_dni']['suggested'] }}
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($event_type !== 'video')
                        <!-- Asignación de Personal: DJ y Asistentes -->
                        <div class="mb-3 bg-indigo-50/60 dark:bg-indigo-950/40 p-3 rounded-2xl border border-indigo-100 dark:border-indigo-900/50 space-y-3">
                            <div>
                                <label class="block text-indigo-900 dark:text-indigo-300 text-xs font-bold mb-1">🎧 DJ Principal (Baile / Fiesta)</label>
                                <select wire:model="dj_id" class="border dark:border-slate-700 rounded-xl w-full py-2 px-3 text-gray-700 dark:text-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white dark:bg-slate-800 font-bold">
                                    <option value="">-- Seleccionar DJ --</option>
                                    @foreach($djs as $djItem)
                                        <option value="{{ $djItem->id }}">{{ $djItem->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-amber-900 dark:text-amber-300 text-xs font-bold">👷‍♂️ Asistentes / Personal (Selección múltiple)</label>
                                    <span class="text-[10px] font-bold bg-amber-100 dark:bg-amber-900 text-amber-900 dark:text-amber-200 px-2 py-0.5 rounded-full">
                                        {{ count($assistant_ids) }} {{ count($assistant_ids) === 1 ? 'asistente' : 'asistentes' }}
                                    </span>
                                </div>
                                <div class="space-y-1 max-h-36 overflow-y-auto border border-amber-200 dark:border-amber-800/60 rounded-xl p-2 bg-white/80 dark:bg-slate-900/80">
                                    @foreach($assistants as $ast)
                                        <label class="flex items-center gap-2 p-1.5 rounded-lg cursor-pointer hover:bg-amber-50/60 dark:hover:bg-slate-800 transition text-xs font-semibold text-gray-800 dark:text-slate-200">
                                            <input type="checkbox" wire:model.live="assistant_ids" value="{{ $ast->id }}" class="rounded text-amber-600 focus:ring-amber-500 border-gray-300 h-3.5 w-3.5">
                                            <span class="flex-1 truncate">{{ $ast->name }}</span>
                                            <span class="text-[10px] px-1.5 py-0.2 rounded font-bold {{ $ast->role === 'assistant' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300' }}">{{ ucfirst($ast->role) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-indigo-900 dark:text-indigo-300 font-bold mt-2 pt-1 border-t border-indigo-100 dark:border-indigo-900/40">
                                    <span>🍽️ Menú Staff / Manutención:</span>
                                    <span class="text-purple-700 dark:text-purple-300 font-extrabold">{{ 1 + count($assistant_ids) }} {{ (1 + count($assistant_ids)) === 1 ? 'persona' : 'personas' }} (1 DJ + {{ count($assistant_ids) }} {{ count($assistant_ids) === 1 ? 'Asist.' : 'Asists.' }})</span>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="mb-3 bg-indigo-50/50 dark:bg-slate-800/50 p-3 rounded-2xl border border-indigo-100 dark:border-indigo-900/40 flex items-center justify-between text-xs text-indigo-900 dark:text-indigo-200">
                            <span class="flex items-center gap-1.5 font-bold">
                                <span>🎥</span>
                                <span>Servicio de videógrafo a tu cargo ({{ auth()->user()->name }}).</span>
                            </span>
                            <span class="text-[10px] bg-indigo-100 dark:bg-indigo-900/60 text-indigo-800 dark:text-indigo-300 font-extrabold px-2 py-0.5 rounded-full">Sin DJ</span>
                        </div>
                        @endif

                        <div>
                            <label class="block text-gray-700 dark:text-slate-300 text-xs font-bold mb-1">Notas Privadas / Observaciones</label>
                            <textarea wire:model="notes" rows="2" placeholder="Detalles de montaje, peticiones especiales..." class="border dark:border-slate-700 rounded-xl w-full py-2 px-3 text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-800 text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                    </form>
                </div>

                <!-- Footer Acciones Sticky -->
                <div class="bg-gray-50 dark:bg-slate-950 px-5 py-3.5 border-t border-gray-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 shrink-0">
                    <button wire:click="closeCreateModal" type="button" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-gray-300 dark:border-slate-700 shadow-xs px-4 py-2.5 bg-white dark:bg-slate-800 text-xs font-bold text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-700 focus:outline-none transition cursor-pointer">
                        Cancelar
                    </button>
                    <button wire:click="saveEvent" type="button" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-transparent shadow-md px-5 py-2.5 bg-indigo-600 text-xs font-extrabold text-white hover:bg-indigo-700 focus:outline-none transition cursor-pointer">
                        {{ $editing_event_id ? '💾 Guardar Cambios' : '🚀 Crear Evento' }}
                    </button>
                </div>

            </div>
        </div>
    </div>
    @endif

    <!-- MODAL DE SEGUIMIENTO MULTIETAPA MADRIGAL WHATSAPP & EMAIL -->
    @if($confirmingFollowupEventId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xs animate-in fade-in duration-150">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl max-w-xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl font-bold">
                            {{ $confirmingFollowupHasPhone ? '💬' : '📧' }}
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white">
                                Seguimiento Madrigal · WhatsApp & Email
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                <strong class="text-slate-800 dark:text-slate-200">{{ $confirmingFollowupClientName }}</strong> &bull; {{ $confirmingFollowupEventName }}
                            </p>
                        </div>
                    </div>
                    @if(($confirmingFollowupStatus ?? 'no_response') === 'on_hold')
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $confirmingFollowupDays >= 30 ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950/60 dark:text-cyan-300' }}">
                            ⏸️ {{ $confirmingFollowupDays <= 0 ? 'En pausa hoy' : ($confirmingFollowupDays === 1 ? '1 día en pausa' : "{$confirmingFollowupDays} días en pausa") }}
                        </span>
                    @else
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-purple-100 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300">
                            {{ $confirmingFollowupDays <= 0 ? 'Puesto hoy' : ($confirmingFollowupDays === 1 ? '1 día sin respuesta' : "{$confirmingFollowupDays} días sin respuesta") }}
                        </span>
                    @endif
                </div>

                <!-- Selector de Plantilla Madrigal -->
                <div class="mt-4 space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                        Selecciona el guion de seguimiento:
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach($confirmingFollowupOptions as $optKey => $opt)
                            <button type="button" 
                                wire:click="selectFollowupTemplate('{{ $optKey }}')" 
                                class="p-2.5 rounded-xl border text-left text-xs font-medium transition cursor-pointer relative {{ $confirmingFollowupSelectedKey === $optKey ? 'border-emerald-500 bg-emerald-50/70 dark:bg-emerald-950/40 text-emerald-900 dark:text-emerald-200 ring-2 ring-emerald-500/30' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800/40' }}">
                                <div class="flex items-center justify-between gap-1 mb-1">
                                    <span class="text-sm">{{ $opt['icon'] }}</span>
                                    @if($opt['is_recommended'])
                                        <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-amber-500/20 text-amber-600 dark:text-amber-300 border border-amber-500/30">
                                            Recomendado
                                        </span>
                                    @endif
                                </div>
                                <div class="font-bold text-[11px] truncate">{{ $opt['stage'] }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate">{{ $opt['title'] }}</div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Vista previa editable del mensaje -->
                <div class="mt-4 space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Mensaje a enviar (editable):</span>
                        <span class="text-[10px] text-slate-400">Válido para WhatsApp y Email</span>
                    </div>
                    <textarea wire:model.live="confirmingFollowupText" rows="5" class="w-full bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/60 dark:border-emerald-800/40 rounded-2xl p-3 text-xs text-slate-800 dark:text-slate-200 font-sans leading-relaxed focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                </div>

                <!-- Botón de apertura de WhatsApp (si tiene teléfono) -->
                @if(!empty($confirmingFollowupUrl))
                    <div class="mt-3">
                        <a href="{{ $confirmingFollowupUrl }}" target="_blank" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-md shadow-emerald-600/30 transition flex items-center justify-center gap-2">
                            <span>💬 Abrir WhatsApp y Enviar Mensaje</span>
                            <span class="text-xs">↗</span>
                        </a>
                    </div>
                @else
                    <div class="mt-3 p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/70 text-[11px] text-amber-800 dark:text-amber-300 font-semibold flex items-center gap-2">
                        <span>📵</span>
                        <span>Este cliente no dejó teléfono móvil. Envía el seguimiento por Email aquí abajo:</span>
                    </div>
                @endif

                <!-- Envío directo por Email (con registro en Conversación Registrada) -->
                <div class="mt-3 p-3 bg-indigo-50/70 dark:bg-indigo-950/30 rounded-2xl border border-indigo-200 dark:border-indigo-800/80 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-extrabold text-indigo-900 dark:text-indigo-200 flex items-center gap-1">
                            <span>📧</span> Enviar Seguimiento por Email
                        </span>
                        <span class="text-[10px] text-indigo-600 dark:text-indigo-400 font-semibold">Se guardará en el chat del evento</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-400 mb-0.5">Email destino:</label>
                            <input type="email" wire:model.live="confirmingFollowupEmail" placeholder="cliente@email.com" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-indigo-200 dark:border-indigo-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white font-semibold" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-400 mb-0.5">Asunto:</label>
                            <input type="text" wire:model.live="confirmingFollowupSubject" placeholder="Asunto del seguimiento..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-indigo-200 dark:border-indigo-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white font-semibold" />
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 pt-1">
                        <button type="button" wire:click="sendDirectFollowupEmail" wire:loading.attr="disabled" class="flex-1 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-extrabold text-xs rounded-xl shadow-md shadow-indigo-600/20 transition flex items-center justify-center gap-1.5 cursor-pointer">
                            <span wire:loading.remove wire:target="sendDirectFollowupEmail">📧 Enviar por Email Ahora</span>
                            <span wire:loading wire:target="sendDirectFollowupEmail">⏳ Enviando Email...</span>
                        </button>
                        @if(!empty($confirmingFollowupEmail))
                            <a href="{{ \App\Services\WhatsAppTemplateService::buildMailtoUrl($confirmingFollowupEmail, $confirmingFollowupSubject, $confirmingFollowupText) }}" target="_blank" class="py-2.5 px-3 bg-white dark:bg-slate-900 hover:bg-indigo-100 dark:hover:bg-slate-800 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1 shrink-0">
                                <span>✉️ Abrir gestor correo</span>
                                <span>↗</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Confirmaciones de acción posterior -->
                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block text-center">
                        Una vez enviado o revisado:
                    </span>
                    <button type="button" wire:click="confirmFollowupSent" class="w-full py-2.5 px-3 bg-purple-600 hover:bg-purple-500 text-white font-extrabold text-xs rounded-xl transition flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                        <span>✅ He enviado el mensaje manualmente</span>
                        <span class="text-[10px] opacity-80">(Poner contador a 0 hoy)</span>
                    </button>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <button type="button" wire:click="markAsResponded('on_hold')" class="py-2 px-3 bg-cyan-50 hover:bg-cyan-100 dark:bg-cyan-950/60 text-cyan-800 dark:text-cyan-300 font-bold text-xs rounded-xl border border-cyan-300 dark:border-cyan-800 transition flex items-center justify-center gap-1 cursor-pointer" title="El cliente dijo que ya avisará: quita la alerta de sin respuesta y cuenta los días en pausa">
                            <span>⏸️ En Espera (Ya avisarán)</span>
                        </button>
                        <button type="button" wire:click="markAsResponded('draft')" class="py-2 px-3 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 font-bold text-xs rounded-xl border border-indigo-200 dark:border-indigo-800 transition flex items-center justify-center gap-1 cursor-pointer" title="Marcar como atendido y pasar a borrador">
                            <span>📝 ¡Ha respondido!</span>
                        </button>
                        <button type="button" wire:click="markAsResponded('confirmed')" class="py-2 px-3 bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 font-bold text-xs rounded-xl border border-amber-200 dark:border-amber-800 transition flex items-center justify-center gap-1 cursor-pointer" title="Marcar como confirmado">
                            <span>🟢 Confirmar Evento</span>
                        </button>
                    </div>

                    <button type="button" wire:click="cancelFollowup" class="w-full py-1.5 text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 font-medium text-xs transition cursor-pointer">
                        Cerrar sin cambiar contador
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 🎪 MODAL DE IMPORTACIÓN Y DIFUSIÓN MASIVA: FERIA DE NOVIOS                -->
    <!-- ========================================================================= -->
    @if($showFairModal)
        @php
            $totalFair = count($fairRows);
            $selectedFair = collect($fairRows)->where('selected', true)->count();
            $withExactDateCount = collect($fairRows)->where('has_exact_date', true)->count();
            $withPhoneCount = collect($fairRows)->where('has_phone', true)->count();
            $onlyEmailCount = collect($fairRows)->filter(fn($r) => empty($r['has_phone']) && !empty($r['has_email']))->count();
            $musicInterestCount = collect($fairRows)->where('mentions_music', true)->count();
            $alreadyImportedCount = collect($fairRows)->filter(fn($r) => !empty($r['existing_event_id']))->count();
            $waSentCount = collect($fairRows)->where('wa_sent', true)->count();
            $emailSentCount = collect($fairRows)->where('email_sent', true)->count();
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 bg-slate-900/85 backdrop-blur-xs overflow-y-auto">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl max-w-6xl w-full shadow-2xl flex flex-col max-h-[94vh] overflow-hidden">

                <!-- Cabecera Sticky -->
                <div class="px-5 py-4 bg-gradient-to-r from-amber-500/15 via-rose-500/15 to-purple-500/15 dark:from-amber-950/60 dark:via-rose-950/50 dark:to-slate-900 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-2xl p-2 bg-gradient-to-br from-amber-500 to-rose-600 text-white rounded-2xl shadow-sm shrink-0">🎪</span>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white truncate">
                                Feria de Novios · Creación Masiva de Clientes/Eventos y Envío de Dossier
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300 truncate">
                                Precargado con las <strong>{{ $totalFair }} parejas únicas</strong> del Excel de la <strong>{{ $fairName }}</strong> (incluso si aún no tienen día o finca definida).
                            </p>
                        </div>
                    </div>
                    <button type="button" wire:click="closeFairModal" class="p-2 rounded-xl bg-white/80 dark:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white font-black text-sm border border-slate-200 dark:border-slate-700 cursor-pointer shrink-0">
                        ✕ Cerrar
                    </button>
                </div>

                <!-- Cuerpo Scrollable -->
                <div class="p-4 sm:p-5 overflow-y-auto space-y-4 flex-1">

                    <!-- Resumen de Métricas Rápidas -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
                        <div class="p-2.5 rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 text-center">
                            <div class="text-base font-black text-slate-900 dark:text-white">{{ $totalFair }}</div>
                            <div class="text-[10px] font-bold text-slate-500 dark:text-slate-400">Parejas Únicas</div>
                        </div>
                        <div class="p-2.5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-center">
                            <div class="text-base font-black text-emerald-700 dark:text-emerald-300">{{ $withPhoneCount }}</div>
                            <div class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">💬 Con WhatsApp</div>
                        </div>
                        <div class="p-2.5 rounded-2xl bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 text-center">
                            <div class="text-base font-black text-indigo-700 dark:text-indigo-300">{{ $onlyEmailCount }}</div>
                            <div class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400">📧 Solo Email (Sin Tel)</div>
                        </div>
                        <div class="p-2.5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-center">
                            <div class="text-base font-black text-amber-700 dark:text-amber-300">{{ $withExactDateCount }}</div>
                            <div class="text-[10px] font-bold text-amber-600 dark:text-amber-400">📅 Con Día Exacto</div>
                        </div>
                        <div class="p-2.5 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-center">
                            <div class="text-base font-black text-rose-700 dark:text-rose-300">{{ $musicInterestCount }}</div>
                            <div class="text-[10px] font-bold text-rose-600 dark:text-rose-400">🎵 Citan Música/Prov.</div>
                        </div>
                        <div class="p-2.5 rounded-2xl bg-purple-50 dark:bg-purple-950/40 border border-purple-200 dark:border-purple-800 text-center">
                            <div class="text-base font-black text-purple-700 dark:text-purple-300">{{ $alreadyImportedCount }} / {{ $totalFair }}</div>
                            <div class="text-[10px] font-bold text-purple-600 dark:text-purple-400">📥 Ya en Eventos</div>
                        </div>
                        <div class="p-2.5 rounded-2xl bg-cyan-50 dark:bg-cyan-950/40 border border-cyan-200 dark:border-cyan-800 text-center">
                            <div class="text-base font-black text-cyan-700 dark:text-cyan-300">💬{{ $waSentCount }} · 📧{{ $emailSentCount }}</div>
                            <div class="text-[10px] font-bold text-cyan-600 dark:text-cyan-400">✅ Enviados</div>
                        </div>
                    </div>

                    <!-- Configuración del Envío y Plantilla Personalizada -->
                    <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 rounded-2xl p-3.5 space-y-3">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-extrabold text-slate-700 dark:text-slate-200">Firma del mensaje:</span>
                                <button type="button" wire:click="setFairSenderBrand('miguel')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer transition {{ $fairSenderBrand === 'miguel' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                                    👑 Miguel
                                </button>
                                <button type="button" wire:click="setFairSenderBrand('fran')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer transition {{ $fairSenderBrand === 'fran' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                                    🎧 Fran
                                </button>
                                <button type="button" wire:click="setFairSenderBrand('ezequiel')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer transition {{ $fairSenderBrand === 'ezequiel' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                                    👥 Ezequiel
                                </button>

                                <span class="h-4 w-px bg-slate-300 dark:bg-slate-700 mx-1"></span>

                                <label class="text-xs font-extrabold text-slate-700 dark:text-slate-200">Estado inicial al importar:</label>
                                <select wire:model="fairInitialStatus" class="text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 py-1 px-2">
                                    <option value="no_response">⏳ Sin Respuesta (Con seguimiento)</option>
                                    <option value="draft">📝 Borrador</option>
                                    <option value="on_hold">⏸️ En Espera (En pausa)</option>
                                </select>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="toggleFairCsvEditor" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 cursor-pointer">
                                    {{ $fairShowCsvEditor ? '🔼 Ocultar CSV / Excel' : '📋 Pegar otro Excel / CSV' }}
                                </button>
                                <button type="button" wire:click="resetFairTemplate" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 hover:bg-amber-50 cursor-pointer">
                                    🔄 Restaurar texto Feria
                                </button>
                            </div>
                        </div>

                        @if($fairShowCsvEditor)
                            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Pega aquí las filas de cualquier Excel o CSV de Feria (Nombre, Email, Teléfono, Fecha/Año, Comentarios):</label>
                                    <button type="button" wire:click="parseFairCsvInput" class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg cursor-pointer">
                                        🔍 Analizar Datos Pegados
                                    </button>
                                </div>
                                <textarea wire:model="fairRawCsv" rows="4" class="w-full text-xs font-mono p-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200"></textarea>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
                            <div class="lg:col-span-2">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-xs font-extrabold text-slate-700 dark:text-slate-300">
                                        💬 / 📧 Mensaje personalizado para cada pareja (soporta <code class="text-indigo-600 dark:text-indigo-400">{nombre}</code>, <code class="text-indigo-600 dark:text-indigo-400">{enlace_dossier_tarifas}</code> y <code class="text-indigo-600 dark:text-indigo-400">{enlace_presupuesto}</code>):
                                    </label>
                                </div>
                                <textarea wire:model="fairMessageTemplate" rows="5" class="w-full text-xs p-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 leading-relaxed"></textarea>
                            </div>
                            <div class="flex flex-col justify-between space-y-2">
                                <div>
                                    <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 mb-1">📧 Asunto del Correo Electrónico:</label>
                                    <input type="text" wire:model="fairEmailSubject" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 font-bold">
                                </div>
                                <div class="p-3 rounded-xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/70 text-[11px] text-amber-900 dark:text-amber-200 space-y-1">
                                    <div class="font-extrabold flex items-center gap-1"><span>💡</span> ¿Cómo funciona si no tienen fecha ni sitio?</div>
                                    <p class="leading-snug">
                                        Al importar o enviar, el sistema crea el <strong>Cliente</strong> y su <strong>Evento</strong> con lugar <em>«Por definir (Feria Bridal Market)»</em> y su año previsto (o la fecha real en las 8 parejas que ya la pusieron en comentarios). Cada pareja recibe su propio enlace único a <code class="font-bold">/presupuesto?evento=token</code>.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- BARRA DE 3 ACCIONES MASIVAS EN 1 CLIC -->
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-700 grid grid-cols-1 md:grid-cols-3 gap-2.5">
                            <button type="button" wire:click="importSelectedFairLeads" wire:loading.attr="disabled" class="py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-xs shadow-md shadow-indigo-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
                                <span wire:loading.remove wire:target="importSelectedFairLeads">📥 1. Crear Clientes y Eventos ({{ $selectedFair }} selec.)</span>
                                <span wire:loading wire:target="importSelectedFairLeads">⏳ Creando fichas de clientes y eventos...</span>
                            </button>

                            <button type="button" wire:click="sendFairBulkEmails" wire:loading.attr="disabled" class="py-2.5 px-4 rounded-xl bg-purple-600 hover:bg-purple-700 active:bg-purple-800 text-white font-extrabold text-xs shadow-md shadow-purple-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
                                <span wire:loading.remove wire:target="sendFairBulkEmails">📧 2. Enviar Email Masivo a Seleccionados</span>
                                <span wire:loading wire:target="sendFairBulkEmails">⏳ Enviando correos personalizados...</span>
                            </button>

                            <button type="button" wire:click="sendFairBulkWhatsAppBatch(10)" wire:loading.attr="disabled" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
                                <span wire:loading.remove wire:target="sendFairBulkWhatsAppBatch">💬 3. Enviar Lote WhatsApp (10 siguientes)</span>
                                <span wire:loading wire:target="sendFairBulkWhatsAppBatch">⏳ Enviando WhatsApps...</span>
                            </button>
                        </div>
                    </div>

                    <!-- Filtros de la Tabla y Selección Masiva -->
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" wire:click="setFairFilter('all')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer {{ $fairFilter === 'all' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                                Todos ({{ $totalFair }})
                            </button>
                            <button type="button" wire:click="setFairFilter('with_date')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer {{ $fairFilter === 'with_date' ? 'bg-amber-600 text-white' : 'bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300' }}">
                                📅 Con Fecha Exacta ({{ $withExactDateCount }})
                            </button>
                            <button type="button" wire:click="setFairFilter('music_interest')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer {{ $fairFilter === 'music_interest' ? 'bg-rose-600 text-white' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-800 dark:text-rose-300' }}">
                                🎵 Citan Música/Proveedores ({{ $musicInterestCount }})
                            </button>
                            <button type="button" wire:click="setFairFilter('with_phone')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer {{ $fairFilter === 'with_phone' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300' }}">
                                💬 Con Teléfono ({{ $withPhoneCount }})
                            </button>
                            <button type="button" wire:click="setFairFilter('only_email')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer {{ $fairFilter === 'only_email' ? 'bg-indigo-600 text-white' : 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-800 dark:text-indigo-300' }}">
                                📧 Solo Email ({{ $onlyEmailCount }})
                            </button>
                            <button type="button" wire:click="setFairFilter('pending')" class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer {{ $fairFilter === 'pending' ? 'bg-cyan-600 text-white' : 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-800 dark:text-cyan-300' }}">
                                ⏳ Pendientes de envío
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="selectAllFairRows(true)" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer">
                                ☑️ Marcar visibles
                            </button>
                            <span class="text-slate-300">|</span>
                            <button type="button" wire:click="selectAllFairRows(false)" class="text-xs font-bold text-slate-500 hover:underline cursor-pointer">
                                ⬜ Desmarcar visibles
                            </button>
                        </div>
                    </div>

                    <!-- Tabla de Parejas Inscritas en la Feria -->
                    <div class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto max-h-96">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-xs">
                                <thead class="bg-slate-100 dark:bg-slate-800/90 sticky top-0 z-10">
                                    <tr>
                                        <th class="px-3 py-2.5 text-left font-black text-slate-600 dark:text-slate-300 w-8">#</th>
                                        <th class="px-3 py-2.5 text-left font-black text-slate-600 dark:text-slate-300">Novios / Contacto</th>
                                        <th class="px-3 py-2.5 text-left font-black text-slate-600 dark:text-slate-300">Teléfono & Email</th>
                                        <th class="px-3 py-2.5 text-left font-black text-slate-600 dark:text-slate-300">Fecha / Año Boda</th>
                                        <th class="px-3 py-2.5 text-left font-black text-slate-600 dark:text-slate-300">Comentarios en Feria</th>
                                        <th class="px-3 py-2.5 text-left font-black text-slate-600 dark:text-slate-300">Ficha Evento</th>
                                        <th class="px-3 py-2.5 text-right font-black text-slate-600 dark:text-slate-300">Envío Directo</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/70 bg-white dark:bg-slate-900">
                                    @foreach($fairRows as $idx => $row)
                                        @php
                                            $showRow = match ($fairFilter) {
                                                'with_date' => !empty($row['has_exact_date']),
                                                'with_phone' => !empty($row['has_phone']),
                                                'only_email' => empty($row['has_phone']) && !empty($row['has_email']),
                                                'music_interest' => !empty($row['mentions_music']),
                                                'pending' => empty($row['wa_sent']) && empty($row['email_sent']),
                                                default => true,
                                            };
                                        @endphp
                                        @if($showRow)
                                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition {{ !empty($row['selected']) ? '' : 'opacity-60' }}">
                                                <td class="px-3 py-2.5 whitespace-nowrap">
                                                    <input type="checkbox" wire:click="toggleFairRow({{ $idx }})" @checked(!empty($row['selected'])) class="rounded text-indigo-600 focus:ring-indigo-500 h-4 w-4 cursor-pointer">
                                                </td>
                                                <td class="px-3 py-2.5">
                                                    <div class="font-extrabold text-slate-900 dark:text-white flex items-center gap-1.5">
                                                        <span>{{ $row['name'] }}</span>
                                                        @if(!empty($row['mentions_music']))
                                                            <span class="text-[9px] px-1.5 py-0.2 rounded-full bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 font-black" title="Menciona música o proveedores en sus comentarios">🎵 Música/Prov.</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-[10px] text-slate-400">Saludo: «¡Hola {{ $row['first_name'] }}!»</div>
                                                </td>
                                                <td class="px-3 py-2.5 whitespace-nowrap">
                                                    @if(!empty($row['has_phone']))
                                                        <div class="font-bold text-emerald-700 dark:text-emerald-400">📱 {{ $row['phone'] }}</div>
                                                    @else
                                                        <div class="font-bold text-amber-600 dark:text-amber-400">📵 Sin teléfono</div>
                                                    @endif
                                                    @if(!empty($row['has_email']))
                                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[190px]" title="{{ $row['email'] }}">✉️ {{ $row['email'] }}</div>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2.5 whitespace-nowrap">
                                                    @if(!empty($row['has_exact_date']))
                                                        <span class="px-2 py-0.5 rounded-lg bg-amber-100 text-amber-900 dark:bg-amber-950/80 dark:text-amber-300 font-black text-[11px]">
                                                            {{ $row['date_label'] }}
                                                        </span>
                                                    @else
                                                        <span class="px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-semibold text-[11px]">
                                                            {{ $row['date_label'] }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2.5 max-w-xs">
                                                    @if(!empty($row['comments']))
                                                        <div class="text-[11px] text-slate-700 dark:text-slate-300 line-clamp-2" title="{{ $row['comments'] }}">
                                                            💬 {{ $row['comments'] }}
                                                        </div>
                                                    @else
                                                        <span class="text-[10px] text-slate-400 italic">Sin comentarios adicionales</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2.5 whitespace-nowrap">
                                                    @if(!empty($row['existing_event_id']))
                                                        <a href="{{ route('admin.events.show', $row['existing_event_id']) }}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 font-bold text-[11px] border border-indigo-200 dark:border-indigo-800">
                                                            <span>✅ Ver Ficha #{{ $row['existing_event_id'] }}</span>
                                                            <span>↗</span>
                                                        </a>
                                                    @else
                                                        <span class="text-[10px] text-slate-400 font-semibold">Pendiente de crear</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2.5 whitespace-nowrap text-right">
                                                    <div class="inline-flex items-center gap-1.5">
                                                        @if(!empty($row['has_phone']))
                                                            <button type="button"
                                                                    wire:click="sendFairSingleWhatsApp({{ $idx }})"
                                                                    wire:loading.attr="disabled"
                                                                    class="px-2.5 py-1 rounded-lg font-extrabold text-[11px] transition cursor-pointer flex items-center gap-1 {{ !empty($row['wa_sent']) ? 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs' }}"
                                                                    title="Importar (si no existe) y enviar promoción por WhatsApp">
                                                                <span>{{ !empty($row['wa_sent']) ? '✅ WA' : '💬 WA' }}</span>
                                                            </button>
                                                        @endif

                                                        @if(!empty($row['has_email']))
                                                            <button type="button"
                                                                    wire:click="sendFairSingleEmail({{ $idx }})"
                                                                    wire:loading.attr="disabled"
                                                                    class="px-2.5 py-1 rounded-lg font-extrabold text-[11px] transition cursor-pointer flex items-center gap-1 {{ !empty($row['email_sent']) ? 'bg-purple-100 text-purple-900 dark:bg-purple-950/80 dark:text-purple-300 border border-purple-300 dark:border-purple-700' : 'bg-purple-600 hover:bg-purple-700 text-white shadow-xs' }}"
                                                                    title="Importar (si no existe) y enviar promoción por Email">
                                                                <span>{{ !empty($row['email_sent']) ? '✅ Email' : '📧 Email' }}</span>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- Pie del Modal -->
                <div class="px-5 py-3 bg-slate-50 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-2 shrink-0">
                    <div class="text-[11px] text-slate-500 dark:text-slate-400">
                        💡 <strong>Consejo:</strong> Pulsa primero <strong>«1. Crear Clientes y Eventos»</strong>, luego <strong>«2. Enviar Email Masivo»</strong> (así las 45 parejas reciben el Dossier al instante, incluidas las 7 que no dejaron teléfono) y después envía los <strong>WhatsApps</strong> por lotes o fila a fila.
                    </div>
                    <button type="button" wire:click="closeFairModal" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-bold text-xs cursor-pointer shrink-0">
                        Cerrar ventana
                    </button>
                </div>

            </div>
        </div>
    @endif
</div>
