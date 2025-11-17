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
                    <span class="text-sm font-medium text-gray-700">Seguimiento</span>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                        <a href="{{ route('reclutamiento.postulantes.index') }}"
                            class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Postulantes</a>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Encabezado principal --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            GESTIÓN DE POSTULANTES
        </h1>

        <div class = "flex items-center gap-3 mb-4">
            <button wire:click="openModal"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl shadow hover:bg-indigo-700 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                Nuevo Postulante
            </button>

            {{-- Botón importación --}}
            <button wire:click="openImportModal"
                class="flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl shadow transition-all">
                Importar Excel
            </button>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-6 mb-6">

        <div class="w-full md:w-1/2 bg-white p-5 rounded-xl shadow border border-gray-200">
            <label for="search" class="block text-sm font-semibold text-gray-700 mb-1">Buscar postulante</label>
            <input
                type="text"
                id="search"
                wire:model.live="search"
                placeholder="Buscar por nombre, apellido o DNI..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm"
            />
        </div>

        <div class="w-full md:w-1/2 bg-white p-5 rounded-xl shadow border border-gray-200">
            <div class="flex items-end gap-4">

                <div wire:ignore class="flex-1">
                    <label for="rango_fecha" class="block text-sm font-semibold text-gray-700 mb-1">Rango de fechas</label>
                    <input
                        type="text"
                        id="rango_fecha"
                        placeholder="Ingrese intervalo"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                </div>

                <div class="w-32 flex-shrink-0">
                    @php
                        $isFiltered = !empty($fecha_inicio) && !empty($fecha_fin);

                        $totalApplicantsOverall = $totalApplicantsOverall ?? 0;

                        $countToShow = $isFiltered ? $totalPostulantesRango : $totalApplicantsOverall;
                        $title = $isFiltered ? 'Encontrados' : 'Total General';
                        $color = $isFiltered ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700';
                    @endphp

                    <div class="{{ $color }} p-3 rounded-lg text-center shadow-md border border-gray-100">
                        <div class="text-xs font-medium uppercase truncate">{{ $title }}</div>
                        <div class="text-2xl font-bold mt-1">{{ $countToShow }}</div>
                    </div>
                </div>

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
        <button wire:click="exportExcel"
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            Exportar Excel
        </button>

        <button wire:click="exportPDF"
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Apellido</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">DNI</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Correo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Teléfono</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dirección</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nacimiento</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($postulantes as $postulante)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $postulante->id }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $postulante->nombre }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $postulante->apellido }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $postulante->dni }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $postulante->email }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $postulante->telefono }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $postulante->direccion }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($postulante->fecha_nacimiento)->format('d/m/Y') }}
                            </td>
                            {{-- Estado --}}
                            <td class="px-6 py-3 text-center">
                                @if($postulante->estado == 1)
                                    <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                        Activo
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            {{-- Acciones --}}
                            <td class="px-6 py-4 text-sm font-medium relative h-full flex items-center justify-center gap-3">
                                <button wire:click="edit({{ $postulante->id }})"
                                    class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition"
                                    title="Editar registro">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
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
                                                    wire:click="delete({{ $postulante->id }})"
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
                            <td colspan="9"
                                class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                No se encontraron postulantes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Paginación --}}
            <div class="mt-4">
                {{ $postulantes->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 relative">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $postulante_id ? 'Editar Postulante' : 'Nuevo Postulante' }}
                </h2>

                <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" wire:model="nombre"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Apellido</label>
                        <input type="text" wire:model="apellido"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('apellido') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">DNI</label>
                        <input type="text" wire:model="dni" maxlength="8"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('dni') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Correo</label>
                        <input type="email" wire:model="email"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <input type="text" wire:model="telefono" maxlength="9"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('telefono') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dirección</label>
                        <input type="text" wire:model="direccion"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('direccion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha de nacimiento</label>
                        <input type="date" wire:model="fecha_nacimiento"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('fecha_nacimiento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Estado</label>
                        <select wire:model="estado"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    <div class="flex justify-end md:col-span-2 gap-3 pt-4 border-t mt-2">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-indigo-700 shadow">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal de importación de Excel --}}
    @if ($showImportModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
        <!-- Contenedor del modal -->
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] flex flex-col relative">
            
            <!-- Encabezado -->
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">
                    Importar postulantes desde Excel
                </h2>
            </div>

            <!-- Contenido con scroll interno -->
            <div class="px-6 py-4 overflow-y-auto flex-1">
                {{-- Selección de archivo --}}
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">Seleccionar archivo</label>
                    <input type="file" wire:model="archivoExcel" accept=".xlsx,.xls,.csv"
                        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">

                    @error('archivoExcel')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    @if ($archivoExcel)
                        <p class="text-sm text-gray-600 mt-1">
                            <strong>Archivo seleccionado:</strong> {{ $archivoExcel->getClientOriginalName() }}
                        </p>
                    @endif
                </div>

                {{-- Errores de importación --}}
                @if ($importErrors)
                    <div class="overflow-x-auto bg-red-50 border border-red-300 rounded-lg mt-4">
                        <h5 class="text-md font-semibold px-4 pt-3 text-red-700">Errores de importación:</h5>
                        <div class="max-h-[40vh] overflow-y-auto">
                            <table class="min-w-full text-sm text-left text-gray-700 mt-2">
                                <thead class="bg-red-100 border-b border-red-200 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-2">Fila</th>
                                        <th class="px-4 py-2">Campo</th>
                                        <th class="px-4 py-2">Error</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($importErrors as $failure)
                                        <tr class="border-b border-red-200 hover:bg-red-100">
                                            <td class="px-4 py-2">{{ $failure['row'] }}</td>
                                            <td class="px-4 py-2">{{ $failure['attribute'] }}</td>
                                            <td class="px-4 py-2 text-red-700">
                                                {{ implode(', ', $failure['errors']) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3 px-6 py-4 border-t">
                <button type="button" wire:click="closeImportModal"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                    Cancelar
                </button>

                <button wire:click="importarExcel"
                    class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800 shadow">
                    Importar
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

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

                    /// → enviamos a Livewire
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
