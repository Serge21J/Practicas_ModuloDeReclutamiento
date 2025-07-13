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
                    <a href="" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">
                        Listar inscritos: {{ $institucion }}
                    </a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="items-center my-8">
        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl"> VER INSCRITOS
        </h1>
    </div>

    <!-- 🟦 Filtros -->
    <div class="bg-white p-6 rounded-xl shadow-md my-6 border border-gray w-full">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Filtros de búsqueda</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-4">
            <!-- 🔍 Buscar -->
            <div class="md:col-span-4">
                <label for="search" class="block text-sm font-semibold text-gray-700 mb-1">Buscar</label>
                <input type="text" id="simple-search" wire:model.live="search" placeholder="Buscar inscrito..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm" />
            </div>

            <!-- 📚 Programa -->
            <div class="md:col-span-2">
                <label for="programa" class="block text-sm font-semibold text-gray-700 mb-1">Programa</label>
                <select id="programa" wire:model.live="filtro_programa"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                    <option value="">Todos</option>
                    @foreach ($programas as $programa)
                        <option value="{{ $programa->id }}">{{ $programa->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 🏷️ Mención -->
            <div class="md:col-span-2">
                <label for="mencion" class="block text-sm font-semibold text-gray-700 mb-1">Mención</label>
                <select id="mencion" wire:model.live="filtro_mencion"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                    <option value="">Todas</option>
                    @foreach ($menciones as $mencion)
                        <option value="{{ $mencion->id }}">{{ $mencion->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 📆 Rango de fechas -->
            <div wire:ignore class="md:col-span-2">
                <label for="rango_fecha" class="block text-sm font-semibold text-gray-700 mb-1">Rango de fechas</label>
                <input type="text" id="rango_fecha" placeholder="Ingrese intervalo"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- ✅ Switch: Mis inscritos -->
            <div class="md:col-span-2 flex items-center gap-3 justify-center">
                <label class="text-sm font-semibold text-gray-700">Mis inscritos</label>
                <button type="button" wire:click="$toggle('filtro_mis_inscritos')"
                    class="relative inline-flex items-center h-6 w-11 rounded-full transition-colors duration-200 ease-in-out
                {{ $filtro_mis_inscritos ? 'bg-blue-600' : 'bg-gray-300' }}">
                    <span
                        class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform duration-200 ease-in-out
                    {{ $filtro_mis_inscritos ? 'translate-x-6' : 'translate-x-1' }}">
                    </span>
                </button>
            </div>

            @can('filtrar_asesores')
            <!-- 👤 Asesor en columna 4 de la segunda fila -->
            <div class="md:col-start-9 md:col-span-2">
                <label for="asesor" class="block text-sm font-semibold text-gray-700 mb-1">Asesor</label>
                <select id="asesor" wire:model.live="filtro_asesor"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                    <option value="">Todos</option>
                    @foreach ($asesores as $asesor)
                        <option value="{{ $asesor->id }}">{{ $asesor->name }}</option>
                    @endforeach
                </select>
            </div>
            @endcan
        </div>
    </div>




    @can('generar_reportes_seguimiento')
        <div class="w-full flex justify-end mt-4 gap-4">
            <button wire:click="exportarInscritos"
                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow transition duration-150 ease-in-out">
                <!-- Icono de Excel -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-1" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M448 0H160c-17.7 0-32 14.3-32 32v96H96c-17.7 0-32 14.3-32 32v288c0 17.7 14.3 32 32 32h320c17.7 0 32-14.3 32-32V32c0-17.7-14.3-32-32-32zM192 64h224v64H192V64zm144.6 300.2L304 336l-32 40-32-40-32 28.2L144 272l64-48 32 40 32-40 32 40 64-48-64 140.2z" />
                </svg>
                Excel
            </button>
            <button wire:click="exportarInscritosPDF"
                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md shadow transition duration-150 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-1" fill="currentColor"
                    viewBox="0 0 384 512">
                    <path
                        d="M181.9 256.2c0-22.1 13.1-42.5 32.4-53.5l21.4 32.2c-6.1 4-10.2 11-10.2 18.8 0 12.4 10.1 22.5 22.5 22.5h11.1c8.3 0 15 6.7 15 15v13.8c0 8.3-6.7 15-15 15h-11.1c-30.3 0-55-24.7-55-55zM369.9 97.9L286.1 14.1C277.4 5.4 265.6 0 253.1 0H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V132.9c0-12.5-5.4-24.3-14.1-33zM256 52l76.1 76.1H256V52zM192 384c0 17.7-14.3 32-32 32s-32-14.3-32-32v-64c0-17.7 14.3-32 32-32s32 14.3 32 32v64z" />
                </svg>
                PDF
            </button>
        </div>
    @endcan

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-2 border border-gray-200">

        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('dni')">
                        DNI
                        @if ($sortField === 'dni')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('apellidos')">
                        APELLIDOS
                        @if ($sortField === 'apellidos')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('nombres')">
                        NOMBRES
                        @if ($sortField === 'nombres')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('programa_id')">
                        PROGRAMA
                        @if ($sortField === 'programa_id')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('mencion_id')">
                        MENCIÓN
                        @if ($sortField === 'mencion_id')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('celular')">
                        CELULAR
                        @if ($sortField === 'celular')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer w-48" wire:click="sortBy('rev_v_estado')">
                        ESTADO VENTA
                        @if ($sortField === 'rev_v_estado')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer w-48" wire:click="sortBy('pv_estado')">
                        ESTADO POSTVENTA
                        @if ($sortField === 'rev_v_estado')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer w-48" wire:click="sortBy('fecha')">
                        FECHA INSCRIPCIÓN
                        @if ($sortField === 'fecha')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3 cursor-pointer w-48" wire:click="sortBy('asesor_venta')">
                        ASESOR
                        @if ($sortField === 'asesor_venta')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th scope="col" class="px-6 py-3">
                        ACCIONES
                    </th>
                </tr>
            </thead>
            <tbody>
    @forelse ($inscritos as $inscrito)
        @php

            $user = auth()->user();
            $roles = $user->roles->pluck('name');

            $estado = null;
            $colorFila = 'bg-white';
            $badgeClass = 'text-gray-800';

            if ($roles->contains(fn($r) => Str::startsWith($r, 'asesor_venta') || Str::startsWith($r, 'jefe_venta'))) {
                $estado = $inscrito->rev_v_estado;
            } elseif ($roles->contains('postventa')) {
                $estado = $inscrito->pv_estado;
            }

            if ($estado === 'PENDIENTE') {
                $colorFila = 'bg-yellow-50';
                $badgeClass = 'text-yellow-800';
            } elseif ($estado === 'APROBADO') {
                $colorFila = 'bg-green-50';
                $badgeClass = 'text-green-800';
            } elseif ($estado === 'OBSERVADO') {
                $colorFila = 'bg-red-100';
                $badgeClass = 'text-red-800';
            }

            if (!function_exists('badgeEstado')){
                function badgeEstado($estado) {
                    return match ($estado) {
                        'PENDIENTE' => '<span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-yellow-900 dark:text-yellow-300">PENDIENTE</span>',
                        'APROBADO' => '<span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-green-900 dark:text-green-300">APROBADO</span>',
                        'OBSERVADO' => '<span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-red-900 dark:text-red-300">OBSERVADO</span>',
                        default => '<span class="bg-gray-100 text-gray-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-gray-900 dark:text-gray-300">' . ($estado ?? 'SIN ESTADO') . '</span>',
                    };
                }
            }

        @endphp


        <tr class="{{ $colorFila }} border-b border-gray-200 hover:bg-gray-100 text-gray-900">
            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                {{ $inscrito->interesado->dni }}
            </th>
            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                {{ $inscrito->interesado->apellidos }}
            </th>
            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                {{ $inscrito->interesado->nombres }}
            </th>
            <td class="px-6 py-4">
                {{ $inscrito->programa->nombre }}
            </td>
            <td class="px-6 py-4">
                {{ $inscrito->mencion->nombre }}
            </td>
            <td class="px-6 py-4">
                {{ $inscrito->interesado->celular }}
            </td>
            <td class="px-6 py-4 font-normal">
                {!! badgeEstado($inscrito->rev_v_estado) !!}
            </td>
            <td class="px-6 py-4 font-normal">
                {!! badgeEstado($inscrito->pv_estado) !!}
            </td>

            <td class="px-6 py-4">
                {{ $inscrito->fecha ? \Carbon\Carbon::parse($inscrito->fecha)->format('d/m/Y') : '-' }}
            </td>
            <td class="px-6 py-4">
                {{ $inscrito->asesorVenta->name }}
            </td>
            <td class="px-6 py-4 space-x-1 whitespace-nowrap">
                @if (
                    $inscrito->asesorVenta->id === auth()->id() &&
                    $inscrito->pv_estado !== 'APROBADO' )
                    <a href="{{ route('inscrito.registro', ['institucion' => $institucion, 'interesado' => $inscrito->id]) }}?modo=edicion"
                        class="inline-flex items-center px-1.5 py-0.5 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                        Editar
                    </a>
                @endif

                <a href="{{ route('inscrito.registro', ['institucion' => $institucion, 'interesado' => $inscrito->id]) }}?modo=revision"
                    class="inline-flex items-center px-1.5 py-0.5 text-xs font-medium text-gray-800 bg-gray-200 rounded hover:bg-gray-300 transition">
                    Revisar
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="10" class="text-center py-4 text-gray-500">No hay inscritos registrados.</td>
        </tr>
    @endforelse
</tbody>

   


            </table>
            <!-- Paginación -->
            <div class="p-4">
                {{ $inscritos->links() }}
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#rango_fecha", {
            mode: "range", // Selección de rango
            locale: "es", // Español
            dateFormat: "d/m/Y", // Mostrar en formato español (día/mes/año)
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const fechaInicio = selectedDates[0].toISOString().split('T')[0];
                    const fechaFin = selectedDates[1].toISOString().split('T')[0];

                    // Enviar a Livewire en formato ISO (YYYY-MM-DD)
                    @this.set('fechaInicio', fechaInicio);
                    @this.set('fechaFin', fechaFin);

                    // Mostrar en formato visible dd/mm/yyyy
                    const mostrarInicio = selectedDates[0].toLocaleDateString('es-PE');
                    const mostrarFin = selectedDates[1].toLocaleDateString('es-PE');

                }
            }
        });
    });
</script>
