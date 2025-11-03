<div class="text-gray-900 dark:text-gray-100">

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
                    <span class="text-sm font-semibold text-blue-800">Observaciones de la Postulación</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Encabezado --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold leading-none text-gray-900">
            OBSERVACIONES DE LA POSTULACIÓN
        </h1>

        <div class="flex items-center gap-3 mb-4">

            {{-- Regresar --}}
            <a href="{{ route('reclutamiento.postulaciones.index') }}"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
            </a>

            {{-- Nueva observación --}}
            <button wire:click="create"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0Z" />
                </svg>
                Nueva Observación
            </button>
        </div>
    </div>

    {{-- Notificación de éxito --}}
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

    {{-- Tabla de observaciones --}}
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Comentario</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($observaciones as $i => $obs)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $i + 1 }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $obs->usuario?->nombre ?? 'Sin asignar' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600 truncate max-w-xs">{{ $obs->comentario }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $obs->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3 text-center flex justify-center gap-3">
                                <button wire:click="edit({{ $obs->id }})" title="Editar observación"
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
                                                    wire:click="delete({{ $obs->id }})"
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
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                No hay observaciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    <div class="mt-4">
        {{ $observaciones->links() }}
    </div>

    {{-- Modal de formulario --}}
    @if ($modalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50" role="dialog"
            aria-modal="true">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $observacion_id ? 'Editar Observación' : 'Nueva Observación' }}
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    {{-- Usuario --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Usuario</label>
                        <select wire:model="usuario_id"
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 placeholder-gray-500
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="">-- Seleccione --</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}">{{ $usuario->nombre }}</option>
                            @endforeach
                        </select>
                        @error('usuario_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Comentario --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Comentario</label>
                        <textarea wire:model="comentario" rows="4"
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 placeholder-gray-500
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="Escribe la observación..."></textarea>
                        @error('comentario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Botones --}}
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" wire:click="$set('modalOpen', false)"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-indigo-700 shadow">
                            {{ $observacion_id ? 'Actualizar' : 'Guardar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
