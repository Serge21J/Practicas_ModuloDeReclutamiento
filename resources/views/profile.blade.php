<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-semibold text-center text-gray-800 mb-8" style="font-family: 'Poppins', sans-serif;">
                {{ __('EDITAR PERFIL') }}
            </h2>
            

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Columna izquierda: Foto + Información --}}
                <div class="bg-white shadow rounded-lg p-6 space-y-8">
                    <livewire:profile.update-profile-photo-form />
                    <livewire:profile.update-profile-information-form />
                </div>

                {{-- Columna derecha: Cambiar Contraseña --}}
                <div class="bg-white shadow rounded-lg p-6">
                    <livewire:profile.update-password-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
