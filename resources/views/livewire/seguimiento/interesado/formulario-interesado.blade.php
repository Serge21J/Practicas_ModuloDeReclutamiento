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
                    <a class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Seguimiento</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <a href="{{ route('seguimiento.institucion.interesados', ['institucion' => $institucion]) }}"
                        class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">Interesados</a>
                </div>
            </li>
        </ol>
    </nav>

    <div x-data="{ modalInteresado: false, showNotification: false, timeout: null }"
        x-on:interesado-changed.window="modalInteresado = false; showNotification = true; clearTimeout(timeout); timeout = setTimeout(() => showNotification = false, 3000)">

        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            INTERESADOS
        </h1>


        <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4">

            <a href="{{ route('seguimiento.institucion.dataliberada', $institucion) }}"
                class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded hover:bg-yellow-700 text-center">
                Ver Data Liberada
            </a>

            @can('liberar_data_manual')
                <button wire:click="liberarDataManual"
                    class="inline-flex items-center px-4 py-2 bg-violet-600 text-white text-sm font-medium rounded hover:bg-violet-700 text-center">
                    Libera Data Manual
                </button>
            @endcan



            <!-- Botón para abrir el modal -->
            {{-- <div class="mb-4 sm:mb-0">
                <button @click="$wire.call('abrirModalInteresado').then(() => modalInteresado = true)"
                    class="text-white text-xs md:text-md bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center sm:w-auto flex items-center justify-center space-x-2"
                    type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>Agregar Interesado</span>
                </button>
            </div> --}}

            <!-- Contenedor del buscador y filtros -->
            <div class="bg-white p-6 rounded-xl shadow-md my-6 border border-gray w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-4">
                    

                    <!-- Buscar -->
                    <div class="md:col-span-2">
                        <label for="simple-search" class="block text-sm font-semibold text-gray-700 mb-1">Buscar</label>
                        <input type="text" id="simple-search" wire:model.live="search"
                            placeholder="Buscar interesado..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
                    </div>

                    <!-- Filtro por Programa -->
                    <div class="md:col-span-2">
                        <label for="programa" class="block text-sm font-semibold text-gray-700 mb-1">Programa</label>
                        <select id="filtro_programa" wire:model.live="filtro_programa"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Todos</option>
                            @foreach ($programas as $programa)
                                <option value="{{ $programa->id }}">{{ $programa->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Mención -->
                    <div class="md:col-span-2">
                        <label for="mencion" class="block text-sm font-semibold text-gray-700 mb-1">Mención</label>
                        <select id="mencion" wire:model.live="filtro_mencion"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Todas</option>
                            @foreach ($menciones_filtro as $mencion)
                                <option value="{{ $mencion->id }}">{{ $mencion->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Periodo -->
                    <div class="md:col-span-2">
                        <label for="periodo" class="block text-sm font-semibold text-gray-700 mb-1">Periodo</label>
                        <select id="periodo" wire:model.live="filtro_periodo"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Todos</option>
                            @foreach ($periodos as $periodo)
                                <option value="{{ $periodo->id }}">{{ $periodo->periodo }}</option>
                            @endforeach
                        </select>
                    </div>

                    @can('filtrar_asesores')
                        <!-- Asesor -->
                        <div class="md:col-span-2">
                            <label for="asesor" class="block text-sm font-medium text-gray-700 mb-1">Asesor</label>
                            <select id="asesor" wire:model.live="filtro_asesor"
                                class="text-sm w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <option value="">Todos</option>
                                @foreach ($asesores as $asesor)
                                    <option value="{{ $asesor->id }}">{{ $asesor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endcan

                    <!-- 📆 Rango de fechas -->
                    <div class="md:col-span-2" wire:ignore>
                        <label for="rango_fecha" class="block text-sm font-medium text-gray-700 mb-1">Rango de
                            fechas</label>
                        <input type="text" id="rango_fecha" placeholder="Ingrese intervalo"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div class="col-span-2">
                        <label for="filtro_leyenda"
                            class="block text-sm font-medium text-gray-700 mb-1">Leyenda</label>
                        <select wire:model.live="filtro_leyenda" name="filtro_leyenda" id="filtro_leyenda"
                            class="text-sm w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                            <option value="">Seleccione</option>
                            @foreach ($leyendas_filtro as $leyenda)
                                <option value="{{ $leyenda }}">{{ $leyenda }}</option>
                            @endforeach
                        </select>
                        @error('leyenda_filtro')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Mis registros switch -->
                    <div class="md:col-span-2 flex items-center gap-3 justify-center">
                        <label class="text-sm font-semibold text-gray-700">Mis registros</label>
                        <button type="button" wire:click="$toggle('filtro_mis_registros')"
                            class="relative inline-flex items-center h-6 w-11 rounded-full transition-colors duration-200 ease-in-out
                                {{ $filtro_mis_registros ? 'bg-blue-600' : 'bg-gray-300' }}">
                            <span
                                class="inline-block h-4 w-4 transform rounded-full bg-white shadow
                                    transition-transform duration-200 ease-in-out
                                    {{ $filtro_mis_registros ? 'translate-x-6' : 'translate-x-1' }}">
                            </span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        {{-- <a href="{{ route('seguimiento.institucion.dataliberada', $institucion) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded hover:bg-yellow-700">
                    Ver Data Liberada
        </a> --}}
        <!-- Modal -->
        <div x-show="modalInteresado" x-transition
            class="fixed top-0 left-0 w-full h-full bg-black/80 flex items-center justify-center z-50"
            style="display: none;" @keydown.escape.window="modalInteresado = false">
            <div class="relative p-4 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <!-- Modal content -->
                <div wire:key="interesado-form-{{ $interesadoId }}-{{ $modoEdicion ? 'edit' : 'add' }}"
                    class="relative bg-white rounded-lg shadow-sm">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $modoEdicion ? 'Actualizar interesado' : 'Agregar interesado' }}
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            @click="modalInteresado = false">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="p-4 md:p-6 space-y-4" wire:submit.prevent="guardar" x-data="{ showError: false }">
                        <div class="grid gap-4 mb-4 grid-cols-3">

                            <div class="col-span-1">
                                <label for="apellido_paterno"
                                    class="block mb-2 text-sm font-medium text-gray-900">Apellidos</label>
                                <input wire:model.live="apellidos" type="text" name="apellidos" id="apellidos"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                    placeholder="Ingrese los apellidos">
                                @error('apellidos')
                                    <span class="text-red-600 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="nombres"
                                    class="block mb-2 text-sm font-medium text-gray-900">Nombres</label>
                                <input wire:model.live="nombres" type="text" name="nombres" id="nombres"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                    placeholder="Ingrese los nombres">
                                @error('nombres')
                                    <span class="text-red-600 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="dni" class="block mb-2 text-sm font-medium text-gray-900">DNI</label>
                                <div class="flex space-x-2">
                                    <input wire:model.live="dni" type="text" name="dni" id="dni"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                        placeholder="DNI del alumno.">
                                    <button type="button" wire:click="buscarPorDni"
                                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                                        Buscar
                                    </button>
                                </div>
                                @error('dni')
                                    <span class="text-red-600 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Periodo --}}
                            @if (!$modoEdicion)
                                <div class="col-span-1">
                                    <label for="periodo_id"
                                        class="block mb-2 text-sm font-medium text-gray-900">Periodo</label>
                                    <select wire:model.live="periodo_id" name="periodo_id" id="sede"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" ">
                                        <option value="">Seleccione</option>
                                                  @foreach ($periodos as $periodo)
                                        <option value="{{ $periodo->id }}">{{ $periodo->periodo }}</option>
                            @endforeach
                            </select>
                            @error('periodo_id')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        @endif
                        <!-- Teléfono (columna 2 de 2) -->
                        <div class="col-span-1">
                            <label for="celular" class="block mb-2 text-sm font-medium text-gray-900">Celular</label>
                            <input wire:model.live="celular" type="text" name="celular" id="celular"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                placeholder="Teléfono del alumno.">
                            @error('celular')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="nro_referencia" class="block mb-2 text-sm font-medium text-gray-900">Nro de
                                Referencia</label>
                            <input wire:model.live="nro_referencia" type="text" name="nro_referencia"
                                id="nro_referencia"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                placeholder="Nro de referencia del interesado.">
                            @error('nro_referencia')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="sede" class="block mb-2 text-sm font-medium text-gray-900">Sede</label>
                            <select wire:model.live="sede" name="sede" id="sede"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" ">
                                    <option value="">Seleccione</option>
                                                 @foreach ($sedes as $sede)
                                <option value="{{ $sede }}">{{ $sede }}</option>
                                @endforeach
                            </select>
                            @error('sede')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="fecha" class="block mb-2 text-sm font-medium text-gray-900">Fecha</label>
                            <input wire:model.live="fecha" type="date" name="fecha" id="fecha"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                            @error('fecha')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="programa_id"
                                class="block mb-2 text-sm font-medium text-gray-900">Programa</label>
                            <select wire:model.live="programa_id" name="programa_id" id="sede"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" ">
                                        <option value="">Seleccione</option>
                                         @foreach ($programas as $programa)
                                <option value="{{ $programa->id }}">{{ $programa->nombre }}</option>
                                @endforeach
                            </select>
                            @error('programa_id')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="mencion_id"
                                class="block mb-2 text-sm font-medium text-gray-900">Mención</label>
                            <select wire:model.live="mencion_id" name="mencion_id" id="mencion_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" ">
                                    <option value="">Seleccione</option>
                                      @foreach ($menciones as $mencion)
                                <option value="{{ $mencion->id }}">{{ $mencion->nombre }}</option>
                                @endforeach
                            </select>
                            @error('mencion_id')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-1" x-data="{ leyenda: $wire.entangle('leyenda') }">
                            <label for="leyenda" class="block mb-2 text-sm font-medium text-gray-900">Leyenda</label>
                            <select wire:model.live="leyenda" name="leyenda" id="sede"
                                :class="leyenda === 'PAGÓ' ? 'bg-gray-200 text-gray-500 cursor-not-allowed'"
                                :disabled="leyenda === 'PAGÓ'"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                                <option value="">Seleccione</option>
                                @foreach ($leyendas as $leyenda)
                                    <option value="{{ $leyenda }}">{{ $leyenda }}</option>
                                @endforeach
                            </select>
                            @error('leyenda')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>



                        <!-- Región -->
                        <div class="col-span-1">
                            <label for="region" class="block mb-2 text-sm font-medium text-gray-900">Región</label>
                            <select wire:model.live="region" name="region" id="region"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                                <option value="">Seleccione</option>
                                @foreach ($regiones as $dep)
                                    <option value="{{ $dep }}">{{ $dep }}</option>
                                @endforeach
                            </select>
                            @error('region')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Provincia -->
                        <div class="col-span-1">
                            <label for="provincia"
                                class="block mb-2 text-sm font-medium text-gray-900">Provincia</label>
                            <select wire:model.live="provincia" name="provincia" id="provincia"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 disabled:cursor-not-allowed disabled:bg-gray-200">
                                <option value="">Seleccione</option>
                                @foreach ($provincias as $prov)
                                    <option value="{{ $prov }}">{{ $prov }}</option>
                                @endforeach
                            </select>
                            @error('provincia')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-3">
                            <label for="observacion"
                                class="block mb-2 text-sm font-medium text-gray-900">Observaciones
                                al interesado</label>
                            <textarea wire:model.live="observacion" type="text" name="observacion" id="observacion"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                placeholder="Observaciones.">
                                </textarea>
                            @error('observacion')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                </div>

                <!-- Botón -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d=" M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0
                                    110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $modoEdicion ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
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

    @can('generar_reportes_seguimiento')
        <div class="w-full flex justify-end mt-4 gap-4">
            <button wire:click="exportarInteresados"
                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow transition duration-150 ease-in-out">
                <!-- Icono de Excel -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-1" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M448 0H160c-17.7 0-32 14.3-32 32v96H96c-17.7 0-32 14.3-32 32v288c0 17.7 14.3 32 32 32h320c17.7 0 32-14.3 32-32V32c0-17.7-14.3-32-32-32zM192 64h224v64H192V64zm144.6 300.2L304 336l-32 40-32-40-32 28.2L144 272l64-48 32 40 32-40 32 40 64-48-64 140.2z" />
                </svg>
                Excel
            </button>
            <button wire:click="exportarInteresadosPDF"
                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md shadow transition duration-150 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-1" fill="currentColor"
                    viewBox="0 0 384 512">
                    <path
                        d="M181.9 256.2c0-22.1 13.1-42.5 32.4-53.5l21.4 32.2c-6.1 4-10.2 11-10.2 18.8 0 12.4 10.1 22.5 22.5 22.5h11.1c8.3 0 15 6.7 15 15v13.8c0 8.3-6.7 15-15 15h-11.1c-30.3 0-55-24.7-55-55zM369.9 97.9L286.1 14.1C277.4 5.4 265.6 0 253.1 0H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V132.9c0-12.5-5.4-24.3-14.1-33zM256 52l76.1 76.1H256V52zM192 384c0 17.7-14.3 32-32 32s-32-14.3-32-32v-64c0-17.7 14.3-32 32-32s32 14.3 32 32v64z" />
                </svg>
                PDF
            </button>
        </div>
    @endcan
    {{-- AQUI SIGUE LA TABLA --}}

    <div>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-2 border border-gray-200">
            <table class="w-full text-xs text-center rtl:text-right text-gray-500">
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
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('programa_id')">
                            PROGRAMA
                            @if ($sortField === 'programa_id')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('mencion_id')">
                            MENCIÓN
                            @if ($sortField === 'mencion_id')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer"
                                wire:click="sortBy('fecha')">
                                FECHA
                                @if ($sortField === 'fecha')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('sede')">
                            SEDE
                            @if ($sortField === 'sede')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('a_venta')">
                            ASESOR
                            @if ($sortField === 'a_venta')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer" wire:click="sortBy('periodo_id')">
                            PERIODO
                            @if ($sortField === 'periodo_id')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer w-48" wire:click="sortBy('leyenda')">
                            LEYENDA
                            @if ($sortField === 'leyenda')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>

                        <th scope="col" class="px-6 py-3">ACCIONES</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($interesados as $interesado)
                        <tr wire:key="interesado-{{ $interesado->id }}"
                            class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $interesado->apellidos }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $interesado->nombres }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->dni }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->celular }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->programa?->nombre }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->mencion?->nombre }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->fecha ? $interesado->fecha->format('d/m/Y') : 'No asignada' }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->sede }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->asesorVenta->name ?? 'No asignado' }}
                            </th>
                            <th class="px-6 py-4 font-normal text-gray-500">
                                {{ $interesado->periodo->periodo }}
                            </th>
                            <th class="px-0 py-4 font-normal text-gray-500">
                                <span
                                    class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">
                                    {{ $interesado->leyenda }}
                                </span>
                            </th>

                            <td class="px-6 py-4">
                                <div class="flex flex-col md:flex-row items-center justify-center gap-3 space-x-4">
                                    @if ($interesado->asesorVenta->id === auth()->id() || auth()->user()->hasRole('admin'))
                                        <!-- Botón Inscribir (solo si leyenda es PAGO) -->
                                        @if ($interesado->leyenda === 'PAGÓ')
                                            <a
                                                href="{{ route('inscrito.registro', ['institucion' => $interesado->programa->institucion->nombre, 'interesado' => $interesado->id]) }}">
                                                <button type="button"
                                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center gap-2 mx-auto">
                                                    Inscribir
                                                    <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 14 10">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M1 5h12m0 0L9 1m4 4L9 9" />
                                                    </svg>
                                                </button>
                                            </a>
                                        @endif
                                        <!-- Botón Livewire: Registro de llamadas -->
                                        <livewire:partials.llamadas-registro :registro-id="$interesado->id"
                                            registro-type="App\Models\Interesado"
                                            wire:key="llamadas-{{ $interesado->id }}" />
                                        {{-- @if ($interesado->leyenda !== 'PAGÓ') --}}

                                        <button
                                            @click="$wire.call('editar', {{ $interesado->id }}).then(() => modalInteresado = true)"
                                            class="text-blue-600 hover:text-blue-700 mx-auto" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                

                                    @endif

                                    @php
                                        $esJefeVenta = auth()->user()->roles->contains(function ($rol) {
                                            return str_starts_with($rol->name, 'jefe_venta_');
                                        });
                                        
                                    @endphp

                                    @if($esJefeVenta)
                                        <button 
                                            wire:click="eliminar({{ $interesado->id }})"
                                            class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition"
                                            onclick="confirm('¿Estás seguro de eliminar este interesado?') || event.stopImmediatePropagation()"
                                        >
                                            Eliminar
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-gray-500">
                                No se encontraron registros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <!-- Paginación -->
            <div class="p-4">
                {{ $interesados->links() }}
            </div>
        </div>
    </div>
</div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#rango_fecha", {
            mode: "range", // Selección de rango
            locale: "es", // Español
            dateFormat: "d/m/Y", // Mostrar en formato español (día/mes/año)
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const fechaInicio = selectedDates[0].toISOString().split('T')[0];
                    const fechaFin = selectedDates[1].toISOString().split('T')[0];

                    // Enviar a Livewire en formato ISO (YYYY-MM-DD)
                    @this.set('fechaInicio', fechaInicio);
                    @this.set('fechaFin', fechaFin);

                    // Mostrar en formato visible dd/mm/yyyy
                    const mostrarInicio = selectedDates[0].toLocaleDateString('es-PE');
                    const mostrarFin = selectedDates[1].toLocaleDateString('es-PE');

                }
            }
        });
    });
</script>
