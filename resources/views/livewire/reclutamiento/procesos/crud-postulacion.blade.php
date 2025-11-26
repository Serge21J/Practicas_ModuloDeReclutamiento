<div class="text-gray-900">

    {{-- Breadcrumb --}}
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-800">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 1 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                    </svg>
                    Inicio
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Reclutamiento</span>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <a href="{{ route('reclutamiento.postulaciones.index') }}"
                        class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Potulaciones</a>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Encabezado principal --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            GESTIÓN DE POSTULACIONES
        </h1>

        <button wire:click="openModal"
            class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl shadow hover:bg-indigo-700 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            Nueva Postulación
        </button>
    </div>

    {{-- FILTROS DE BÚSQUEDA --}}
    <div class="bg-white p-6 mb-6 rounded-xl shadow border border-gray-200">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            {{-- Postulante (por nombre o DNI) --}}
            <div class="relative">
                <label for="postulante" class="block text-sm font-medium text-gray-700 mb-1">
                    Postulante (DNI o nombre)
                </label>

                <input
                    type="text"
                    id="postulante"
                    wire:model.debounce.300ms="filtro_postulante"
                    placeholder="Buscar por DNI o nombre"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                    autocomplete="off"
                >

                {{-- Dropdown de sugerencias --}}
                @if($sugerenciasPostulantes->isNotEmpty())
                    <ul class="absolute z-50 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-48 overflow-y-auto mt-1">
                        @foreach($sugerenciasPostulantes as $item)
                            <li
                                wire:click="seleccionarPostulante({{ $item->id }})"
                                class="px-4 py-2 text-sm hover:bg-indigo-100 cursor-pointer"
                            >
                                <span class="font-semibold">
                                    {{ $item->nombre }} {{ $item->apellido }}
                                </span>
                                <span class="text-gray-500">
                                    - {{ $item->dni }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>


            {{-- Vacantes --}}
            <div x-data="{ 
                    open: false, 
                    get selectedCount() { 
                        return @js($filtro_vacantes).length 
                    } 
                }"
                @click.away="open = false"
                class="relative">
                
                <label for="vacantes" class="block text-sm font-medium text-gray-700 mb-1">Vacantes</label>

                {{-- Botón Desplegable --}}
                <button @click="open = !open" 
                    type="button" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-700
                        focus:ring-indigo-500 focus:border-indigo-500 flex justify-between items-center transition ease-in-out duration-150">
                    <span class="truncate">
                        <template x-if="selectedCount === 0">
                            <span>Seleccionar vacantes</span>
                        </template>
                        <template x-if="selectedCount === 1">
                            <span>1 vacante seleccionada</span>
                        </template>
                        <template x-if="selectedCount > 1">
                            <span x-text="`${selectedCount} vacantes seleccionadas`"></span>
                        </template>
                    </span>
                    <svg class="h-5 w-5 ml-2 -mr-1 transition-transform" 
                        :class="{'rotate-180': open}"
                        viewBox="0 0 20 20" 
                        fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                {{-- Contenido Desplegable --}}
                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute z-10 mt-1 w-full bg-white rounded-lg shadow-xl border border-gray-200 overflow-hidden"
                    style="display: none;">
                    
                    <div class="max-h-60 overflow-y-auto">
                        {{-- Opción para deseleccionar todo --}}
                        <div class="sticky top-0 bg-gray-50 p-2 border-b border-gray-200 z-10">
                            <label class="flex items-center space-x-2 text-sm text-indigo-600 hover:text-indigo-800 cursor-pointer">
                                <input type="checkbox"
                                    wire:click="$set('filtro_vacantes', [])"
                                    {{ empty($filtro_vacantes) ? 'checked' : '' }}
                                    class="rounded text-indigo-600 focus:ring-indigo-500" />
                                <span class="font-medium">Limpiar selección</span>
                            </label>
                        </div>

                        {{-- Opciones de Vacantes --}}
                        @foreach($vacantesAgrupadas as $nombre => $grupo)
                            <div class="p-2 hover:bg-gray-50 transition-colors">
                                <label class="flex items-center space-x-2 text-sm text-gray-700 cursor-pointer">
                                    <input type="checkbox" 
                                        value="{{ $nombre }}" 
                                        wire:model.live="filtro_vacantes"
                                        class="rounded text-indigo-600 focus:ring-indigo-500 border-gray-300" />
                                    <span>{{ $nombre }} <span class="text-gray-500">({{ count($grupo) }} aperturas)</span></span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Estado --}}
            <div>
                <label for="estado_postulacion_id" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <select id="estado_postulacion_id" wire:model="filtro_estado_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todos</option>
                    @foreach($estados as $e)
                        <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Fuente --}}
            <div>
                <label for="fuente_id" class="block text-sm font-medium text-gray-700 mb-1">Fuente</label>
                <select id="fuente_id" wire:model="filtro_fuente_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todas</option>
                    @foreach($fuentes as $f)
                        <option value="{{ $f->id }}">{{ $f->nombre }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Responsable --}}
            <div>
                <label for="usuario_id" class="block text-sm font-medium text-gray-700 mb-1">Responsable</label>
                <select id="usuario_id" wire:model="filtro_usuario_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todos</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id }}">{{ $u->nombre }} {{ $u->apellido }}</option>
                    @endforeach
                </select>
            </div>

                {{-- Rango de fechas --}}
            <div wire:ignore>
                <label for="rango_fecha" class="block text-sm font-semibold text-gray-700 mb-1">Rango de fechas</label>
                <input type="text" id="rango_fecha" placeholder="Ingrese intervalo"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
        </div>

        {{-- Botones de acción --}}
        <div class="flex justify-end mt-6 space-x-3">
            <button wire:click="buscar"
                class="px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition">
                Buscar
            </button>
            <button wire:click="limpiarFiltros"
                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
                Limpiar filtros
            </button>
        </div>
    </div>

    {{-- DASHBOARD --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 lg:col-span-1 flex flex-col transition duration-300 hover:shadow-xl">
            <h3 class="text-2xl font-extrabold text-gray-900 mb-6 border-b pb-3">Tasa de Éxito de Contratación</h3>
            <div class="flex flex-col flex-grow justify-center"> 
                @if($tasa_aprobados === 0 && $tasa_rechazados === 0 && ($fecha_inicio || $fecha_fin))
                    <p class="text-gray-500 italic text-center py-4">Sin datos para el rango seleccionado.</p>
                @else
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-green-50 border-l-4 border-green-500 rounded-lg transform hover:scale-[1.01] transition duration-200">
                            <span class="text-lg font-semibold text-green-800">Contratados</span>
                            <span class="text-3xl font-black text-green-700">{{ $tasa_aprobados }}%</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-red-50 border-l-4 border-red-500 rounded-lg transform hover:scale-[1.01] transition duration-200">
                            <span class="text-lg font-semibold text-red-800">Rechazados</span>
                            <span class="text-3xl font-black text-red-700">{{ $tasa_rechazados }}%</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Top 3 Fuentes Efectivas --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 lg:col-span-1 transition duration-300 hover:shadow-xl">
            <h3 class="text-2xl font-extrabold text-gray-900 mb-6 border-b pb-3"> Top Fuentes Efectivas</h3>
            @if(count($top_fuentes_efectivas) === 0 && ($fecha_inicio || $fecha_fin))
                <p class="text-gray-500 italic text-center py-4">Sin datos de contratados en el rango seleccionado.</p>
            @else
                <ol class="space-y-3 list-none p-0">
                    @foreach($top_fuentes_efectivas as $key => $f)
                        @php
                            $podium_classes = match ($key) {
                                0 => 'bg-yellow-50 border-yellow-500 text-yellow-800 ring-4 ring-yellow-200',
                                1 => 'bg-gray-100 border-gray-500 text-gray-800',
                                2 => 'bg-orange-100 border-orange-500 text-orange-800',
                                default => 'bg-gray-50 border-gray-200 text-gray-700',
                            };
                        @endphp
                        <li class="flex justify-between items-center p-3 rounded-xl border-l-4 font-semibold {{ $podium_classes }} transition duration-200 hover:shadow-md">
                            <span class="text-base flex items-center">
                                @if($key === 0) 
                                    🥇
                                @elseif($key === 1) 
                                    🥈
                                @elseif($key === 2) 
                                    🥉
                                @else
                                    {{ $key + 1 }}.
                                @endif
                                <span class="ml-2 truncate">{{ $f['fuente'] }}</span>
                            </span>
                            <div class="text-right">
                                <span class="block text-xl font-black">{{ $f['contratados'] }}</span>
                                <span class="text-xs font-normal text-gray-600">({{ $f['aprobados'] }} Aprobados)</span>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>


        {{-- Gráfico Principal --}}
        <div x-data="{ tipo: @entangle('grafico_tipo') }"
            class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 lg:col-span-1 flex flex-col transition duration-300 hover:shadow-xl">
            
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-extrabold text-gray-900"> Postulaciones por Estado</h3>
                
                <div role="group" aria-label="Seleccionar tipo de gráfico" class="inline-flex rounded-lg p-0.5 bg-gray-100 shadow-inner">
                    <button @click="$wire.cambiarTipoGrafico('barras')" 
                        :class="$wire.grafico_tipo === 'barras' ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-200'"
                        class="px-2 py-1 text-sm font-bold rounded-xl transition duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500"
                        aria-pressed="false"
                        aria-controls="graficoPrincipal">
                        Barras
                    </button>
                    <button @click="$wire.cambiarTipoGrafico('pastel')"
                        :class="$wire.grafico_tipo === 'pastel' ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-200'"
                        class="px-2 py-1 text-sm font-bold rounded-xl transition duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500"
                        aria-pressed="false"
                        aria-controls="graficoPrincipal">
                        Pastel
                    </button>
                </div>
            </div>

            <div class="relative flex-grow min-h-[300px]">
                @if (empty($grafico_data))
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-500 italic p-4 text-center">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 19.172A4 4 0 0110 17h4a4 4 0 01.828 2.172L16 21h-2l-1-1-1 1H8l-1-1-1 1H4l2-2zM12 11V3m0 0a4 4 0 014 4v4a4 4 0 01-4-4z"></path></svg>
                        <p class="text-lg">Sin datos para graficar en este periodo.</p>
                    </div>
                @else
                    <canvas id="graficoPrincipal" wire:ignore aria-live="polite" role="img" aria-label="Gráfico de postulaciones por estado"></canvas>
                @endif
            </div>
        </div>
    </div>

    {{-- Notificación --}}
    @if (session()->has('message'))
        <div
            class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 13l4 4L19 7" />
            </svg>
            <div>
                <p class="font-semibold">¡Éxito!</p>
                <p>{{ session('message') }}</p>
            </div>
        </div>
    @endif


    <div class="flex justify-end space-x-3 mb-4">
        <button wire:click="exportarExcel"
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            Exportar Excel
        </button>

        <button wire:click="exportarPDF"
            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
            Exportar PDF
        </button>
    </div>


    {{-- Tabla principal --}}
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Postulante</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Vacante</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Responsable</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($postulaciones as $p)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $p->id }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">
                                {{ $p->postulante->nombre ?? '' }} {{ $p->postulante->apellido ?? '' }}
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->vacante->cargo ?? '' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->estadoPostulacion->nombre ?? '' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->usuarioRegistro->nombre ?? '' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($p->fecha_postulacion)->format('d-m-Y') }}
                            </td>
                            <td class="px-6 py-3 text-center flex justify-center gap-3">

                                <button wire:click="editar({{ $p->id }})"
                                    class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition"
                                    title="Editar registro">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                {{-- Documentos --}}
                                <button wire:click="abrirDocumentos({{ $p->id }})"
                                    class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition"
                                    title="Ver Documentos">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>
                                </button>

                                {{-- Entrevista --}}
                                <a href="{{ route('reclutamiento.postulaciones.entrevistas', $p->id) }}"
                                    class="p-2 rounded-lg text-green-600 hover:bg-green-50 transition"
                                    title="Entrevista">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </a>
                                
                                {{-- Evaluaciones --}}
                                <a href="{{ route('reclutamiento.postulaciones.evaluaciones', $p->id) }}"
                                    class="p-2 rounded-lg text-purple-600 hover:bg-purple-50 transition"
                                    title="Evaluaciones">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25A3.375 3.375 0 0 1 13.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 0 1 3.375 3.375M9 15l2.25 2.25L15 12" />
                                    </svg>
                                </a>

                                {{-- Observaciones --}}
                                <a href="{{ route('reclutamiento.postulaciones.observaciones', $p->id) }}"
                                    class="p-2 rounded-lg text-amber-600 hover:bg-amber-50 transition"
                                    title="Observaciones">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Zm3.75 11.625a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </a>

                                {{-- Historial --}}
                                <a href="{{ route('reclutamiento.postulantes.historial', $p->postulante_id) }}"
                                    target="_blank"
                                    class="p-2 rounded-lg text-black-600 hover:bg-black-50 transition" 
                                    title="Ver Historial Completo">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                    </svg>
                                </a>

                                <!-- Botón Eliminar -->
                                <div x-data="{ showModal: false }" class="inline-block">
                                    <button 
                                        @click="showModal = true"
                                        class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition"
                                        title="Eliminar registro">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>

                                    <div 
                                        x-show="showModal" 
                                        x-transition.opacity 
                                        x-cloak
                                        @keydown.escape.window="showModal = false"
                                        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                        
                                        <div 
                                            @click.away="showModal = false"
                                            class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-sm text-center">
                                            
                                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">
                                                Confirmar eliminación
                                            </h2>
                                            <p class="text-gray-500 dark:text-gray-300 mb-6">
                                                ¿Estás seguro de que deseas eliminar este registro?
                                            </p>

                                            <!-- Botones -->
                                            <div class="flex justify-center gap-4">
                                                <button 
                                                    @click="showModal = false"
                                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300">
                                                    Cancelar
                                                </button>
                                                <button 
                                                    wire:click="eliminar({{ $p->id }})"
                                                    @click="showModal = false"
                                                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                                                    Sí, eliminar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                No se encontraron postulaciones.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Paginación --}}
            <div class="p-4">
                {{ $postulaciones->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl p-6 relative">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $postulacion_id ? 'Editar Postulación' : 'Nueva Postulación' }}
                </h2>

                <form wire:submit.prevent="guardar" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Postulante</label>
                        <select wire:model="postulante_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($postulantes as $p)
                                <option value="{{ $p->id }}">{{ $p->nombre }} {{ $p->apellido }}</option>
                            @endforeach
                        </select>
                        @error('postulante_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Vacante</label>
                        <select wire:model="vacante_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($vacantesActivas as $v)
                                @php
                                    $disponibles = $v->cantidad_vacantes - $v->vacantes_ocupadas;
                                @endphp
                                <option value="{{ $v->id }}">
                                    {{ $v->cargo }} ({{ $disponibles }} disponibles)
                                </option>
                            @endforeach
                        </select>
                        @error('vacante_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Estado de Postulación</label>
                        <select wire:model="estado_postulacion_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($estados as $e)
                                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                            @endforeach
                        </select>
                        @error('estado_postulacion_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fuente</label>
                        <select wire:model="fuente_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($fuentes as $f)
                                <option value="{{ $f->id }}">{{ $f->nombre }}</option>
                            @endforeach
                        </select>
                        @error('fuente_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Responsable</label>
                        <select wire:model="usuario_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($usuarios as $u)
                                <option value="{{ $u->id }}">{{ $u->nombre }} {{ $u->apellido }}</option>
                            @endforeach
                        </select>
                        @error('usuario_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha de Postulación</label>
                        <input type="date" wire:model="fecha_postulacion"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('fecha_postulacion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Observaciones</label>
                        <textarea wire:model="observaciones"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500"
                            rows="3"></textarea>
                    </div>

                    <div class="flex justify-end md:col-span-2 gap-3 pt-4 border-t mt-2">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                            Cancelar
                        </button>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-indigo-700 shadow">
                        Guardar
                    </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#rango_fecha", {
            mode: "range",
            locale: "es",
            dateFormat: "d/m/Y",
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {

                    // → convertimos a YYYY-MM-DD para la BD
                    const fechaInicio = selectedDates[0].toISOString().split('T')[0];
                    const fechaFin = selectedDates[1].toISOString().split('T')[0];

                    // → enviamos a Livewire
                    @this.set('fecha_inicio', fechaInicio);
                    @this.set('fecha_fin', fechaFin);

                    // → formato visible para el input
                    const mostrarInicio = selectedDates[0].toLocaleDateString('es-PE');
                    const mostrarFin = selectedDates[1].toLocaleDateString('es-PE');
                    instance.input.value = `${mostrarInicio} - ${mostrarFin}`;
                }
            }
        });
    });
</script>


<script>
    console.log('Script del gráfico cargado');
    let chart = null;

    function actualizarGrafico(data, type) {
        console.log('Actualizando gráfico con:', { data, type });
        console.log('Tipo recibido:', type, 'Tipo:', typeof type);
        
        const ctx = document.getElementById('graficoPrincipal');

        if (!ctx) {
            console.warn('Canvas #graficoPrincipal no encontrado');
            return;
        }

        if (!type || (type !== 'barras' && type !== 'pastel')) {
            console.warn('Tipo de gráfico inválido:', type);
            type = 'barras'; 
        }

        if (chart !== null) {
            chart.destroy();
            chart = null;
        }

        if (!data || Object.keys(data).length === 0) {
            console.warn('Sin datos para graficar');
            return;
        }

        const colores = [
            'rgba(59, 130, 246, 0.8)',
            'rgba(34, 197, 94, 0.8)',
            'rgba(239, 68, 68, 0.8)',
            'rgba(251, 146, 60, 0.8)', 
            'rgba(168, 85, 247, 0.8)',
            'rgba(14, 165, 233, 0.8)',
        ];

        const borderColores = colores.map(c => c.replace('0.8', '1'));

        const chartType = type === 'pastel' ? 'pie' : 'bar';
        console.log('Tipo de Chart.js a usar:', chartType);

        chart = new Chart(ctx, {
            type: chartType,
            data: {
                labels: Object.keys(data),
                datasets: [{
                    label: 'Postulaciones',
                    data: Object.values(data),
                    backgroundColor: colores,
                    borderColor: borderColores,
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: type === 'pastel' ? 'right' : 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: type === 'pastel' ? {} : {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        console.log(`Gráfico ${type} (${chartType}) actualizado correctamente`);
    }

    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOMContentLoaded');
        
        if (typeof Chart === 'undefined') {
            console.error('Chart.js NO está cargado');
            return;
        }
        console.log('Chart.js disponible');
        
        const initialData = @json($grafico_data);
        const initialType = @json($grafico_tipo);
        console.log('Datos iniciales:', initialData);
        console.log('Tipo inicial:', initialType);
        actualizarGrafico(initialData, initialType);
    });

    document.addEventListener('livewire:updated', () => {
        console.log('livewire:updated disparado');
        setTimeout(() => {
            const currentData = @json($grafico_data);
            const currentType = @json($grafico_tipo);
            console.log('Datos después de update:', currentData);
            console.log('Tipo después de update:', currentType);
            actualizarGrafico(currentData, currentType);
        }, 50);
    });

    window.addEventListener('dashboard-updated', (event) => {
        console.log('Evento dashboard-updated recibido:', event.detail);
        if (event.detail && event.detail.data) {
            actualizarGrafico(event.detail.data, event.detail.type);
        }
    });
    
    window.addEventListener('grafico-actualizado', (event) => {
        console.log('Evento grafico-actualizado recibido:', event.detail);
        if (event.detail && event.detail.data) {
            actualizarGrafico(event.detail.data, event.detail.tipo);
        }
    });
</script>
@endpush
