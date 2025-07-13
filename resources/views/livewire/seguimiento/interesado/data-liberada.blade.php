<div class="overflow-y-auto text-gray-900">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                 <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                    </svg>
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <a
                        class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Seguimiento</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <a href="{{ route('seguimiento.institucion.dataliberada', ['institucion' => $institucion]) }}"	 
                        class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Data Liberada</a>
                </div>
            </li>
        </ol>
    </nav>

    <div x-data="{ showNotification: false, timeout: null }"
        x-on:data-changed.window="showNotification = true; clearTimeout(timeout); timeout = setTimeout(() => showNotification = false, 3000)">

        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            DATA LIBERADA
        </h1>

        <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4">
            <!-- Contenedor del buscador y filtros -->
            <div class="bg-white p-6 rounded-xl shadow-md my-6 border border-gray w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-4">
                    <!-- Buscar -->
                    <div class="md:col-span-4">
                        <label for="simple-search" class="block text-sm font-semibold text-gray-700 mb-1">Buscar</label>
                        <input
                            type="text"
                            id="simple-search"
                            wire:model.live="search"
                            placeholder="Buscar interesado..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        />
                    </div>

                    <!-- Filtro por Programa -->
                    <div class="md:col-span-3">
                        <label for="programa" class="block text-sm font-semibold text-gray-700 mb-1">Programa</label>
                        <select
                            id="programa"
                            wire:model.live="filtro_programa"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >
                            <option value="">Todos</option>
                            @foreach ($programas as $programa)
                                <option value="{{ $programa->id }}">{{ $programa->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Mención -->
                    <div class="md:col-span-3">
                        <label for="mencion" class="block text-sm font-semibold text-gray-700 mb-1">Mención</label>
                        <select
                            id="mencion"
                            wire:model.live="filtro_mencion"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >
                            <option value="">Todas</option>
                            @foreach ($menciones as $mencion)
                                <option value="{{ $mencion->id }}">{{ $mencion->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Periodo -->
                    <div class="md:col-span-2">
                        <label for="periodo" class="block text-sm font-semibold text-gray-700 mb-1">Periodo</label>
                        <select
                            id="periodo"
                            wire:model.live="filtro_periodo"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >
                            <option value="">Todos</option>
                            @foreach ($periodos as $periodo)
                                <option value="{{ $periodo->id }}">{{ $periodo->periodo }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

        </div>
     

        <!-- Notificación -->
        @if (session()->has('message'))
            <div x-show="showNotification" x-transition
                class="fixed bottom-5 right-5 bg-green-500 text-white p-4 rounded-lg shadow-lg z-50"
                x-text="'{{ session('message') }}'"></div>
        @endif

        @if (session()->has('error'))
            <div x-show="showNotification" x-transition
                class="fixed bottom-5 right-5 bg-red-500 text-white p-4 rounded-lg shadow-lg z-50"
                x-text="'{{ session('error') }}'"></div>
        @endif


        {{-- AQUI SIGUE LA TABLA --}}

        <div>
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-2 border border-gray-200">
                <table class="w-full text-xs text-center rtl:text-right text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                APELLIDOS
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                NOMBRES
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                DNI
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                CELULAR
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                PROGRAMA
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                MENCIÓN
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                SEDE
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" >
                                ASESOR
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer">
                                PERIODO
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer w-48">
                                LEYENDA
                            </th>

                            <th scope="col" class="px-6 py-3">ACCIONES</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($interesados as $interesado)
                            <tr wire:key="interesado-{{ $interesado->id }}"
                                class="bg-white border-b border-gray-200 hover:bg-gray-50">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $interesado->apellidos }}
                                </th>
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $interesado->nombres }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->dni }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->celular }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->programa?->nombre }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->mencion?->nombre }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->sede }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->asesorVenta->name ?? 'No asignado' }}
                                </th>
                                <th class="px-6 py-4 font-normal text-gray-500">
                                    {{ $interesado->periodo->periodo }}
                                </th>
                                <th class="px-0 py-4 font-normal text-gray-500">
                                    <span
                                        class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">
                                        {{ $interesado->leyenda }}
                                    </span>
                                </th>

                                <td class="px-6 py-4">
                                    <div class="flex flex-col md:flex-row items-center justify-center gap-3 space-x-4">
                                        <button 
                                            wire:click="tomarInteresado({{ $interesado->id }})"
                                            class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors duration-200 shadow-md hover:shadow-lg"
                                            title="Tomar interesado"
                                        >
                                            <!-- Ícono SVG de check -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Inscribir
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-gray-500">
                                    No se encontraron registros.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <!-- Paginación -->
                <div class="p-4">
                    {{ $interesados->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
