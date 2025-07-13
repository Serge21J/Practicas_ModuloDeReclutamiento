<div class="overflow-y-auto">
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
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">
                        {{ $modo === 'edicion' ? 'Editar Inscrito' : ($modo === 'revision' ? 'Revisar Inscrito' : 'Registrar Inscrito') }}
                    </a>

                </div>
            </li>
        </ol>
    </nav>
    <div class="items-center my-8">
        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            {{ $modo === 'edicion' ? 'Editar Inscrito' : ($modo === 'revision' ? 'Revisar Inscrito' : 'Registrar Inscrito') }}
        </h1>

    </div>
    <form class="py-4 space-y-6 text-gray-900" wire:submit.prevent="guardar">
        <!-- Fecha de admisión -->
        <div class="md:col-span-6 lg:col-span-3">
            <label for="fecha" class="block mb-1 text-sm font-medium text-gray-900">Fecha de inscripción</label>
            <input wire:model.live="fecha" type="date" id="fecha" @disabled($modo === 'revision')
                class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
            @error('fecha')
                <span class="text-red-600 text-xs">{{ $message }}</span>
            @enderror
        </div>
        <!-- 🟦 Grupo: Datos personales -->
        <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm ">
            <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">DATOS PERSONALES</h2>

            <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">
                <!-- DNI -->
                <div class="md:col-span-6 lg:col-span-2">
                    <label for="dni" class="block mb-1 text-sm font-medium text-gray-900">DNI</label>
                    <input wire:model.live="dni" type="text" id="dni" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                    {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('dni')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Nombre -->
                <div class="md:col-span-6 lg:col-span-5">
                    <label for="name" class="block mb-1 text-sm font-medium text-gray-900">Nombres</label>
                    <input wire:model.live="nombres" type="text" id="nombres" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('nombres')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Apellido -->
                <div class="md:col-span-6 lg:col-span-5">
                    <label for="apellidos" class="block mb-1 text-sm font-medium text-gray-900">Apellidos</label>
                    <input wire:model.live="apellidos" type="text" id="apellidos" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('apellidos')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Ubigeo -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="ubigeo" class="block mb-1 text-sm font-medium text-gray-900">Ubigeo</label>
                    <input wire:model.live="ubigeo" type="text" id="ubigeo" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('ubigeo')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Sexo -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="sexo" class="block mb-1 text-sm font-medium text-gray-900">Sexo</label>
                    <select wire:model.live="sexo" id="sexo" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                        <option value="">Seleccione</option>
                        <option value="M">MASCULINO</option>
                        <option value="F">FEMENINO</option>
                    </select>
                    @error('sexo')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Fecha de nacimiento -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="fecha_nac" class="block mb-1 text-sm font-medium text-gray-900">Fecha de
                        Nacimiento</label>
                    <input wire:model.live="fecha_nac" type="date" id="fecha_nac" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('fecha_nac')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Estado civil -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="estado_civil" class="block mb-1 text-sm font-medium text-gray-900">Estado civil</label>
                    <select wire:model.live="estado_civil" id="estado_civil" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                        <option value="">SELECCIONE</option>
                        <option value="SOLTERO">SOLTERO</option>
                        <option value="CASADO">CASADO</option>
                        <option value="VIUDO">VIUDO</option>
                        <option value="DIVORCIADO">DIVORCIADO</option>
                        <option value="CONVIVIENTE">CONVIVIENTE</option>
                    </select>
                    @error('estado_civil')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Celular -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="celular" class="block mb-1 text-sm font-medium text-gray-900">Celular</label>
                    <input wire:model.live="celular" type="text" id="celular" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('celular')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Número de Referencia (opcional) -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="nro_referencia" class="block mb-1 text-sm font-medium text-gray-900">Número de
                        Referencia</label>
                    <input wire:model.live="nro_referencia" type="text" id="nro_referencia"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('nro_referencia')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>


                <!-- Correo -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="correo" class="block mb-1 text-sm font-medium text-gray-900">Correo</label>
                    <input wire:model.live="correo" type="email" id="correo" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('correo')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>



            </div>
        </div>

        <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm mt-6">
            <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">DATOS DE UBICACIÓN</h2>

            <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">

                <!-- Lugar de Nacimiento -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="ln_pais" class="block mb-1 text-sm font-medium text-gray-900">País de
                        nacimiento</label>
                    <input wire:model.live="ln_pais" type="text" id="ln_pais" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('ln_pais')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-6 lg:col-span-3">
                    <label for="ln_departamento" class="block mb-1 text-sm font-medium text-gray-900">Departamento
                        (nacimiento)</label>
                    <input wire:model.live="ln_departamento" type="text" id="ln_departamento"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('ln_departamento')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-6 lg:col-span-3">
                    <label for="ln_provincia" class="block mb-1 text-sm font-medium text-gray-900">Provincia
                        (nacimiento)</label>
                    <input wire:model.live="ln_provincia" type="text" id="ln_provincia"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('ln_provincia')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-6 lg:col-span-3">
                    <label for="ln_distrito" class="block mb-1 text-sm font-medium text-gray-900">Distrito
                        (nacimiento)</label>
                    <input wire:model.live="ln_distrito" type="text" id="ln_distrito"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('ln_distrito')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Lugar de Residencia -->
                <div class="md:col-span-6 lg:col-span-3">
                    <label for="lr_pais" class="block mb-1 text-sm font-medium text-gray-900">País de
                        residencia</label>
                    <input wire:model.live="lr_pais" type="text" id="lr_pais" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('lr_pais')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-6 lg:col-span-3">
                    <label for="lr_departamento" class="block mb-1 text-sm font-medium text-gray-900">Departamento
                        (residencia)</label>
                    <input wire:model.live="lr_departamento" type="text" id="lr_departamento"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('lr_departamento')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-6 lg:col-span-3">
                    <label for="lr_provincia" class="block mb-1 text-sm font-medium text-gray-900">Provincia
                        (residencia)</label>
                    <input wire:model.live="lr_provincia" type="text" id="lr_provincia"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('lr_provincia')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-6 lg:col-span-3">
                    <label for="lr_distrito" class="block mb-1 text-sm font-medium text-gray-900">Distrito
                        (residencia)</label>
                    <input wire:model.live="lr_distrito" type="text" id="lr_distrito"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('lr_distrito')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-12 lg:col-span-12">
                    <label for="lr_direccion" class="block mb-1 text-sm font-medium text-gray-900">Dirección
                        actual</label>
                    <input wire:model.live="lr_direccion" type="text" id="lr_direccion"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                    @error('lr_direccion')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>



        <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
            <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">DATOS DE INTERES</h2>
            <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">

                <!-- Sede -->
                <div class="md:col-span-6 lg:col-span-4">
                    <label for="sede" class="block mb-1 text-sm font-medium text-gray-900">Sede</label>
                    <select wire:model.live="sede" id="sede" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                        <option value="">Seleccione una sede</option>
                        @foreach ($sedes as $sede)
                            <option value="{{ $sede }}">{{ $sede }}</option>
                        @endforeach
                    </select>
                    @error('sede')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Programa -->
                <div class="md:col-span-6 lg:col-span-4">
                    <label for="programas_id" class="block mb-1 text-sm font-medium text-gray-900">Programa</label>
                    <select wire:model.live="programas_id" id="programas_id" @disabled($modo === 'revision')
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 disabled:cursor-not-allowed disabled:bg-gray-200
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                        disabled>
                        <option value="">Seleccione un programa</option>
                        @foreach ($programas as $programa)
                            <option value="{{ $programa->id }}">{{ $programa->nombre }}</option>
                        @endforeach
                    </select>
                    @error('programas_id')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Mención -->
                <div class="md:col-span-6 lg:col-span-4">
                    <label for="menciones_id" class="block mb-1 text-sm font-medium text-gray-900">Mención</label>
                    <select wire:model.live="menciones_id" id="menciones_id" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                        <option value="">Seleccione una mención</option>
                        @foreach ($menciones as $mencion)
                            <option value="{{ $mencion->id }}">{{ $mencion->nombre }}</option>
                        @endforeach
                    </select>
                    @error('menciones_id')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>


                <!-- Modalidad -->
                <div class="md:col-span-6 lg:col-span-4">
                    <label for="modalidad" class="block mb-1 text-sm font-medium text-gray-900">Modalidad</label>
                    <select wire:model.live="modalidad" id="modalidad" @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                        <option value="">SELECCIONE UNA MODALIDAD</option>
                        <option value="PRESENCIAL">PRESENCIAL</option>
                        <option value="A DISTANCIA">A DISTANCIA</option>
                        <option value="SEMIPRESENCIAL">SEMIPRESENCIAL</option>
                    </select>
                    @error('modalidad')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>



                <!-- ¿Habilidades diferentes? -->
                <div class="md:col-span-6 lg:col-span-4">
                    <label for="habilidades_diferentes" class="block mb-1 text-sm font-medium text-gray-900">¿Posee
                        alguna discapacidad?</label>
                    <select wire:model.live="habilidades_diferentes" id="habilidades_diferentes"
                        @disabled($modo === 'revision')
                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                        <option value="">Seleccione</option>
                        <option value="1">SÍ</option>
                        <option value="0">NO</option>
                    </select>
                    @error('habilidades_diferentes')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>


                <!-- Indicar discapacidad solo si selecciona SÍ -->
                @if ($this->habilidades_diferentes == '1')
                    <div class="md:col-span-6 lg:col-span-4">
                        <label for="indiscapacidad" class="block mb-1 text-sm font-medium text-gray-900">
                            Indicar Discapacidad
                        </label>
                        <input wire:model.live="indiscapacidad" type="text" id="indiscapacidad"
                            @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Describa">
                        @error('indiscapacidad')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                <div x-data="{
                    programaSeleccionado: @entangle('programaSeleccionado'),
                    institucionNombre: @entangle('institucionNombre')
                }"
                    :class="(programaSeleccionado === 'CONVALIDACIONES' || programaSeleccionado === 'SEGUNDA ESPECIALIDAD') ?
                    '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <!-- SEGUNDA ESPECIALIDAD -->
                    <template x-if="programaSeleccionado === 'SEGUNDA ESPECIALIDAD'">
                        <div>
                            <label for="documento" class="block mb-1 text-sm font-medium text-gray-900"
                                x-text="institucionNombre === 'UPeCen' ? 'Título' : 'Grado o Título'">
                            </label>
                            <select wire:model.live="documento" id="documento" @disabled($modo === 'revision')
                                class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                                <option value="">SELECCIONE</option>
                                <option value="TÍTULO PEDAGÓGICO">TÍTULO PEDAGÓGICO</option>
                                <option value="TÍTULO UNIVERSITARIO">TÍTULO UNIVERSITARIO</option>
                            </select>
                            @error('documento')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </template>

                    <!-- CONVALIDACIONES -->
                    <template x-if="programaSeleccionado === 'CONVALIDACIONES'">
                        <div>
                            <label for="documento" class="block mb-1 text-sm font-medium text-gray-900">
                                Grado o Título
                            </label>
                            <select wire:model.live="documento" id="documento" @disabled($modo === 'revision')
                                class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                                <option value="">SELECCIONE</option>
                                <option value="TÍTULO UNIVERSITARIO">TÍTULO UNIVERSITARIO</option>
                                <option value="TÍTULO PEDAGÓGICO">TÍTULO PEDAGÓGICO</option>
                                <option value="TÍTULO TÉCNICO">TÍTULO TÉCNICO</option>
                                <option value="GRADO BACHILLER">GRADO BACHILLER</option>
                            </select>
                            @error('documento')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </template>
                </div>

                @if ($institucionNombre !== 'UPeCen' || in_array($programaSeleccionado, ['MAESTRÍAS', 'CONVALIDACIONES']))
                    <div class="md:col-span-6 lg:col-span-4">
                        <label for="mencion_docente" class="block mb-1 text-sm font-medium text-gray-900">
                            {{ $institucionNombre === 'UPeCen' && $programaSeleccionado === 'CONVALIDACIONES'
                                ? 'Mención Grado o Título'
                                : 'Mención Grado Docente' }}
                        </label>
                        <input wire:model.live="mencion_bachiller" type="text" id="mencion_bachiller"
                            @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Ciencias Sociales">
                        @error('mencion_bachiller')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                @endif



                <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'CONVALIDACIONES' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="tiempo_estudios" class="block mb-1 text-sm font-medium text-gray-900">
                            Tiempo de estudios
                        </label>
                        <select wire:model.live="tiempo_estudios" id="tiempo_estudios" @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                            <option value="">Seleccione</option>
                            <option value="2 años y medio">2 años y medio</option>
                            <option value="1 año">1 año</option>
                        </select>
                        @error('tiempo_estudios')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div x-data="{
                    programaSeleccionado: @entangle('programaSeleccionado'),
                    institucionNombre: @entangle('institucionNombre')
                }" :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="titulo" class="block mb-1 text-sm font-medium text-gray-900"
                            x-text="institucionNombre === 'UPeCen' ? 'Carrera' : 'Título'">
                        </label>
                        <input wire:model.live="titulo" type="text" id="titulo" @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Ingeniero de Sistemas">
                        @error('titulo')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="nivel" class="block mb-1 text-sm font-medium text-gray-900">
                            Nivel
                        </label>
                        <input wire:model.live="nivel" type="text" id="nivel" @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Profesional">
                        @error('nivel')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="especialidad" class="block mb-1 text-sm font-medium text-gray-900">
                            Especialidad
                        </label>
                        <input wire:model.live="especialidad" type="text" id="especialidad"
                            @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Inteligencia Artificial">
                        @error('especialidad')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="institucion_labora" class="block mb-1 text-sm font-medium text-gray-900">
                            Institución donde labora
                        </label>
                        <input wire:model.live="institucion_labora" type="text" id="institucion_labora"
                            @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Empresa XYZ">
                        @error('institucion_labora')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="condicion" class="block mb-1 text-sm font-medium text-gray-900">
                            Condicion
                        </label>
                        <input wire:model.live="condicion" type="text" id="condicion"
                            @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Nombrado">
                        @error('condicion')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'MAESTRÍAS' ? '' : 'hidden'" --}}
                <div x-data="{
                    programaSeleccionado: @entangle('programaSeleccionado'),
                    institucionNombre: @entangle('institucionNombre')
                }" class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="ano_bachiller" class="block mb-1 text-sm font-medium text-gray-900"
                            x-text="programaSeleccionado === 'CONVALIDACIONES' && institucionNombre === 'UPeCen' 
                    ? 'Año Bachiller o Título' 
                    : 'Año de Bachiller'">
                        </label>
                        <input wire:model.live="ano_bachiller" type="number" id="ano_bachiller" min="1900"
                            max="{{ date('Y') }}" @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: 2015">
                        @error('ano_bachiller')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="universidad" class="block mb-1 text-sm font-medium text-gray-900">
                            Universidad o Instituto
                        </label>
                        <input wire:model.live="universidad" type="text" id="universidad"
                            @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}"
                            placeholder="Ej: Universidad Nacional">
                        @error('universidad')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'CONVALIDACIONES' ? '' : 'hidden'"
                    class="md:col-span-6 lg:col-span-4">
                    <div>
                        <label for="horario" class="block mb-1 text-sm font-medium text-gray-900">
                            Horario
                        </label>
                        <select wire:model.live="horario" id="horario" @disabled($modo === 'revision')
                            class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
                            {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                            <option value="">Seleccione</option>
                            <option value="Lunes a Jueves">Lunes a Jueves</option>
                            <option value="Sábados y Domingos">Sábados y Domingos</option>
                        </select>
                        @error('horario')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


            </div>
        </div>


        {{-- <GRUPO COMPONENTE REUTILIZABLE> --}}

        @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->id)
            <livewire:seguimiento.inscrito.crud-voucher :inscrito-id="$inscrito->id" :interesado-id="$inscrito->interesado_id" :modo="$modo"
                concepto="inscripcion" wire:key="voucher-inscripcion-{{ $inscrito->id }}" />
            <livewire:seguimiento.inscrito.crud-voucher :inscrito-id="$inscrito->id" :interesado-id="$inscrito->interesado_id" :modo="$modo"
                concepto="matricula" wire:key="voucher-matricula-{{ $inscrito->id }}" />
            <livewire:seguimiento.inscrito.crud-voucher :inscrito-id="$inscrito->id" :interesado-id="$inscrito->interesado_id" :modo="$modo"
                concepto="primera_cuota" wire:key="voucher-cuota-{{ $inscrito->id }}" />


            <!-- 🟨 Grupo: Archivos y Enlaces -->
            <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
                <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">PROCESO DE INSCRIPCIÓN :
                    DOCUMENTOS</h2>

                <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">

                    <div class="md:col-span-6 lg:col-span-6">
                        <label for="doc_dni" class="block mb-1 text-sm font-medium text-gray-900">Doc DNI <span
                                class="text-red-600">*</span></label>
                        <div class="flex items-center gap-2">
                            <input wire:model.live="doc_dni" type="file" id="doc_dni"
                                @disabled($modo === 'revision')
                                class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                            @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_dni)
                                <a href="{{ Storage::url($inscrito->doc_dni) }}" target="_blank"
                                    class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                    title="Ver documento">
                                    <!-- Ícono de ojo SVG -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                        @if ($modo === 'edicion' && $inscrito?->doc_dni)
                            <div
                                class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                seleccione
                                el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                            </div>
                        @endif
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).</p>
                        @error('doc_dni')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }"
                        :class="['MAESTRÍAS', 'CONVALIDACIONES'].includes(programaSeleccionado) ?
                            'md:col-span-6 lg:col-span-6' :
                            'hidden'">
                        <div>
                            <label for="doc_foto" class="block mb-1 text-sm font-medium text-gray-900">Doc Foto
                                (opcional)</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_foto" type="file" id="doc_foto"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_foto)
                                    <a href="{{ Storage::url($inscrito->doc_foto) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_foto)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_foto')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="md:col-span-6 lg:col-span-6">
                        <label for="doc_dec_jur" class="block mb-1 text-sm font-medium text-gray-900">Doc Declaración
                            Jurada <span class="text-red-600">*</span></label>
                        <div class="flex items-center gap-2">
                            <input wire:model.live="doc_dec_jur" type="file" id="doc_dec_jur"
                                @disabled($modo === 'revision')
                                class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                            @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_dec_jur)
                                <a href="{{ Storage::url($inscrito->doc_dec_jur) }}" target="_blank"
                                    class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                    title="Ver documento">
                                    <!-- Ícono de ojo SVG -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                        @if ($modo === 'edicion' && $inscrito?->doc_dec_jur)
                            <div
                                class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                seleccione
                                el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                            </div>
                        @endif
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).</p>
                        @error('doc_dec_jur')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-6 lg:col-span-6">
                        <label for="doc_dec_jur_modalidad" class="block mb-1 text-sm font-medium text-gray-900">Doc
                            Declaración Jurada Modalidad <span class="text-red-600">*</span></label>
                        <div class="flex items-center gap-2">
                            <input wire:model.live="doc_dec_jur_modalidad" type="file" id="doc_dec_jur_modalidad"
                                @disabled($modo === 'revision')
                                class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                            @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_dec_jur_modalidad)
                                <a href="{{ Storage::url($inscrito->doc_dec_jur_modalidad) }}" target="_blank"
                                    class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                    title="Ver documento">
                                    <!-- Ícono de ojo SVG -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                        @if ($modo === 'edicion' && $inscrito?->doc_dec_jur_modalidad)
                            <div
                                class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                seleccione
                                el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                            </div>
                        @endif
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).</p>
                        @error('doc_dec_jur_modalidad')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'CONVALIDACIONES' ? '' : 'hidden'"
                        class="md:col-span-6 lg:col-span-6">
                        <div>
                            <label for="doc_dec_jur_compromiso"
                                class="block mb-1 text-sm font-medium text-gray-900">Doc
                                Declaracion Jurada Compromiso </label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_dec_jur_compromiso" type="file"
                                    @disabled($modo === 'revision') id="doc_dec_jur_compromiso"
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_dec_jur_compromiso)
                                    <a href="{{ Storage::url($inscrito->doc_dec_jur_compromiso) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_dec_jur_compromiso)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_dec_jur_compromiso')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }" :class="programaSeleccionado === 'CONVALIDACIONES' ? '' : 'hidden'"
                        class="md:col-span-6 lg:col-span-6">
                        <div>
                            <label for="doc_certificado" class="block mb-1 text-sm font-medium text-gray-900">Doc
                                Certificado (opcional)</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_certificado" type="file" id="doc_certificado"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_certificado)
                                    <a href="{{ Storage::url($inscrito->doc_certificado) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_certificado)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_certificado')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }"
                        :class="['MAESTRÍAS', 'CONVALIDACIONES'].includes(programaSeleccionado) ?
                            'md:col-span-6 lg:col-span-6' :
                            'hidden'">
                        <div>
                            <label for="doc_bachiller" class="block mb-1 text-sm font-medium text-gray-900">Doc
                                Bachiller
                                (opcional)</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_bachiller" type="file" id="doc_bachiller"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_bachiller)
                                    <a href="{{ Storage::url($inscrito->doc_bachiller) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_bachiller)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_bachiller')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }"
                        :class="['MAESTRÍAS', 'CONVALIDACIONES'].includes(programaSeleccionado) ?
                            'md:col-span-6 lg:col-span-6' :
                            'hidden'">
                        <div>
                            <label for="doc_sunedu_bachiller" class="block mb-1 text-sm font-medium text-gray-900">Doc
                                SUNEDU Bachiller (opcional)</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_sunedu_bachiller" type="file"
                                    @disabled($modo === 'revision') id="doc_sunedu_bachiller"
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_sunedu_bachiller)
                                    <a href="{{ Storage::url($inscrito->doc_sunedu_bachiller) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_sunedu_bachiller)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_sunedu_bachiller')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }"
                        :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                        class="md:col-span-6 lg:col-span-6">
                        <div>
                            <label for="doc_titulo" class="block mb-1 text-sm font-medium text-gray-900">Doc Título
                                (opcional)</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_titulo" type="file" id="doc_titulo"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_titulo)
                                    <a href="{{ Storage::url($inscrito->doc_titulo) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_titulo)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_titulo')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div x-data="{ programaSeleccionado: @entangle('programaSeleccionado') }"
                        :class="programaSeleccionado === 'SEGUNDA ESPECIALIDAD' ? '' : 'hidden'"
                        class="md:col-span-6 lg:col-span-6">
                        <div>
                            <label for="doc_sunedu_titulo" class="block mb-1 text-sm font-medium text-gray-900">Doc
                                SUNEDU
                                Título (opcional)</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="doc_sunedu_titulo" type="file" id="doc_sunedu_titulo"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->doc_sunedu_titulo)
                                    <a href="{{ Storage::url($inscrito->doc_sunedu_titulo) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->doc_sunedu_titulo)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('doc_sunedu_titulo')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>

            </div>

            

            <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
                <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">OBSERVACIÓN VENTA</h2>
                <div class="md:col-span-12 lg:col-span-12">
                    <div>
                        <label for="obs_venta" class="block mb-1 text-sm font-medium text-gray-900">
                            Observación Venta (opcional)
                        </label>
                        <textarea wire:model.live="obs_venta" id="obs_venta" rows="3" @disabled($modo === 'revision')
                            class="w-full mt-1 text-sm text-gray-950 border border-gray-300 rounded-lg
        {{ $modo === 'revision'
            ? 'bg-gray-200 text-gray-500 cursor-not-allowed'
            : 'bg-white text-gray-900 focus:ring-primary-500 focus:border-primary-500' }}"
                            placeholder="Escribe aquí alguna observación sobre la venta..."></textarea>
                        @error('obs_venta')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>


            <!-- 🟨 Estado del Inscrito - Examen -->
            <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
                <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">ESTADO DEL INSCRITO</h2>

                <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">

                    <!-- Rindió Examen -->
                    <div class="md:col-span-5 lg:col-span-5">
                        <label for="rindio_examen" class="block mb-1 text-sm font-medium text-gray-900">Rindió
                            Examen</label>
                        <select wire:model.live="rindio_examen" id="rindio_examen" @disabled($modo === 'revision')
                            class="block w-full py-2 text-md border border-gray-300 rounded-lg
    {{ $modo === 'revision'
        ? 'bg-gray-200 text-gray-500 cursor-not-allowed'
        : 'bg-white text-gray-900 focus:ring-primary-500 focus:border-primary-500' }}">
                            <option value="">Seleccione</option>
                            <option value="1">SI</option>
                            <option value="0">NO</option>
                        </select>
                        @error('rindio_examen')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Fecha de Examen -->
                    <div class="md:col-span-5 lg:col-span-5">
                        <label for="fecha_examen" class="block mb-1 text-sm font-medium text-gray-900">Fecha de
                            Examen</label>
                        <select wire:model.live="fecha_examen" id="fecha_examen" @disabled($modo === 'revision')
                            class="block w-full py-2 text-md border border-gray-300 rounded-lg
    {{ $modo === 'revision'
        ? 'bg-gray-200 text-gray-500 cursor-not-allowed'
        : 'bg-white text-gray-900 focus:ring-primary-500 focus:border-primary-500' }}">
                            <option value="">Seleccione una fecha</option>
                            @foreach ($fechasEventos as $evento)
                                <option value="{{ $evento->id }}">
                                    {{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </select>
                        @error('fecha_examen')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>


                    <!-- Puntaje -->
                    <div class="md:col-span-2 lg:col-span-2">
                        <label for="puntaje" class="block mb-1 text-sm font-medium text-gray-900">Puntaje</label>
                        <input type="number" wire:model.live="puntaje" id="puntaje" min="0"
                            @disabled($modo === 'revision') max="100" placeholder="Ingrese puntaje"
                            class="block w-full py-2 text-md border border-gray-300 rounded-lg
        {{ $modo === 'revision'
            ? 'bg-gray-200 text-gray-500 cursor-not-allowed'
            : 'bg-white text-gray-900 focus:ring-primary-500 focus:border-primary-500' }}">
                        @error('puntaje')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


            </div>

            @php
                $esRevision = auth()->user()->roles()->where('name', 'LIKE', 'revision%')->exists();
            @endphp

            <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
                <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">
                    REVISION DE INSCRITO PARA VENTA</h2>

                <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">
                    <div class="md:col-span-6 lg:col-span-6">
                        <label for="rev_v_observacion" class="block mb-1 text-sm font-medium text-gray-900">Observación
                            (opcional)</label>
                        <textarea wire:model.live="rev_v_observacion" id="rev_v_observacion" rows="3"
                            placeholder="Escribe alguna observación aquí..."
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50"
                            @disabled(!$esRevision)></textarea>
                        @error('rev_v_observacion')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-6 lg:col-span-6">
                        <label for="rev_v_estado" class="block mb-1 text-sm font-medium text-gray-900">Estado
                            Prevalidación</label>
                        <select wire:model.live="rev_v_estado" id="rev_v_estado"
                            class="block w-full py-4 text-md text-gray-900 border border-gray-300 rounded-lg bg-gray-50"
                            @disabled(!$esRevision)>
                            <option value="PENDIENTE">PENDIENTE</option>
                            <option value="APROBADO">APROBADO</option>
                            <option value="OBSERVADO">OBSERVADO</option>
                        </select>
                        @error('rev_v_estado')
                            <span class="text-red-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- 🟨 Revision PV -->
            <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
                <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">DOCUMENTOS DE ADMISION
                </h2>

                <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">
                    {{-- Cosntancia Ingreso --}}
                    <div class="md:col-span-6 lg:col-span-6">
                        <div>
                            <label for="constancia_ingreso"
                                class="block mb-1 text-sm font-medium text-gray-900">Constancia de Ingreso </label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="constancia_ingreso" type="file" id="constancia_ingreso"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->constancia_ingreso)
                                    <a href="{{ Storage::url($inscrito->constancia_ingreso) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->constancia_ingreso)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('constancia_ingreso')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    {{-- Credenciales --}}
                    <div class="md:col-span-6 lg:col-span-6">
                        <div>
                            <label for="credenciales"
                                class="block mb-1 text-sm font-medium text-gray-900">Credenciales</label>
                            <div class="flex items-center gap-2">
                                <input wire:model.live="credenciales" type="file" id="credenciales"
                                    @disabled($modo === 'revision')
                                    class="flex-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">

                                @if (in_array($modo, ['edicion', 'revision']) && $inscrito?->credenciales)
                                    <a href="{{ Storage::url($inscrito->credenciales) }}" target="_blank"
                                        class="inline-flex items-center justify-center w-10 h-10 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 transition"
                                        title="Ver documento">
                                        <!-- Ícono de ojo SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            @if ($modo === 'edicion' && $inscrito?->credenciales)
                                <div
                                    class="mt-2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 text-sm rounded-md">
                                    <strong>Importante:</strong> Este documento ya fue subido. Si desea actualizarlo,
                                    seleccione
                                    el nuevo archivo. Si no necesita cambiarlo, deje este campo vacío.
                                </div>
                            @endif
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">PDF, PNG, JPG o JPEG (máx. 5MB).
                            </p>
                            @error('credenciales')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    @if ($institucionNombre === 'UPRIT')
                        <!-- Fecha de Examen -->
                        <div class="md:col-span-5 lg:col-span-5">
                            <label for="fecha_inicio" class="block mb-1 text-sm font-medium text-gray-900">Fecha de
                                Inicio de Clases</label>
                            <select wire:model="fecha_inicio" id="fecha_inicio" @disabled($modo === 'revision')
                                class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500 text-sm
        {{ $modo === 'revision' ? 'bg-gray-300 cursor-not-allowed text-gray-500' : '' }}">
                                <option value="">Seleccione una fecha</option>
                                @foreach ($fechasInicioClases as $fechaInicio)
                                    <option value="{{ $fechaInicio->id }}">
                                        {{ mb_strtoupper(\Carbon\Carbon::parse($fechaInicio->fecha)->translatedFormat('F')) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('fecha_inicio')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                </div>
            </div>



            
            @can('ver_revision_postventa')
                <!-- 🟨 Revision PV -->
                <div class="border border-gray-300 rounded-xl p-8 bg-white shadow-sm">
                    <h2 class="my-2 text-xl font-bold leading-none tracking-tight text-gray-900">
                        REVISION DE INSCRITO A POSTVENTA</h2>

                    <div class="grid gap-4 grid-cols-1 md:grid-cols-12 lg:grid-cols-12">
                        <div class="md:col-span-6 lg:col-span-6">
                            <label for="pv_observacion" class="block mb-1 text-sm font-medium text-gray-900">Observación
                                (opcional)</label>
                            <textarea wire:model.live="pv_observacion" id="pv_observacion" rows="3"
                                placeholder="Escribe alguna observación aquí..."
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50"
                                ></textarea>
                            @error('pv_observacion')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="md:col-span-6 lg:col-span-6">
                            <label for="pv_estado" class="block mb-1 text-sm font-medium text-gray-900">Estado
                                Prevalidación</label>
                            <select wire:model.live="pv_estado" id="pv_estado"
                                class="block w-full py-4 text-md text-gray-900 border border-gray-300 rounded-lg bg-gray-50"
                                >
                                <option value="PENDIENTE">PENDIENTE</option>
                                <option value="APROBADO">APROBADO</option>
                                <option value="OBSERVADO">OBSERVADO</option>
                            </select>
                            @error('pv_estado')
                                <span class="text-red-600 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            @endcan
        @endif

        <!-- Botón guardar -->
        <div class="text-right">
            @if (($modo !== 'revision' || $esRevision) && (!$this->isOk))
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ $modo === 'edicion' ? 'Actualizar' : 'Guardar' }}
                </button>
            @endif
        </div>
    </form>



    <div x-data="{ show: false, mensaje: '', timeout: null }"
        x-on:inscrito-changed.window="
                mensaje = $event.detail;
                show = true;
                clearTimeout(timeout);
                timeout = setTimeout(() => show = false, 3000);
                modalData = false;
            "
        x-show="show" x-transition
        class="fixed bottom-5 right-5 bg-green-500 text-white p-4 rounded-lg shadow-lg z-50" x-text="mensaje"></div>
</div>
