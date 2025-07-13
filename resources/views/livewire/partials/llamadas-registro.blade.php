<div x-data="{ openLlamadas: false }">
    <!-- Botón que abre modal y carga llamadas -->
    <button 
    @click="
        openLlamadas = true;
        $wire.cargarLlamadas()" class="btn"
    >
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-green-600">
    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
    </svg>
    </button>

    <!-- Modal -->
    <div x-show="openLlamadas" x-cloak x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div
            @click.outside="openLlamadas = false; detenerAudios()"
            class="bg-white w-full max-w-8xl rounded-lg shadow-lg p-6 rounded max-h-[90vh]"
        >      
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Historial de llamadas</h2>
                <button
                    @click="openLlamadas = false; detenerAudios()"
                    class="text-gray-600 hover:text-red-600 text-xl font-bold"
                >&times;</button>
            </div>
            <div class="flex justify-between items-center mb-3">
                <button type="button" wire:click="agregarFilaLlamada"
                    class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                    + Agregar llamada
                </button>
            </div>
            <div class="overflow-y-auto max-h-[70vh]">
                @foreach ($llamadas as $index => $llamada)
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-4 items-start mb-4 border rounded-lg p-4 bg-gray-50">

                        <!-- Fecha -->
                        <div class="md:col-span-1">
                            <label class="block mb-1 text-xs font-medium text-gray-700">Fecha de Contacto</label>
                            <input type="datetime-local"
                                wire:model.live="llamadas.{{ $index }}.fecha_contacto"
                                class="w-full rounded border border-gray-300 p-2 text-sm"
                                disabled>
                            @error("llamadas.$index.fecha_contacto")
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror     
                        </div>

                        <!-- Fase -->
                        <div class="md:col-span-1">
                            <label class="block mb-1 text-xs font-medium text-gray-700">Fase</label>
                            <input type="text" wire:model.live="llamadas.{{ $index }}.fase"
                                class="w-full rounded border border-gray-300 p-2 text-sm"
                                disabled>
                            @error("llamadas.$index.fase")
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror     
                        </div>

                        <!-- Estado -->
                        <div class="md:col-span-1">
                            <label class="block mb-1 text-xs font-medium text-gray-700">Estado</label>

                            @if($llamada['readonly'] ?? false)
                                <input type="text"
                                    class="w-full rounded border border-gray-300 p-2 text-sm bg-gray-100"
                                    value="{{ $llamada['estado'] ?? '' }}"
                                    readonly>
                            @else
                                <select wire:model.live="llamadas.{{ $index }}.estado"
                                    class="w-full rounded border border-gray-300 p-2 text-sm">
                                    <option value="">SELECCIONAR</option>
                                    <option value="LLAMADA EFECTIVA">LLAMADA EFECTIVA</option>
                                    <option value="LLAMADA POR WHATSAPP">LLAMADA POR WHATSAPP</option>
                                    <option value="APAGADO">APAGADO</option>
                                    <option value="NO CONTESTO">NO CONTESTO</option>
                                    <option value="CORTO LA LLAMADA">CORTO LA LLAMADA</option>
                                    <option value="NO EXISTE NUMERO">NO EXISTE NUMERO</option>
                                    <option value="NUMERO EQUIVOCADO">NUMERO EQUIVOCADO</option>
                                </select>
                            @endif

                            @error("llamadas.$index.estado")
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror     
                        </div>
                        
                        <div class="md:col-span-2">
                        @if (!empty($llamadas[$index]['audio_url']) && (!isset($llamadas[$index]['readonly']) || $llamadas[$index]['readonly']))
        
                            <audio controls class="w-full px-4 py-1">
                                <source src="{{ $llamada['audio_url'] }}" type="audio/mpeg">
                                Tu navegador no soporta audio.
                            </audio>
                        @elseif(isset($llamadas[$index]['audio']))
                            <p class="text-sm text-green-700 mt-2">Has seleccionado: <strong>{{ $llamadas[$index]['audio']->getClientOriginalName() }}</strong></p>
                        @elseif ($llamada['readonly'] ?? false)
                            <p class="py-2">No se ha subido ningún audio para esta llamada.</p>
                        @else
                            <div class="flex items-center justify-center w-full">
                                <label for="audio-input-{{ $index }}"
                                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100
                                        dark:hover:bg-gray-800 dark:bg-gray-700 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        
                                    <div class="flex flex-col items-center justify-center pt-4 pb-4">
                                        <svg class="w-8 h-8 mb-3 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5
                                                    5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4
                                                    4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-1 text-xs text-gray-500 dark:text-gray-400">
                                            <span class="font-semibold">Click para subir</span> o arrastra un archivo
                                        </p>
                                        <p class="text-[10px] text-gray-400 dark:text-gray-300">Solo MP3 (máx. 5MB)</p>
                                    </div>
                        
                                    <input id="audio-input-{{ $index }}" type="file"
                                        wire:model.live="llamadas.{{ $index }}.audio"
                                        class="hidden"
                                        accept="audio/*">
                                </label>
                                 @error("llamadas.$index.fase")
                                    <span class="text-red-600 text-xs">{{ $message }}</span>
                                @enderror  
                            </div>
                        @endif
                        </div>




                        <!-- Observaciones -->
                        <div class="md:col-span-1">
                            <label class="block mb-1 text-xs font-medium text-gray-700">Observaciones</label>
                            <textarea wire:model.live="llamadas.{{ $index }}.observaciones"
                                rows="2"
                                class="w-full rounded border border-gray-300 p-2 text-sm resize-none"
                                @if($llamada['readonly'] ?? false) disabled @endif></textarea>
                        </div>

                        <!-- Botones -->
                        @if (!($llamada['readonly'] ?? false))
                            <div class="md:col-span-6 text-end mt-2">
                                <button type="button" wire:click="guardarFilaLlamada({{ $index }})"
                                    class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Guardar</button>
                                <button type="button"
                                    onclick="detenerAudios(); @this.quitarFilaLlamada({{ $index }})"
                                    class="bg-red-600 text-white px-3 py-1 rounded text-sm ml-2">Eliminar</button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <script>
        function detenerAudios() {
            document.querySelectorAll('audio').forEach(audio => {
                audio.pause();
                audio.currentTime = 0;
            });
        }

        function eliminarConAudio(index) {
            detenerAudios();
            Livewire.dispatch('quitarFilaLlamada', index);
        }
    </script>

</div>