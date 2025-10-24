<div class="text-gray-900">

    {{-- Breadcrumb --}}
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
                    <span class="text-sm font-semibold text-blue-800">Postulaciones</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Encabezado principal --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl">
            GESTIÓN DE POSTULACIONES
        </h1>

        <button wire:click="openModal"
            class="flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl shadow hover:bg-indigo-700 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            Nueva Postulación
        </button>
    </div>

    {{-- Barra de búsqueda --}}
    {{-- Filtros de búsqueda avanzados --}}
    <div class="bg-white p-6 mb-6 rounded-xl shadow border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
            
            {{-- Buscar --}}
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Buscar Postulación</label>
                <input type="text" id="search" wire:model.live="search" placeholder="Buscar por postulante o vacante..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm" />
            </div>

            {{-- Postulante --}}
            <div>
                <label for="postulante_id" class="block text-sm font-medium text-gray-700 mb-1">Postulante</label>
                <select id="postulante_id" wire:model="filtro_postulante_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todos</option>
                    @foreach($postulantes as $p)
                        <option value="{{ $p->id }}">{{ $p->nombre }} {{ $p->apellido }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Vacante --}}
            <div>
                <label for="vacante_id" class="block text-sm font-medium text-gray-700 mb-1">Vacante</label>
                <select id="vacante_id" wire:model="filtro_vacante_id""
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todas</option>
                    @foreach($vacantes as $v)
                        <option value="{{ $v->id }}">{{ $v->cargo }}</option>
                    @endforeach
                </select>
            </div>

            {{--  de Postulación --}}
            <div>
                <label for="estado_postulacion_id" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <select id="estado_postulacion_id" wire:model="filtro_estado_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todos</option>
                    @foreach($estados as $e)
                        <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Fuente --}}
            <div>
                <label for="fuente_id" class="block text-sm font-medium text-gray-700 mb-1">Fuente</label>
                <select id="fuente_id" wire:model="filtro_fuente_id""
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todas</option>
                    @foreach($fuentes as $f)
                        <option value="{{ $f->id }}">{{ $f->nombre }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Responsable --}}
            <div>
                <label for="usuario_id" class="block text-sm font-medium text-gray-700 mb-1">Responsable</label>
                <select id="usuario_id" wire:model="filtro_usuario_id""
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <option value="">Todos</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id }}">{{ $u->nombre }} {{ $u->apellido }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Fecha de postulación --}}
            <div>
                <label for="fecha_postulacion" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Postulación</label>
                <input type="date" id="fecha_postulacion" wire:model="filtro_fecha""
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm">
            </div>
        </div>

        {{-- Botones --}}
    <div class="flex justify-end mt-4 space-x-3">
        <button wire:click="buscar"
            class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
            Buscar
        </button>
        <button wire:click="limpiarFiltros"
            class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg hover:bg-gray-200 text-sm font-medium transition">
            Limpiar filtros
        </button>
    </div>


    {{-- Notificación --}}
    @if (session()->has('message'))
        <div
            class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 13l4 4L19 7" />
            </svg>
            <div>
                <p class="font-semibold">¡Éxito!</p>
                <p>{{ session('message') }}</p>
            </div>
        </div>
    @endif

    {{-- Tabla principal --}}
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Postulante</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Vacante</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Responsable</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($postulaciones as $p)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $p->id }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">
                                {{ $p->postulante->nombre ?? '' }} {{ $p->postulante->apellido ?? '' }}
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->vacante->cargo ?? '' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->estadoPostulacion->nombre ?? '' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->usuarioRegistro->nombre ?? '' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $p->fecha_postulacion }}</td>
                            <td class="px-6 py-3 text-center flex justify-center gap-3">
                                <button wire:click="editar({{ $p->id }})"
                                    class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                {{-- Documentos --}}
                                <button wire:click="abrirDocumentos({{ $p->id }})"
                                    class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition"
                                    title="Ver Documentos">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 4.5v15a2.25 2.25 0 002.25 2.25h13.5A2.25 2.25 0 0021 19.5v-9.75M3 4.5L12 3l9 1.5M3 4.5l9 3 9-3M12 7.5v14.25" />
                                    </svg>
                                </button>

                                {{-- Entrevista --}}
                                <a href="{{ route('reclutamiento.postulaciones.entrevistas', $p->id) }}"
                                    class="p-2 rounded-lg text-green-600 hover:bg-green-50 transition"
                                    title="Entrevista">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 11.25c1.242 0 2.25-1.008 2.25-2.25S13.242 6.75 12 6.75 9.75 7.758 9.75 9s1.008 2.25 2.25 2.25zM6 20.25v-.75a6 6 0 0112 0v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </a>
                                
                                {{-- Evaluaciones --}}
                                <a href="{{ route('reclutamiento.postulaciones.evaluaciones', $p->id) }}"
                                    class="p-2 rounded-lg text-purple-600 hover:bg-purple-50 transition"
                                    title="Evaluaciones">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </a>

                                {{-- Observaciones --}}
                                <a href="{{ route('reclutamiento.postulaciones.observaciones', $p->id) }}"
                                    class="p-2 rounded-lg text-amber-600 hover:bg-amber-50 transition"
                                    title="Observaciones">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 20.25c4.556 0 8.25-3.694 8.25-8.25S16.556 3.75 12 3.75 3.75 7.444 3.75 12c0 1.606.462 3.107 1.25 4.392l-.75 3.108 3.108-.75A8.21 8.21 0 0012 20.25z" />
                                    </svg>
                                </a>

                                <button wire:click="eliminar({{ $p->id }})"
                                    class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                No se encontraron postulaciones.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Paginación --}}
            <div class="p-4">
                {{ $postulaciones->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl p-6 relative">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $postulacion_id ? 'Editar Postulación' : 'Nueva Postulación' }}
                </h2>

                <form wire:submit.prevent="guardar" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Postulante</label>
                        <select wire:model="postulante_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($postulantes as $p)
                                <option value="{{ $p->id }}">{{ $p->nombre }} {{ $p->apellido }}</option>
                            @endforeach
                        </select>
                        @error('postulante_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Vacante</label>
                        <select wire:model="vacante_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($vacantes as $v)
                                @php
                                    $disponibles = $v->cantidad_vacantes - $v->vacantes_ocupadas;
                                @endphp
                                <option value="{{ $v->id }}">
                                    {{ $v->cargo }} ({{ $disponibles }} disponibles)
                                </option>
                            @endforeach
                        </select>
                        @error('vacante_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Estado de Postulación</label>
                        <select wire:model="estado_postulacion_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($estados as $e)
                                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                            @endforeach
                        </select>
                        @error('estado_postulacion_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fuente</label>
                        <select wire:model="fuente_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($fuentes as $f)
                                <option value="{{ $f->id }}">{{ $f->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Responsable</label>
                        <select wire:model="usuario_id"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            @foreach($usuarios as $u)
                                <option value="{{ $u->id }}">{{ $u->nombre }} {{ $u->apellido }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fecha de Postulación</label>
                        <input type="date" wire:model="fecha_postulacion"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('fecha_postulacion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Observaciones</label>
                        <textarea wire:model="observaciones"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500"
                            rows="3"></textarea>
                    </div>

                    <div class="flex justify-end md:col-span-2 gap-3 pt-4 border-t mt-2">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
