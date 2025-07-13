<div>
    <div 
    x-data="{ show: false, mensaje: '', timeout: null }"
    x-on:evento-creado.window="
        mensaje = $event.detail;
        show = true;
        clearTimeout(timeout);
        timeout = setTimeout(() => show = false, 3000);
    "
    x-show="show"
    x-transition
    class="fixed bottom-5 right-5 flex items-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-300 shadow-lg z-50"
    role="alert"
>
    <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M16.707 5.293a1 1 0 0 0-1.414 0L9 11.586 6.707 9.293a1 1 0 1 0-1.414 1.414l3 3a1 1 0 0 0 1.414 0l7-7a1 1 0 0 0 0-1.414Z"/>
    </svg>
    <span class="sr-only">Success</span>
    <div>
        <span class="font-medium">¡Hecho! </span>
        <span x-text="mensaje"></span>
    </div>
</div>



    <form wire:submit.prevent="actualizarFotoPerfil" class="space-y-6">
        <div class="flex flex-col items-center space-y-4">
            @if ($photo)
                {{-- Previsualización de la imagen nueva seleccionada --}}
                <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover">
            @elseif (Auth::user()->profile_photo_path)
                {{-- Imagen guardada en BD --}}
                <img src="{{ Storage::url(Auth::user()->profile_photo_path) }}" class="w-24 h-24 rounded-full object-cover">
            @else
                {{-- Placeholder --}}
                <div class="w-24 h-24 rounded-full bg-gray-300 flex items-center justify-center text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @endif

            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="file_input">Cargar imagen</label>
            <input
                type="file"
                wire:model="photo"
                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
            >
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">SVG, PNG, JPG or GIF (MAX. 800x400px).</p>
            @error('photo')
                <span class="text-red-600 text-xs">{{ $message }}</span>
            @enderror

            <div class="flex space-x-2">
                <button
                    type="button"
                    wire:click="actualizarFotoPerfil"
                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-xs"
                >
                    Subir Foto
                </button>
                @if (Auth::user()->profile_photo_path)
                    <button
                        type="button"
                        wire:click="eliminarFotoPerfil"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-xs"
                    >
                        Eliminar Foto
                    </button>
                @endif

            </div>
        </div>
    </form>
     {{-- Aquí puedes poner el mensaje --}}
           
</div>
