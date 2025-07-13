<div x-data="{ openModal_{{ $concepto }}: @entangle('openModal') }">
    <div class="border border-gray-300 rounded-xl p-6 bg-white shadow-sm mb-4">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-bold tracking-tight text-gray-900">PROCESO {{ strtoupper($concepto) }}</h3>

            @if ($modo !== 'revision')
            <button @click="openModal_{{ $concepto }} = true; $wire.abrirModalVoucher()" type="button"
                class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition">
                + 
            </button>
            @endif
        </div>

        <div class="overflow-auto">
            <table class="min-w-full text-sm bg-white shadow rounded-lg text-gray-950">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 text-center">
                    <tr>
                        <th class="px-4 py-2 text-center cursor-pointer" wire:click="ordenarPor('medio')">
                            Medio
                            @if ($ordenCampo === 'medio')
                                <span>{{ $ordenDireccion === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th class="px-4 py-2 text-center cursor-pointer" wire:click="ordenarPor('entidad')">
                            Entidad
                            @if ($ordenCampo === 'entidad')
                                <span>{{ $ordenDireccion === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th class="px-4 py-2 text-center cursor-pointer" wire:click="ordenarPor('fecha')">
                            Fecha
                            @if ($ordenCampo === 'fecha')
                                <span>{{ $ordenDireccion === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th class="px-4 py-2 text-center cursor-pointer" wire:click="ordenarPor('monto')">
                            Monto
                            @if ($ordenCampo === 'monto')
                                <span>{{ $ordenDireccion === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th class="px-4 py-2 text-center cursor-pointer" wire:click="ordenarPor('noperacion')">
                            N° Op
                            @if ($ordenCampo === 'noperacion')
                                <span>{{ $ordenDireccion === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th class="px-4 py-2 text-center">Archivo</th>
                        <th class="px-4 py-2 text-center">Observación</th>
                        <th class="px-4 py-2 text-center">Acciones</th>
                    </tr>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $voucher)
                        <tr class="border-t text-center">
                            <td class="px-4 py-2">{{ $voucher->medio }}</td>
                            <td class="px-4 py-2">{{ $voucher->entidad }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($voucher->fecha)->format('d-m-Y') }}</td>
                            <td class="px-4 py-2">S/ {{ number_format($voucher->monto, 2) }}</td>
                            <td class="px-4 py-2">{{ $voucher->noperacion }}</td>
                            <td class="px-4 py-2">
                                @if ($voucher->doc_voucher)
                                    <a href="{{ Storage::url($voucher->doc_voucher) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-8 h-8 text-blue-600 bg-white border border-blue-600 rounded-full hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-2">{{ $voucher->observacion }}</td>
                            <td class="px-4 py-2">
                                @if ($modo !== 'revision')
                                <button wire:click="editar({{ $voucher->id }})" type="button"
                                    class="text-blue-500 text-sm hover:underline">Editar</button>
                                <button wire:click="confirmarEliminar({{ $voucher->id }})" type="button"
                                    class="text-red-500 text-sm hover:underline ml-2">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 py-4">Sin registros</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <!-- Modal -->
    <div x-show="openModal_{{ $concepto }}" x-cloak x-transition
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div @click.outside="openModal_{{ $concepto }} = false"
            class="bg-white w-full max-w-2xl p-8 rounded-xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Formulario de Voucher ({{ strtoupper($concepto) }})</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-950">
                <div>
                    <label class="block mb-1 font-medium text-gray-700">Medio</label>
                    <select wire:model.live="medio"
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">SELECCIONE UN MEDIO</option>
                        <option value="DEPOSITO">DEPOSITO</option>
                        <option value="TRANSFERENCIA">TRANSFERENCIA</option>
                        <option value="VENTANILLA">VENTANILLA</option>
                    </select>
                    @error('medio')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Entidad</label>
                    @php
                        $opciones = [];

                        if ($institucionNombre === 'UPeCen') {
                            $opciones = ['BCP', 'INTERBANK'];
                        } elseif ($institucionNombre === 'UPRIT') {
                            $opciones = ['BBVA CONTINENTAL'];
                        } elseif ($institucionNombre === 'Elias Capellan') {
                            $opciones = ['BANCO DE LA NACION', 'CAJA HUANCAYO', 'CAJA PIURA', 'CAJA CUSCO'];
                        }
                    @endphp
                    <select wire:model.live="entidad"
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">SELECCIONE UNA ENTIDAD</option>
                        @foreach ($opciones as $opcion)
                            <option value="{{ $opcion }}">{{ strtoupper($opcion) }}</option>
                        @endforeach
                    </select>
                    @error('entidad')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Fecha</label>
                    <input wire:model.live="fecha" type="date"
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                    @error('fecha')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">N° Operación</label>
                    <input wire:model.live="noperacion" type="text"
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                    @error('noperacion')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Monto</label>
                    <input wire:model.live="monto" type="number" step="0.01"
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                    @error('monto')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Archivo (opcional)</label>
                    <input wire:model.live="doc_voucher" type="file"
                        class="w-full text-sm border border-gray-300 rounded-lg" accept=".jpg,.jpeg,.png">
                    <p class="text-xs text-gray-500 mt-1">Solo se permiten archivos de imagen en formato JPG, JPEG o
                        PNG. Máx. 5 MB.</p>
                    @error('doc_voucher')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-1 font-medium text-gray-700">Observación</label>
                    <textarea wire:model.live="observacion" rows="3"
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 resize-none"></textarea>
                    @error('observacion')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-2 text-end">
                    <button type="button" wire:click="guardar"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Guardar</button>
                    <button type="button" wire:click="cancelar" @click="openModal_{{ $concepto }} = false"
                        class="ml-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
    @if ($confirmarEliminacion)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-md text-center">
                <h2 class="text-lg font-semibold mb-4 text-gray-800">¿Estás seguro?</h2>
                <p class="text-gray-600 mb-6">Esta acción eliminará permanentemente el voucher. ¿Deseas continuar?</p>
                <div class="flex justify-center gap-4">
                    <button wire:click="eliminarConfirmado" type="button"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                        Sí, eliminar
                    </button>
                    <button wire:click="$set('confirmarEliminacion', false)" type="button"
                        class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div x-data="{ showNotification: false, message: '' }"
        x-on:alerta.window="
        message = $event.detail;
        showNotification = true;
        setTimeout(() => showNotification = false, 4000);
    "
        x-show="showNotification" x-transition
        class="fixed bottom-5 right-5 bg-green-500 text-white px-4 py-3 rounded shadow-lg z-50" x-text="message">
    </div>
</div>
