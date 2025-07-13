<div class="overflow-y-auto text-gray-900">
    <!-- Breadcrumb -->
    <nav class="flex" aria-label="Breadcrumb">
        <!-- ... tu breadcrumb igual ... -->
    </nav>

    <div class="my-2 overflow-y-hidden">
        <h1 class="my-4 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            PERIODOS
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

        <!-- Formulario y tabla lado a lado -->
        <div class="flex flex-col lg:flex-row gap-4">
            <!-- Formulario -->
            <div class="flex justify-center items-center min-h-[300px] bg-gray-50 p-6 rounded shadow-md">
                <div class="w-full max-w-md border border-gray-200 rounded p-6 bg-white shadow-sm">
                    <form wire:submit.prevent="{{ $modoEdicion ? 'actualizar' : 'guardar' }}" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Periodo</label>
                            <input type="text" wire:model.defer="periodo" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('periodo') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                        <div>
                            <label class="inline-flex items-center space-x-2">
                                <input type="checkbox" wire:model.live="estado" class="form-checkbox h-5 w-5 text-blue-600">
                                <span class="text-sm">Activo</span>
                            </label>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit"
                                class="flex-grow px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
                                {{ $modoEdicion ? 'Actualizar' : 'Guardar' }}
                            </button>
                            @if($modoEdicion)
                                <button type="button" wire:click="resetearCampos"
                                    class="px-4 py-2 rounded bg-gray-500 text-white hover:bg-gray-600 transition">
                                    Cancelar
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>


            <!-- Tabla -->
            <div class="w-full overflow-x-auto border border-gray-200 rounded bg-white shadow-sm">
                <table class="min-w-full text-gray-900 text-center">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border-b border-gray-300 px-4 py-2 text-sm font-semibold">Periodo</th>
                            <th class="border-b border-gray-300 px-4 py-2 text-sm font-semibold">Estado</th>
                            <th class="border-b border-gray-300 px-4 py-2 text-sm font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periodos as $p)
                        <tr 
                            wire:click="seleccionarPeriodo({{ $p->id }})"
                            class="hover:bg-gray-50 transition-colors duration-200 cursor-pointer {{ $periodoSeleccionado == $p->id ? 'bg-blue-100' : '' }}"
                        >
                            <td class="border-b border-gray-200 px-4 py-2 text-sm">{{ $p->periodo }}</td>
                            <td class="border-b border-gray-200 px-4 py-2 text-sm">
                                @if($p->estado)
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Activo</span>
                                @else
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Inactivo</span>
                                @endif
                            </td>
                            <td class="border-b border-gray-200 px-4 py-2 text-sm space-x-2">
                                <button wire:click.stop="editar({{ $p->id }})"
                                    class="text-blue-600 hover:text-blue-800 font-medium transition">
                                    Editar
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-2">
                    {{ $periodos->links() }}
                </div>
            </div>
        </div>

        <!-- Calendario abajo a ancho completo -->
        <div class="mt-6 w-full">
            <livewire:partials.calendario-eventos :periodoId="$periodoSeleccionado" />
        </div>
    </div>
</div>
