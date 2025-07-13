<div class="overflow-y-auto text-gray-900">
    <nav class="flex mb-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 20 20">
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
                    <a class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Eventos</a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="my-2 overflow-y-hidden">
        <h1 class="my-4 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            EVENTOS
        </h1>

        <!-- Alert -->
        <div
            x-data="{ show: false, message: '' }"
            x-show="show"
            x-transition
            x-on:alert.window="
                message = $event.detail.message;
                show = true;
                setTimeout(() => show = false, 3000);
            "
            class="mb-2 p-2 bg-green-100 text-green-700 rounded"
            style="display: none;"
        >
            <span x-text="message"></span>
        </div>


        <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="space-y-2 text-gray-900">
            <div>
                <label class="block text-sm font-medium">Institución</label>
                <select wire:model.defer="institucion_id" class="w-full border rounded px-2 py-1">
                    <option value="">Seleccione...</option>
                    @foreach($instituciones as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nombre }}</option>
                    @endforeach
                </select>
                @error('institucion_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Descripción</label>
                <input type="text" wire:model.defer="descripcion" class="w-full border rounded px-2 py-1">
                @error('descripcion')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" wire:model.live="estado" class="mr-2">
                    Activo
                </label>

            </div>

            



            <div>
                <button type="submit"
                    class="px-4 py-1 rounded bg-blue-600 text-white">
                    {{ $isEditing ? 'Actualizar' : 'Guardar' }}
                </button>
                @if($isEditing)
                    <button type="button" wire:click="resetForm"
                        class="px-4 py-1 rounded bg-gray-500 text-white ml-2">
                        Cancelar
                    </button>
                @endif
            </div>
        </form>

        <hr class="my-4">

        <table class="min-w-full border border-gray-300 text-gray-900 text-center">
            <thead class="bg-gray-100 ">
                <tr>
                    <th class="border-b border-gray-300 px-4 py-2 text-center text-sm font-semibold">Institución</th>
                    <th class="border-b border-gray-300 px-4 py-2 text-center text-sm font-semibold">Descripción</th>
                    <th class="border-b border-gray-300 px-4 py-2 text-center text-sm font-semibold">Estado</th>
                    <th class="border-b border-gray-300 px-4 py-2 text-center text-sm font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eventos as $e)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="border-b border-gray-200 px-4 py-2 text-sm">
                            {{ $e->institucion->nombre ?? 'N/A' }}
                        </td>
                        <td class="border-b border-gray-200 px-4 py-2 text-sm">{{ $e->descripcion }}</td>
                        <td class="border-b border-gray-200 px-4 py-2 text-sm">
                            @if($e->estado)
                                <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Activo</span>
                            @else
                                <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Inactivo</span>
                            @endif
                        </td>
                        <td class="border-b border-gray-200 px-4 py-2 text-sm space-x-2">
                            <button wire:click="edit({{ $e->id }})"
                                class="text-blue-600 hover:text-blue-800 font-medium transition">
                                Editar
                            </button>
                            <button wire:click="delete({{ $e->id }})"
                                class="text-red-600 hover:text-red-800 font-medium transition">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
