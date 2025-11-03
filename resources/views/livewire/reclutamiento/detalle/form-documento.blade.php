<div class="text-gray-900">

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
                    <span class="text-sm font-semibold text-blue-800">Documentos de Postulación</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
                DOCUMENTOS DE POSTULACIÓN
            </h1>
        </div>

        <div class="flex gap-3">
            <button wire:click="volver"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
            </button>

            <button wire:click="openModal"
                class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0Z" />
                </svg>
                Nuevo Documento
            </button>
        </div>
    </div>

    {{-- Notificaciones --}}
    @if (session()->has('success'))
        <div
            class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <div>
                <p class="font-semibold">¡Éxito!</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div
            class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18L18 6M6 6l12 12" />
            </svg>
            <div>
                <p class="font-semibold">Error</p>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Tabla de documentos --}}
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Descripción</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Vista previa</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($documentos as $doc)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $doc->tipoDocumento->nombre ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $doc->descripcion ?? '-' }}</td>
                            <td class="px-6 py-3 text-center">
                                @if(Str::endsWith($doc->archivo, '.pdf'))
                                    <a href="{{ Storage::url($doc->archivo) }}" target="_blank"
                                        class="text-blue-600 hover:underline text-sm font-medium">
                                        <button class="p-2 rounded-lg text-blue-700 hover:bg-indigo-700 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </button>
                                    </a>
                                @elseif(Str::endsWith($doc->archivo, ['.jpg', '.jpeg', '.png']))
                                    <img src="{{ Storage::url($doc->archivo) }}" class="h-12 mx-auto rounded-lg shadow" />
                                @else
                                    <span class="text-gray-400 text-sm italic">Sin vista previa</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-center flex justify-center gap-3">
                                <button wire:click="descargar({{ $doc->id }})"
                                    class="p-2 rounded-lg text-green-600 hover:bg-green-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15m0-3-3-3m0 0-3 3m3-3V15" />
                                    </svg>
                                </button>
                                <button wire:click="editar({{ $doc->id }})"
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
                                                    wire:click="eliminar({{ $doc->id }})"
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
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                No se encontraron documentos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal para crear/editar documento --}}
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
                
                {{-- Título de la Modal --}}
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $editMode ? ' Editar Documento' : ' Nuevo Documento' }}
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    
                    {{-- Tipo de documento --}}
                    <div>
                        <label for="tipo_documento" class="block text-sm font-medium text-gray-700">Tipo de documento</label>
                        <select id="tipo_documento" wire:model="tipo_documento_postulante_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Selecciona --</option>
                            @foreach ($tiposDocumento as $tipo)
                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_documento_postulante_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="archivoUpload" class="block text-sm font-medium text-gray-700 mb-1">Archivo</label>
                        
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                            {{-- El campo de archivo real (OCULTO) --}}
                            <input type="file" id="archivoUpload" wire:model="archivo" class="hidden">
                            <label for="archivoUpload"
                                class="px-4 py-2 cursor-pointer text-white bg-blue-600 hover:bg-blue-700 transition duration-200 text-sm font-medium whitespace-nowrap">
                                <svg class="w-5 h-5 inline mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M12 16.5l-4.5-4.5m0 0l4.5-4.5m0 4.5h9"/>
                                </svg>
                                Seleccionar
                            </label>
                            <span class="text-gray-500 ml-3 text-sm truncate">
                                @if ($archivo)
                                    {{ $archivo->getClientOriginalName() }}
                                @else
                                    Sin archivos seleccionados
                                @endif
                            </span>
                        </div>
                        
                        @error('archivo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                        {{-- Vista previa instantánea --}}
                        @if ($archivo)
                            <div class="mt-3 border rounded-lg p-2 bg-gray-50 text-center">
                                @if (in_array($archivo->getClientOriginalExtension(), ['jpg','jpeg','png']))
                                    <img src="{{ $archivo->temporaryUrl() }}" class="w-full max-h-64 object-contain rounded-lg shadow" />
                                @elseif ($archivo->getClientOriginalExtension() === 'pdf')
                                    <p class="text-sm text-gray-600 font-semibold flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-1 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm10 0H6v12h8V4z" clip-rule="evenodd" />
                                            <path d="M10 9a1 1 0 00-1 1v3a1 1 0 102 0v-3a1 1 0 00-1-1zM9 5h2v2H9V5z" />
                                        </svg>
                                        Archivo PDF listo para subir.
                                    </p>
                                @else
                                    <p class="text-sm text-gray-500 italic">Tipo de archivo no soportado para vista previa.</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Descripción</label>
                        <input type="text" wire:model="descripcion"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-indigo-700 shadow">
                            {{ $editMode ? 'Actualizar' : 'Guardar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
