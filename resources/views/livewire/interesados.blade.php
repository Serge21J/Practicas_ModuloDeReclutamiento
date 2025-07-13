<div>
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="{{ route('interesados') }}"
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
                    <a href="#"
                        class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Interesados</a>
                </div>
            </li>
        </ol>
    </nav>
    <div x-data="{ modalInteresado: false, showNotification: false, timeout: null }"
        x-on:interesado-changed.window="modalInteresado = true; showNotification = true; clearTimeout(timeout); timeout = setTimeout(() => showNotification = false, 3000)">

        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            INTERESADOS</h1>
        <div class="flex flex-col sm:flex-row sm:space-x-4">
            <!-- Botón para abrir el modal -->
            <div>
                <button @click="$wire.call('abrirModalInteresado').then(() => modalInteresado = true)"
                    class="my-5 text-white text-xs md:text-md bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center sm:w-auto flex items-center justify-center space-x-2"
                    type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Agregar Aula
                </button>
            </div>





            <div class="flex items-center sm:w-5/6">
                <label for="simple-search" class="sr-only">Search</label>
                <div class="relative w-full">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M4 4.5A2.5 2.5 0 0 1 6.5 7H20v13H6.5A2.5 2.5 0 0 1 4 17.5v-13z" />
                        </svg>
                    </div>
                    <input type="text" id="simple-search" wire:model.live="search"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 "
                        placeholder="Buscar Interesado" required />
                </div>
            </div>

        </div>
        <!-- Modal -->
        <div x-show="modalInteresado" x-transition
            class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex items-center justify-center z-50"
            style="display: none;" @keydown.escape.window="modalInteresado = false">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div wire:key="interesado-form-{{ $modoEdicion ? 'edit' : 'add' }}"
                    class="relative bg-white rounded-lg shadow-sm">
                    <!-- Modal header -->
                    <div
                        class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $modoEdicion ? 'Actualizar interesado' : 'Agregar interesado' }}
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            @click="modalInteresado = false">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    {{-- <form class="p-4 md:p-5" wire:submit.prevent="guardar" x-data="{ showError: false }">
                        <div class="grid gap-4 mb-4 grid-cols-2">
                            <!-- Nombre (ocupa las 2 columnas) -->
                            <div class="col-span-2">
                                <label for="apellido_paterno" class="block mb-2 text-sm font-medium text-gray-900">Apellido Paterno:</label>
                                <input wire:model.live="apellido_paterno" type="text" name="apellido_paterno" id="apellido_paterno"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                       placeholder="Ingrese el apellido paterno del interesado.">
                                @error('apellido_paterno') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-span-2">
                                <label for="apellido_materno" class="block mb-2 text-sm font-medium text-gray-900">Apellido Materno:</label>
                                <input wire:model.live="apellido_materno" type="text" name="apellido_materno" id="apellido_materno"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                       placeholder="Ingrese el apellido paterno del interesado.">
                                @error('apellido_materno') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-span-2">
                                <label for="nombres" class="block mb-2 text-sm font-medium text-gray-900">Nombres</label>
                                <input wire:model.live="nombre" type="text" name="nombres" id="nombres"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                       placeholder="Ingrese los nombres del interesado.">
                                @error('nombres') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>
                    
                            <!-- DNI (columna 1 de 2) -->
                            <div class="col-span-1">
                                <label for="dni" class="block mb-2 text-sm font-medium text-gray-900">DNI</label>
                                <input wire:model.live="dni" type="text" name="dni" id="dni"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                       placeholder="DNI del alumno.">
                                @error('dni') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>
                    
                            <!-- Teléfono (columna 2 de 2) -->
                            <div class="col-span-1">
                                <label for="celular" class="block mb-2 text-sm font-medium text-gray-900">Celular</label>
                                <input wire:model.live="celular" type="text" name="celular" id="celular"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                       placeholder="Teléfono del alumno.">
                                @error('telefono') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    
                        <!-- Botón -->
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                          d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                          clip-rule="evenodd"></path>
                                </svg>
                                {{ $modoEdicion ? 'Actualizar' : 'Guardar' }}
                            </button>
                        </div>
                    </form> --}}

                </div>
            </div>
        </div>

        <!-- Notificación -->
        @if (session()->has('message'))
            <div x-show="showNotification" x-transition
                class="fixed bottom-5 right-5 bg-green-500 text-white p-4 rounded-lg shadow-lg z-50"
                x-text="'{{ session('message') }}'"></div>
        @endif

        <div>
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-2 border border-gray-200">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 text-center">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('apellidos')">
                                APELLIDOS
                                @if ($sortField === 'apellidos')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('nombres')">
                                NOMBRES
                                @if ($sortField === 'nombres')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('dni')">
                                DNI
                                @if ($sortField === 'dni')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </th>
                            <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('celular')">
                                CELULAR
                                @if ($sortField === 'celular')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            <th scope="col" class="px-6 py-3">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
                <!-- Paginación -->
                <div class="p-4">
                    {{ $interesados->links() }}
                </div>
            </div>
        </div>
    </div>
