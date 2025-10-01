<div class="p-6">
    {{-- Título y Mensajes de Sesión --}}
    <h1 class="text-2xl font-semibold mb-4">Gestión de Vacantes</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- ----------------------------------------------------- --}}
    {{-- A. Formulario de Creación/Edición (RF01) --}}
    {{-- ----------------------------------------------------- --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">{{ $isEditing ? 'Editar Vacante' : 'Crear Nueva Vacante' }}</h2>

        {{-- Usamos wire:submit para manejar el envío con Livewire --}}
        <form wire:submit.prevent="save">
            
            {{-- Fila 1: Cargo --}}
            <div class="mb-4">
                <label for="cargo" class="block text-gray-700 font-bold mb-2">Cargo</label>
                {{-- wire:model.live para vincular al componente Livewire --}}
                <input wire:model.live="cargo" type="text" id="cargo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @error('cargo') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>
            
            {{-- Fila 2: Fechas (RF02) --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="fecha_publicacion" class="block text-gray-700 font-bold mb-2">Fecha de Publicación</label>
                    <input wire:model.live="fecha_publicacion" type="date" id="fecha_publicacion" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('fecha_publicacion') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="fecha_cierre" class="block text-gray-700 font-bold mb-2">Fecha de Cierre (RF02)</label>
                    <input wire:model.live="fecha_cierre" type="date" id="fecha_cierre" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('fecha_cierre') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Fila 3: Descripción --}}
            <div class="mb-4">
                <label for="descripcion" class="block text-gray-700 font-bold mb-2">Descripción</label>
                <textarea wire:model.live="descripcion" id="descripcion" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                @error('descripcion') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Fila 4: Requisitos --}}
            <div class="mb-6">
                <label for="requisitos" class="block text-gray-700 font-bold mb-2">Requisitos</label>
                <textarea wire:model.live="requisitos" id="requisitos" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                @error('requisitos') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    {{ $isEditing ? 'Guardar Cambios' : 'Registrar Vacante' }}
                </button>
                @if ($isEditing)
                    <button wire:click="resetForm" type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                @endif
            </div>
        </form>
    </div>

    {{-- ----------------------------------------------------- --}}
    {{-- B. Tabla de Vacantes (Listado y Cambio de Estado) --}}
    {{-- ----------------------------------------------------- --}}
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Vacantes Publicadas</h2>
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cargo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Publicación / Cierre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado (RF03)</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($vacantes as $vacante)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $vacante->cargo }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($vacante->fecha_publicacion)->format('d/M/Y') }} / 
                            {{ \Carbon\Carbon::parse($vacante->fecha_cierre)->format('d/M/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{-- Lógica simple de estado (puedes mejorarla con el catálogo de estados) --}}
                            @if ($vacante->estado == 1)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activa</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cerrada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <button wire:click="edit({{ $vacante->id }})" class="text-indigo-600 hover:text-indigo-900 mr-2">Editar</button>
                            {{-- Botón para cerrar la vacante (RF03) --}}
                            <button wire:click="updateEstado({{ $vacante->id }}, 0)" class="text-red-600 hover:text-red-900">Cerrar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No hay vacantes registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>