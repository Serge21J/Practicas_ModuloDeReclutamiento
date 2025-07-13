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
                    <a
                        class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Inventario</a>
                </div>
            </li>
        </ol>
    </nav>

    <div x-data="{ modalInventario: false, showNotification: false, timeout: null }"
        x-on:data-changed.window="modalInventario = false; showNotification = true; clearTimeout(timeout); timeout = setTimeout(() => showNotification = false, 3000)">

        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            INVENTARIO
        </h1>

        <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 mt-5">
            <!-- Botón para abrir el modal -->
            <div class="py-4">
                <button @click="$wire.call('abrirModalInventario').then(() => modalInventario = true)"
                    class="text-white text-xs md:text-md bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center sm:w-auto flex items-center justify-center space-x-2"
                    type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>Agregar registro</span>
                </button>
            </div>
        </div>

        <div x-data="{ abierto: false }" x-init="$watch('abierto', valor => { if (valor) iniciarEscaner(); else detenerEscaner(); })">
            <!-- Botón -->
            <button @click="abierto = !abierto" class="bg-green-600 text-white text-xs md:text-md hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg px-5 py-2.5 flex items-center justify-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4v16M5 4v16M9 4v16M11 4v16M15 4v16M17 4v16M21 4v16" />
                </svg>
                <span>Escanear barras</span>
            </button>

            <!-- Sección desplegable -->
            <section x-show="abierto" x-transition class="mt-4 p-4 border rounded bg-white shadow-md border">
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Escáner -->
                    <div class="flex-1 min-w-0">
                        <h2 class="text-md font-semibold mb-2 text-gray-800">Escáner</h2>
                        <div id="reader" class="w-full aspect-video border border-gray-300 rounded" wire:ignore></div>
                        <div id="info-qr" class="mt-2 text-sm text-gray-600 truncate">Esperando escaneo...</div>
                    </div>

                    <!-- Resultado escaneado -->
                    <div class="flex-1 min-w-0">
                        <h2 class="text-md font-semibold mb-2 text-gray-800">Información del código</h2>
                        @if ($infoEscaneada)
                            <div class="space-y-2 text-sm text-gray-800">
                                <p><strong>Código:</strong> {{ $infoEscaneada->codigo }}</p>
                                <p><strong>Cantidad:</strong> {{ $infoEscaneada->cantidad }}</p>
                                <p><strong>Clasificación:</strong> {{ $infoEscaneada->clasificacion }}</p>
                                <p><strong>Descripción:</strong> {{ $infoEscaneada->descripcion }}</p>
                                <p><strong>Marca:</strong> {{ $infoEscaneada->marca }}</p>
                                <p><strong>Modelo:</strong> {{ $infoEscaneada->modelo }}</p>
                                <p><strong>Serie:</strong> {{ $infoEscaneada->serie }}</p>
                                <p><strong>Color:</strong> {{ $infoEscaneada->color }}</p>
                                <p><strong>Estado:</strong> {{ $infoEscaneada->estado }}</p>
                                <p><strong>Área:</strong> {{ $infoEscaneada->area }}</p>
                                <p><strong>Piso:</strong> {{ $infoEscaneada->piso }}</p>
                                <p><strong>Vida Útil:</strong> {{ $infoEscaneada->vida_util }}</p>
                                <p>📦 Registro encontrado</p>
                            </div>

                        @else
                            <p class="text-gray-500 text-sm">No se ha encontrado información.</p>
                        @endif
                    </div>
                </div>
            </section>
        </div>

        

        <script src="https://unpkg.com/html5-qrcode"></script>
        <script>
            let scannerQR = null;
            let ultimaLectura = null;
            let tiempoUltimaLectura = 0;
            let lectorIniciado = false;

            function iniciarEscaner() {
                if (lectorIniciado || !window.Html5Qrcode) return;

                @this.resetearInfoEscaneada();

                const qrReader = new Html5Qrcode("reader");
                Html5Qrcode.getCameras().then(cameras => {
                    if (cameras.length > 0) {
                        qrReader.start(
                            cameras[0].id,
                            { fps: 10, qrbox: 250 },
                            (decodedText) => {
                                const ahora = Date.now();
                                if (decodedText === ultimaLectura && ahora - tiempoUltimaLectura < 2000) return;

                                ultimaLectura = decodedText;
                                tiempoUltimaLectura = ahora;

                                document.getElementById('info-qr').innerText = `📦 Código detectado: ${decodedText}`;
                                @this.buscarPorCodigo(decodedText);
                            },
                            (error) => { /* silenciar errores */ }
                        ).then(() => {
                            scannerQR = qrReader;
                            lectorIniciado = true;
                        }).catch(err => {
                            alert("Error al iniciar el escáner: " + err);
                        });
                    } else {
                        alert("No se encontraron cámaras.");
                    }
                });
            }

            function detenerEscaner() {
                if (scannerQR) {
                    scannerQR.stop().then(() => {
                        scannerQR.clear();
                        scannerQR = null;
                        lectorIniciado = false;
                    });
                }
                document.getElementById('info-qr').innerText = "Esperando escaneo...";
                @this.resetearInfoEscaneada();

            }
        </script>

        <!-- Modal -->
        <div x-show="modalInventario" x-transition
            class="fixed top-0 left-0 w-full h-full bg-black/80 flex items-center justify-center z-50"
            style="display: none;" @keydown.escape.window="modalInventario = false">
            <div class="relative p-4 w-full max-w-6xl max-h-[90vh] overflow-y-auto">
                <!-- Modal content -->
                <div wire:key="data-form-{{ $modoEdicion ? 'edit' : 'add' }}"
                    class="relative bg-white rounded-lg shadow-sm">
                    <!-- Modal header -->
                    <div
                        class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $modoEdicion ? 'Actualizar registro en Inventario' : 'Agregar registro en Inventario' }}
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            @click="modalInventario = false">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form wire:submit.prevent="guardar" class="p-4 md:p-6 space-y-4" enctype="multipart/form-data">

                        <div class="grid md:grid-cols-12 gap-4">

                            <div class="md:col-span-4">
                                <label for="codigo" class="block mb-2 text-xs font-medium text-gray-700">Código</label>
                                <input wire:model.live="codigo" type="text" id="codigo" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Ej: INV001" />
                                @error('codigo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="cantidad" class="block mb-2 text-xs font-medium text-gray-700">Cantidad</label>
                                <input wire:model.live="cantidad" type="number" id="cantidad" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('cantidad') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="clasificacion" class="block mb-2 text-xs font-medium text-gray-700">Clasificación</label>
                                <input wire:model.live="clasificacion" type="text" id="clasificacion" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('clasificacion') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="descripcion" class="block mb-2 text-xs font-medium text-gray-700">Descripción</label>
                                <input wire:model.live="descripcion" id="descripcion" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('descripcion') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="marca" class="block mb-2 text-xs font-medium text-gray-700">Marca</label>
                                <input wire:model.live="marca" type="text" id="marca" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('marca') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="modelo" class="block mb-2 text-xs font-medium text-gray-700">Modelo</label>
                                <input wire:model.live="modelo" type="text" id="modelo" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('modelo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="serie" class="block mb-2 text-xs font-medium text-gray-700">Serie</label>
                                <input wire:model.live="serie" type="text" id="serie" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg"/>
                                @error('serie') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="color" class="block mb-2 text-xs font-medium text-gray-700">Color</label>
                                <input wire:model.live="color" type="text" id="color" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg"/>
                                @error('color') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="estado" class="block mb-2 text-xs font-medium text-gray-700">Estado</label>
                                <select wire:model.live="estado" id="estado" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg">
                                    <option value="">Seleccione...</option>
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Usado">Usado</option>
                                    <option value="Dañado">Dañado</option>
                                </select>
                                @error('estado') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="area" class="block mb-2 text-xs font-medium text-gray-700">Área</label>
                                <input wire:model.live="area" type="text" id="area" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('area') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="piso" class="block mb-2 text-xs font-medium text-gray-700">Piso</label>
                                <input wire:model.live="piso" type="text" id="piso" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg"/>
                                @error('piso') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="vida_util" class="block mb-2 text-xs font-medium text-gray-700">Vida útil (años)</label>
                                <input wire:model.live="vida_util" type="number" id="vida_util" class="text-sm w-full px-3 py-2 border border-gray-300 rounded-lg" />
                                @error('vida_util') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            @if($codigo_barras)
                                <div class="md:col-span-12 flex items-center gap-4 mt-2">
                                    <div>
                                        <label class="block mb-2 text-xs font-medium text-gray-700">Código de Barras</label>
                                        <img 
                                            src="{{ asset('storage/' . $codigo_barras) }}" 
                                            alt="Código de barras" 
                                            class="w-[500px] h-auto border"
                                        >
                                    </div>
                                    <div class="mt-6">
                                        <a 
                                            href="{{ asset('storage/' . $codigo_barras) }}" 
                                            download="codigo_barras_{{ $codigo }}.png"
                                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700 transition"
                                        >
                                            Descargar
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endif


                            <!-- Subida de múltiples imágenes -->
                            {{-- IMÁGENES EXISTENTES --}}
                            @if($modoEdicion)
                                <div class="mt-4 md:col-span-12">
                                <h3 class="font-semibold mb-2 text-xs">Imágenes actuales</h3>
                                <div class="flex gap-4 overflow-x-auto pb-2">
                                    @foreach ($imagenesExistentes as $img)
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $img['url'] }}"
                                            class="w-64 h-36 object-cover rounded shadow" />
                                        <button type="button"
                                                wire:click="eliminarImagenExistente({{ $img['id'] }})"
                                                class="absolute top-1 right-1 bg-red-600 text-white rounded-full p-1 text-xs">
                                        ✕
                                        </button>
                                    </div>
                                    @endforeach
                                    {{-- Si no hay, opcional: mensaje --}}
                                    @if(empty($imagenesExistentes))
                                    <p class="text-sm text-gray-500">Sin imágenes guardadas.</p>
                                    @endif
                                </div>
                                </div>
                            @endif
                            <div class="md:col-span-12" x-data="{ imagenAmpliada: null }">
                                <label for="imagenes" class="block mb-2 text-xs font-medium text-gray-700">Imágenes del equipo</label>
                                <input wire:model="imagenes" type="file" id="imagenes" multiple class="text-sm px-3 border border-gray-300 rounded-lg" accept="image/*" />
                                @error('imagenes.*')
                                    <span class="text-red-600 text-sm block mt-1">{{ $message }}</span>
                                @enderror
                                <div class="flex gap-4 mt-4 overflow-x-auto p-2 border">
                                    @foreach ($imagenes as $i => $imagen)
                                        <div class="relative flex-shrink-0">
                                            <img src="{{ $imagen->temporaryUrl() }}"
                                                @click="imagenAmpliada = '{{ $imagen->temporaryUrl() }}'"
                                                class="w-48 h-24 object-cover rounded cursor-pointer ring-2 ring-gray-300" />

                                            <!-- Botón de eliminar -->
                                            <button type="button"
                                                    wire:click="quitarImagen({{ $i }})"
                                                    class="absolute top-0 right-0 bg-red-600 text-white p-1 text-xs hover:bg-red-700">
                                                ✕
                                            </button>
                                        </div>
                                    @endforeach
                                </div>


                                <!-- Modal de imagen ampliada -->
                                <div x-show="imagenAmpliada" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50"
                                    x-cloak @click.away="imagenAmpliada = null">
                                    <img :src="imagenAmpliada" class="max-w-3xl max-h-[90vh] rounded-lg shadow-lg" />
                                    <button type="button" @click="imagenAmpliada = null"
                                            class="absolute top-4 right-4 text-white bg-red-600 rounded-full px-3 py-1 hover:bg-red-700">
                                        Cerrar
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- Botón de guardar -->
                        <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="imagenes"
                            class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                        >
                            <span wire:loading.remove wire:target="imagenes">
                                {{ $modoEdicion ? 'Actualizar' : 'Guardar' }}
                            </span>
                            <span wire:loading wire:target="imagenes">
                                Subiendo imágenes...
                            </span>
                        </button>
                    </form>


                </div>
            </div>
        </div>

        <!-- Notificación -->
        @if (session()->has('message'))
            <div x-show="showNotification" x-transition
                class="fixed bottom-5 right-5 bg-green-500 text-white p-4 rounded-lg shadow-lg z-50"
                x-text="'{{ session('message') }}'"></div>
        @endif


        {{-- Modal para editar --}}

        <div class="w-full flex justify-end mt-4 gap-4">
            <button 
                wire:click="exportarInventario" 
                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow transition duration-150 ease-in-out"
            >
                <!-- Icono de Excel -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-1" viewBox="0 0 512 512" fill="currentColor">
                    <path d="M448 0H160c-17.7 0-32 14.3-32 32v96H96c-17.7 0-32 14.3-32 32v288c0 17.7 14.3 32 32 32h320c17.7 0 32-14.3 32-32V32c0-17.7-14.3-32-32-32zM192 64h224v64H192V64zm144.6 300.2L304 336l-32 40-32-40-32 28.2L144 272l64-48 32 40 32-40 32 40 64-48-64 140.2z"/>
                </svg>
                Excel
            </button>
            <button 
                wire:click="exportarInventarioPDF" 
                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md shadow transition duration-150 ease-in-out"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-1" fill="currentColor" viewBox="0 0 384 512">
                    <path d="M181.9 256.2c0-22.1 13.1-42.5 32.4-53.5l21.4 32.2c-6.1 4-10.2 11-10.2 18.8 0 12.4 10.1 22.5 22.5 22.5h11.1c8.3 0 15 6.7 15 15v13.8c0 8.3-6.7 15-15 15h-11.1c-30.3 0-55-24.7-55-55zM369.9 97.9L286.1 14.1C277.4 5.4 265.6 0 253.1 0H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V132.9c0-12.5-5.4-24.3-14.1-33zM256 52l76.1 76.1H256V52zM192 384c0 17.7-14.3 32-32 32s-32-14.3-32-32v-64c0-17.7 14.3-32 32-32s32 14.3 32 32v64z"/>
                </svg>
                PDF
            </button>
        </div>

        <!-- Botón Exportar a PDF -->
        

        {{-- AQUI SIGUE LA TABLA --}}
        <div class="my-4">
            <input
                type="text"
                wire:model.live="search"
                placeholder="Buscar por código, descripción, marca..."
                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>
        <div>
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-2 border border-gray-200">
                <table class="w-full text-xs text-left rtl:text-right text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 text-center">
                        <tr>
                            <th class="px-3 py-2">Código</th>
                            <th class="px-3 py-2">Cantidad</th>
                            <th class="px-3 py-2">Clasificación</th>
                            <th class="px-3 py-2">Descripción</th>
                            <th class="px-3 py-2">Marca</th>
                            <th class="px-3 py-2">Modelo</th>
                            <th class="px-3 py-2">Serie</th>
                            <th class="px-3 py-2">Color</th>
                            <th class="px-3 py-2">Estado</th>
                            <th class="px-3 py-2">Área</th>
                            <th class="px-3 py-2">Piso</th>
                            <th class="px-3 py-2">Vida útil</th>
                            <th class="px-3 py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                         @forelse ($inventarios as $inv)
                            <tr class="border-b hover:bg-gray-50 text-center">
                                <td class="px-3 py-2">{{ $inv->codigo }}</td>
                                <td class="px-3 py-2">{{ $inv->cantidad }}</td>
                                <td class="px-3 py-2">{{ $inv->clasificacion }}</td>
                                <td class="px-3 py-2">{{ $inv->descripcion }}</td>
                                <td class="px-3 py-2">{{ $inv->marca }}</td>
                                <td class="px-3 py-2">{{ $inv->modelo }}</td>
                                <td class="px-3 py-2">{{ $inv->serie }}</td>
                                <td class="px-3 py-2">{{ $inv->color }}</td>
                                <td class="px-3 py-2">{{ $inv->estado }}</td>
                                <td class="px-3 py-2">{{ $inv->area }}</td>
                                <td class="px-3 py-2">{{ $inv->piso }}</td>
                                <td class="px-3 py-2">{{ $inv->vida_util }}</td>
                                <td class="px-3 py-2">
                                    <button
                                        @click="$wire.call('editar', {{ $inv->id }}).then(() => modalInventario = true)"
                                        class="text-blue-600 hover:text-blue-700" title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center text-gray-500 py-4">No hay registros de inventario.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
                <!-- Paginación -->
                <div class="p-4">
                    {{ $inventarios->links() }}
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/html5-qrcode"></script>
</div>

