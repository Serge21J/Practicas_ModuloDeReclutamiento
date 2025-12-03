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
                    <span class="text-sm font-semibold text-blue-800">Evaluaciones de Postulación</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Encabezado --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold leading-none text-gray-900">
            EVALUACIONES DE POSTULACIÓN
        </h1>

        <div class="flex items-center gap-3 mb-4">

            {{-- Botón de regreso --}}
            <a href="{{ route('reclutamiento.postulaciones.index') }}"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
            </a>

            {{-- Nueva Evaluación --}}
            <button wire:click="create"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0Z" />
                </svg>
                Nueva Evaluación
            </button>
        </div>
    </div>

    {{-- Notificaciones --}}
    @if (session()->has('message'))
        <div
            class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <div>
                <p class="font-semibold">¡Éxito!</p>
                <p>{{ session('message') }}</p>
            </div>
        </div>
    @endif

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Evaluador</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Puntaje</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Comentarios</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($evaluaciones as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $item->usuario->nombre ?? '—' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $item->tipo ?? '—' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">
                                @if(is_numeric($item->puntaje))
                                    <div class="flex flex-col">
                                        <span class="font-semibold">{{ $item->puntaje }}%</span>

                                        @php $nivel = $this->interpretacionPuntaje($item->puntaje); @endphp

                                        <span class="
                                            mt-1 text-xs font-semibold px-2 py-1 rounded-full w-fit
                                            @if($nivel === 'Excelente') bg-green-100 text-green-700
                                            @elseif($nivel === 'Muy Bueno') bg-blue-100 text-blue-700
                                            @elseif($nivel === 'Bueno') bg-yellow-100 text-yellow-700
                                            @elseif($nivel === 'Suficiente') bg-orange-100 text-orange-700
                                            @else bg-red-100 text-red-700
                                            @endif
                                        ">
                                            {{ $nivel }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-gray-500">{{ $item->puntaje }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-600 truncate max-w-xs">{{ $item->comentarios ?? '—' }}</td>
                            <td class="px-6 py-3 text-center flex justify-center gap-3">
                                <button wire:click="edit({{ $item->id }})"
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
                                                    wire:click="delete({{ $item->id }})"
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
                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                No se encontraron evaluaciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    <div class="mt-4">
        {{ $evaluaciones->links() }}
    </div>

    {{-- Modal --}}
    @if ($modalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">

                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $evaluacion_id ? 'Editar Evaluación' : 'Nueva Evaluación' }}
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    {{-- Evaluador --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Evaluador</label>
                        <select wire:model="usuario_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Seleccione --</option>
                            @foreach ($evaluadores as $u)
                                <option value="{{ $u->id }}">{{ $u->nombre }}</option>
                            @endforeach
                        </select>
                        @error('usuario_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Fecha --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha</label>
                        <input type="date" wire:model="fecha"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('fecha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tipo --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipo de Evaluación</label>
                        <select wire:model.live="tipo"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione tipo</option>
                            @foreach ($tipos as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                        @error('tipo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    @if($tipo && isset($this->tiposEvaluacion[$tipo]))
                        @php $config = $this->tiposEvaluacion[$tipo]; @endphp

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Puntaje / Nivel
                            </label>

                            {{-- NUMÉRICO --}}
                            @if($config['tipo'] === 'numero')
                                <input 
                                    type="number"
                                    wire:model.live="puntaje"
                                    min="{{ $config['min'] }}"
                                    max="{{ $config['max'] }}"
                                    step="1"
                                    class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500"
                                >
                                <p class="text-xs text-gray-500 mt-1">
                                    Rango permitido: {{ $config['min'] }} - {{ $config['max'] }}
                                </p>
                            @else
                                <select 
                                    wire:model.live="puntaje"
                                    class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500"
                                >
                                    <option value="">Seleccione nivel</option>
                                    @foreach($config['opciones'] as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                            @endif

                            @error('puntaje') 
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                            @enderror
                        </div>
                    @endif

                    {{-- Interpretación en tiempo real --}}
                    @if(is_numeric($puntaje))
                        <p class="mt-2 text-sm font-semibold
                            @if($puntaje >= 90) text-green-700
                            @elseif($puntaje >= 80) text-blue-700
                            @elseif($puntaje >= 70) text-yellow-700
                            @elseif($puntaje >= 60) text-orange-700
                            @else text-red-700
                            @endif
                        ">
                            Interpretación: {{ $this->interpretacionPuntaje($puntaje) }}
                        </p>
                    @endif

                    {{-- Comentarios --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Comentarios</label>
                        <textarea wire:model="comentarios" rows="3"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Escribe observaciones o resultados relevantes..."></textarea>
                        @error('comentarios') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Botones --}}
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" wire:click="$set('modalOpen', false)"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-indigo-700 shadow">
                            {{ $evaluacion_id ? 'Actualizar' : 'Guardar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
