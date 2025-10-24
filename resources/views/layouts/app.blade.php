<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
    @livewireStyles
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

</head>

<body class="text-gray-100 font-poppins">
    <div class="flex h-screen">
        <nav class="fixed top-0 z-50 w-full nav-bg border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
            <div class="px-5 py-5 lg:px-5 lg:pl-3 ">
                <div class="flex items-center justify-between">
                    <div class="flex items-center justify-start rtl:justify-end">
                        <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                            aria-controls="logo-sidebar" type="button"
                            class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                            <span class="sr-only">Open sidebar</span>
                            <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd" fill-rule="evenodd"
                                    d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                                </path>
                            </svg>
                        </button>
                        <a class="flex ms-2 md:me-">
                            <img src="{{ asset('img/logo.png') }}" class="h-8 me-3" alt="Elias Capellan Logo">
                            <span class="self-center text-xl font-semibold whitespace-nowrap text-gray-950">
                                Sistema ERP
                            </span>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <div class="flex items-center ms-3">
                            <p class="text-sm font-bold text-white mx-6" role="none">
                                {{ auth()->user()->name }}
                            </p>
                            <div>
                                <button
                                    type="button"
                                    class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600"
                                    aria-expanded="false"
                                    data-dropdown-toggle="dropdown-user"
                                >
                                    <span class="sr-only">Open user menu</span>

                                    @if (Auth::user()->profile_photo_path)
                                        {{-- Foto de perfil almacenada en storage --}}
                                        <img
                                            class="w-8 h-8 rounded-full object-cover"
                                            src="{{ Storage::url(Auth::user()->profile_photo_path) }}"
                                            alt="Foto de perfil"
                                        >
                                    @else
                                        {{-- Foto por defecto --}}
                                        <img
                                            class="w-8 h-8 rounded-full object-cover"
                                            src="https://flowbite.com/docs/images/people/profile-picture-5.jpg"
                                            alt="Foto por defecto"
                                        >
                                    @endif
                                </button>
                            </div>


                            <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-sm shadow-sm dark:bg-gray-700 dark:divide-gray-600"
                                id="dropdown-user">
                                <div class="px-4 py-3" role="none">
                                    <p class="text-sm text-gray-900 dark:text-white font-bold" role="none">
                                        {{ auth()->user()->name }}
                                    </p>
                                    <p class="text-sm font-medium text-gray-900 truncate dark:text-gray-300"
                                        role="none">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>
                                <ul class="py-1" role="none">
                                    <div class="mt-3 space-y-1 text-sm">
                                        <x-responsive-nav-link :href="route('profile')" wire:navigate>
                                            {{ __('Profile') }}
                                        </x-responsive-nav-link>

                                        <livewire:logout-button />
                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <aside id="logo-sidebar"
            class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700 text-green-500"
            aria-label="Sidebar">
            <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href=" {{ route('dashboard') }}"
                            class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                            <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 22 21">
                                <path
                                    d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                                <path
                                    d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                            </svg>
                            <span class="ms-3">Bienvenida</span>
                        </a>
                    </li>
                    {{-- GESTIÓN DE USUARIOS --}}
                    @role ('admin')
                        <li>
                            <a href="{{ route('users.gestion') }}"
                                class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M13 7a3 3 0 1 0-6 0 3 3 0 0 0 6 0ZM4 14a4 4 0 0 1 8 0v1H4v-1Zm9 1v-1a5.97 5.97 0 0 0-.34-2H16a2 2 0 1 1 0 4h-3v-1Z" />
                                </svg>
                                <span class="ms-3">Gestión de Usuarios</span>
                            </a>
                        </li>
                    @endrole
                    @role ('admin')
                        <li>
                            <a href="{{ route('users.permisos') }}"
                                class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M13 7a3 3 0 1 0-6 0 3 3 0 0 0 6 0ZM4 14a4 4 0 0 1 8 0v1H4v-1Zm9 1v-1a5.97 5.97 0 0 0-.34-2H16a2 2 0 1 1 0 4h-3v-1Z" />
                                </svg>
                                <span class="ms-3">Gestión de Permisos</span>
                            </a>
                        </li>
                    @endrole
                    @role ('admin')
                        <li>
                            <a href="{{ route('users.roles') }}"
                                class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M13 7a3 3 0 1 0-6 0 3 3 0 0 0 6 0ZM4 14a4 4 0 0 1 8 0v1H4v-1Zm9 1v-1a5.97 5.97 0 0 0-.34-2H16a2 2 0 1 1 0 4h-3v-1Z" />
                                </svg>
                                <span class="ms-3">Gestión de Roles</span>
                            </a>
                        </li>
                    @endrole
                    
                    {{-- SEGUIMIENTO --}}
                    <li x-data="{ open: false }">
                        <button @click="open = !open" type="button"
                            class="flex items-center w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="shrink-0 w-5 h-5 text-gray-500 dark:text-gray-400"
                                xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
                                <path
                                    d="M6.143 0H1.857A1.857 1.857 0 0 0 0 1.857v4.286C0 7.169.831 8 1.857 8h4.286A1.857 1.857 0 0 0 8 6.143V1.857A1.857 1.857 0 0 0 6.143 0Zm10 0h-4.286A1.857 1.857 0 0 0 10 1.857v4.286C10 7.169 10.831 8 11.857 8h4.286A1.857 1.857 0 0 0 18 6.143V1.857A1.857 1.857 0 0 0 16.143 0Zm-10 10H1.857A1.857 1.857 0 0 0 0 11.857v4.286C0 17.169.831 18 1.857 18h4.286A1.857 1.857 0 0 0 8 16.143v-4.286A1.857 1.857 0 0 0 6.143 10Zm10 0h-4.286A1.857 1.857 0 0 0 10 11.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 18 16.143v-4.286A1.857 1.857 0 0 0 16.143 10Z" />
                            </svg>
                            <span class="flex-1 ms-3 text-left whitespace-nowrap">Seguimiento</span>
                            <svg :class="{ 'rotate-180': open }"
                                class="w-4 h-4 transition-transform duration-200 ms-auto text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        
                        <ul x-show="open" x-transition class="py-1 space-y-1 pl-6 mt-1">
                            {{-- UPeCen --}}
                            @can('ver_seguimiento_upecen')
                                <li x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full p-2 text-sm text-gray-700 rounded-lg dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        UPeCen
                                        <svg :class="{ 'rotate-180': open }"
                                            class="w-3 h-3 transition-transform duration-200" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <ul x-show="open" x-transition class="pl-4 space-y-1 mt-1">
                                        @can('ver_data_interna_upecen')
                                        <li><a href="{{ route('seguimiento.institucion.data-interna', ['institucion' => 'UPeCen']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Data
                                                Interna</a></li>
                                        @endcan
                                        @can('ver_interesados_upecen')
                                        <li><a href="{{ route('seguimiento.institucion.interesados', ['institucion' => 'UPeCen']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Interesados</a>
                                        </li>
                                        @endcan
                                        @can('ver_inscritos_upecen')
                                        <li><a href="{{ route('seguimiento.institucion.inscritos', ['institucion' => 'UPeCen']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Inscritos</a>
                                        </li>
                                        @endcan
                                        @can('ver_graficos_upecen')
                                        <li><a href="{{ route('seguimiento.institucion.graficos', ['institucion' => 'UPeCen']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Estadísticas</a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan


                            @can('ver_seguimiento_uprit')
                                <li x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full p-2 text-sm text-gray-700 rounded-lg dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        UPRIT
                                        <svg :class="{ 'rotate-180': open }"
                                            class="w-3 h-3 transition-transform duration-200" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <ul x-show="open" x-transition class="pl-4 space-y-1 mt-1">
                                         @can('ver_data_interna_uprit')
                                        <li><a href="{{ route('seguimiento.institucion.data-interna', ['institucion' => 'UPRIT']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Data
                                                Interna</a></li>
                                        @endcan
                                        @can('ver_interesados_uprit')
                                        <li><a href="{{ route('seguimiento.institucion.interesados', ['institucion' => 'UPRIT']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Interesados</a>
                                        </li>
                                        @endcan
                                        @can('ver_inscritos_uprit')
                                        <li><a href="{{ route('seguimiento.institucion.inscritos', ['institucion' => 'UPRIT']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Inscritos</a>
                                        </li>
                                        @endcan
                                        @can('ver_graficos_uprit')
                                        <li><a href="{{ route('seguimiento.institucion.graficos', ['institucion' => 'UPRIT']) }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Estadísticas</a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            
                            @endcan

                            @can('ver_seguimiento_capellan')
                                <li x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full p-2 text-sm text-gray-700 rounded-lg dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        Elías Capellán
                                        <svg :class="{ 'rotate-180': open }"
                                            class="w-3 h-3 transition-transform duration-200" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <ul x-show="open" x-transition class="pl-4 space-y-1 mt-1">
                                        <li><a href="#"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Interesados</a>
                                        </li>
                                        <li><a href="#"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Inscritos</a>
                                        </li>
                                        <li><a href="#"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Estadísticas</a>
                                        </li>
                                    </ul>
                                </li>
                            @endcan

                            @can('ver_otros')
                                <li x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full p-2 text-sm text-gray-700 rounded-lg dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        Otros
                                        <svg :class="{ 'rotate-180': open }"
                                            class="w-3 h-3 transition-transform duration-200" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    
                                    <ul x-show="open" x-transition class="pl-4 space-y-1 mt-1">
                                        @can('ver_periodos')
                                        <li><a href="{{ route('seguimiento.otros.periodos') }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Periodos</a></li>
                                        @endcan
                                        @can('ver_eventos')
                                        <li><a href="{{ route('seguimiento.otros.eventos') }}"
                                                class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Eventos</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                    
                    {{-- =============================================== --}}
                    {{-- 📦 MÓDULO RECLUTAMIENTO (Tailwind / Alpine.js) --}}
                    {{-- =============================================== --}}
                    @can('ver_modulo_reclutamiento')
                    <li x-data="{ open_reclutamiento: false }">
                        {{-- ENLACE PRINCIPAL: RECLUTAMIENTO (Click para Abrir) --}}
                        <button @click="open_reclutamiento = !open_reclutamiento" type="button"
                            class="flex items-center w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                            {{-- Ícono principal: Maletín --}}
                            <svg class="shrink-0 w-5 h-5 text-gray-500 dark:text-gray-400"
                                xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
                                <path
                                    d="M6.143 0H1.857A1.857 1.857 0 0 0 0 1.857v4.286C0 7.169.831 8 1.857 8h4.286A1.857 1.857 0 0 0 8 6.143V1.857A1.857 1.857 0 0 0 6.143 0Zm10 0h-4.286A1.857 1.857 0 0 0 10 1.857v4.286C10 7.169 10.831 8 11.857 8h4.286A1.857 1.857 0 0 0 18 6.143V1.857A1.857 1.857 0 0 0 16.143 0Zm-10 10H1.857A1.857 1.857 0 0 0 0 11.857v4.286C0 17.169.831 18 1.857 18h4.286A1.857 1.857 0 0 0 8 16.143v-4.286A1.857 1.857 0 0 0 6.143 10Zm10 0h-4.286A1.857 1.857 0 0 0 10 11.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 18 16.143v-4.286A1.857 1.857 0 0 0 16.143 10Z" />
                            </svg>

                            <span class="flex-1 ms-3 text-left whitespace-nowrap">Reclutamiento</span>

                            {{-- Flecha Rotatoria --}}
                            <svg :class="{ 'rotate-180': open_reclutamiento }"
                                class="w-4 h-4 transition-transform duration-200 ms-auto text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- CONTENEDOR DE SUBMENÚS DE RECLUTAMIENTO --}}
                        <ul x-show="open_reclutamiento" x-transition class="py-1 space-y-1 pl-4 mt-1">

                            {{-- =================================== --}}
                            {{-- 🔎 SEGUIMIENTO (Primer Sub-Nivel) --}}
                            {{-- =================================== --}}
                            @if(
                                auth()->user()->can('ver_vacantes') ||
                                auth()->user()->can('ver_postulantes') ||
                                auth()->user()->can('ver_postulaciones')
                            )
                            <li x-data="{ open_seguimiento: false }">
                                <button @click="open_seguimiento = !open_seguimiento"
                                    class="flex items-center justify-between w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <span class="flex items-center">
                                        {{-- Ícono representativo para Seguimiento --}}
                                    {{--<svg class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l10.5-11.25L21 13.5M3 13.5l10.5 11.25L21 13.5M12 21.75V1.5" />
                                        </svg>--}}
                                        Seguimiento
                                    </span>
                                    
                                    {{-- Flecha Rotatoria --}}
                                    <svg :class="{ 'rotate-180': open_seguimiento }"
                                        class="w-3 h-3 transition-transform duration-200" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                
                                {{-- ENLACES DENTRO DE SEGUIMIENTO --}}
                                <ul x-show="open_seguimiento" x-transition class="pl-4 space-y-1 mt-1">
                                    
                                    {{-- 📋 VACANTES (Enlace directo) --}}
                                    @can('ver_vacantes')
                                    <li>
                                        <a href="{{ route('reclutamiento.vacantes.index') }}"
                                            class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                            Vacantes
                                        </a>
                                    </li>
                                    @endcan

                                    {{-- 🧾 POSTULANTES (Enlace directo) --}}
                                    @can('ver_postulantes')
                                    <li>
                                        <a href="{{ route('reclutamiento.postulantes.index') }}"
                                            class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                            Postulantes
                                        </a>
                                    </li>
                                    @endcan

                                    {{-- 🗂️ POSTULACIONES (Segundo Sub-Nivel) --}}
                                    @if(
                                        auth()->user()->can('ver_postulaciones') ||
                                        auth()->user()->can('ver_documentos_postulante') ||
                                        auth()->user()->can('ver_entrevistas') ||
                                        auth()->user()->can('ver_evaluaciones') ||
                                        auth()->user()->can('ver_observaciones')
                                    )
                                    <li x-data="{ open_postulaciones: false }">
                                        <button @click="open_postulaciones = !open_postulaciones"
                                            class="flex items-center justify-between w-full p-2 text-xs text-gray-700 rounded-lg dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                            Postulaciones
                                            {{-- Flecha Rotatoria --}}
                                            <svg :class="{ 'rotate-180': open_postulaciones }"
                                                class="w-3 h-3 transition-transform duration-200" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        
                                        {{-- ENLACES DENTRO DE POSTULACIONES --}}
                                        <ul x-show="open_postulaciones" x-transition class="pl-4 space-y-1 mt-1">
                                            @can('ver_postulaciones')
                                            <li>
                                                <a href="{{ route('reclutamiento.postulaciones.index') }}"
                                                    class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                                    Listado
                                                </a>
                                            </li>
                                            @endcan
                                            {{--
                                            @can('ver_documentos_postulante')
                                                @isset($postulacion)
                                                    <li>
                                                        <a href="{{ route('reclutamiento.postulaciones.documentos', ['postulacion' => $postulacion->id]) }}"
                                                            class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                                            Documentos
                                                        </a>
                                                    </li>
                                                @endisset
                                            @endcan
                                            --}}
                                            {{--
                                            @can('ver_entrevistas')
                                            <li>
                                                <a href="{{ route('reclutamiento.postulaciones.entrevistas') }}"
                                                    class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                                    Entrevistas
                                                </a>
                                            </li>
                                            @endcan
                                            --}}
                                            {{--
                                            @can('ver_evaluaciones')
                                            <li>
                                                <a href="{{ route('reclutamiento.postulaciones.evaluaciones') }}"
                                                    class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                                    Evaluaciones
                                                </a>
                                            </li>
                                            @endcan
                                            --}}
                                            {{--
                                            @can('ver_observaciones')
                                            <li>
                                                <a href="{{ route('reclutamiento.postulaciones.observaciones') }}"
                                                    class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                                    Observaciones
                                                </a>
                                            </li>
                                            @endcan
                                            --}}
                                        </ul>
                                    </li>
                                    @endif
                                </ul>
                            </li>
                            @endif

                            {{-- ===================== --}}
                            {{-- 👥 USUARIOS (Enlace directo) --}}
                            {{-- ===================== --}}
                            @can('ver_usuarios_reclutamiento')
                            <li>
                                <a href="{{ route('reclutamiento.usuarios') }}"
                                    class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                                        xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M13 7a3 3 0 1 0-6 0 3 3 0 0 0 6 0ZM4 14a4 4 0 0 1 8 0v1H4v-1Zm9 1v-1a5.97 5.97 0 0 0-.34-2H16a2 2 0 1 1 0 4h-3v-1Z" />
                                    </svg>
                                    <span class="ms-3">Usuarios</span>
                                </a>
                            </li>
                            @endcan

                            {{-- ===================== --}}
                            {{-- 📚 CATÁLOGOS (Primer Sub-Nivel) --}}
                            {{-- ===================== --}}
                            @if(
                                auth()->user()->can('ver_estados_postulacion') ||
                                auth()->user()->can('ver_tipos_documentos') ||
                                auth()->user()->can('ver_fuentes_reclutamiento')
                            )
                            <li x-data="{ open_catalogos: false }">
                                <button @click="open_catalogos = !open_catalogos"
                                    class="flex items-center justify-between w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <span class="flex items-center">
                                        {{-- Ícono representativo para Catálogos --}}
                                        {{--<svg class="w-5 h-5 text-gray-500 dark:text-gray-400 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12a.75.75 0 110-1.5.75.75 0 010 1.5zM12 17.25a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                                        </svg>--}}
                                        Catálogos
                                    </span>
                                    
                                    {{-- Flecha Rotatoria --}}
                                    <svg :class="{ 'rotate-180': open_catalogos }"
                                        class="w-4 h-4 transition-transform duration-200" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                
                                {{-- ENLACES DENTRO DE CATÁLOGOS --}}
                                <ul x-show="open_catalogos" x-transition class="pl-4 space-y-1 mt-1">
                                    @can('ver_estados_postulacion')
                                    <li>
                                        <a href="{{ route('reclutamiento.catalogos.estados') }} " 
                                            class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                            Estados de Postulación
                                        </a>
                                    </li>
                                    @endcan

                                    @can('ver_tipos_documentos')
                                    <li>
                                        <a href="{{ route('reclutamiento.catalogos.tipos-documento') }}"
                                            class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                            Tipos de Documento
                                        </a>
                                    </li>
                                    @endcan

                                    @can('ver_fuentes_reclutamiento')
                                    <li>
                                        <a href="{{ route('reclutamiento.catalogos.fuentes') }}"
                                            class="block p-2 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                                            Fuentes
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endcan
                        {{-- ------------------------------------------------------------------------------------------------------ --}}

                    @can('ver_inventario')
                    <li>
                        <a href="{{ route('inventario.listado') }}"
                            class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                            <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M13 7a3 3 0 1 0-6 0 3 3 0 0 0 6 0ZM4 14a4 4 0 0 1 8 0v1H4v-1Zm9 1v-1a5.97 5.97 0 0 0-.34-2H16a2 2 0 1 1 0 4h-3v-1Z" />
                            </svg>
                            <span class="ms-3">Inventario</span>
                        </a>
                    </li>
                    @endcan

                </ul>
            </div>
        </aside>

        <div class="sm:ml-64 pt-20 w-full">
            <main class="px-6 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js'></script>

    @stack('scripts')  </body>
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> --}}

</html>