<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate(
            [
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string',     Password::min(8)->letters()->numbers()->mixedCase()->symbols()->uncompromised(), 'confirmed'],
            ],
            [
                'current_password.required' => 'La contraseña actual es obligatoria.',
                'current_password.current_password' => 'La contraseña actual no es correcta.',
                
                'password.required' => 'La nueva contraseña es obligatoria.',
                'password.string' => 'La contraseña debe ser un texto.',
                'password.min' => 'La contraseña debe tener al menos :min caracteres.',
                'password.letters' => 'La contraseña debe contener al menos una letra.',
                'password.numbers' => 'La contraseña debe contener al menos un número.',
                'password.symbols' => 'La contraseña debe contener al menos un símbolo.',
                'password.mixed' => 'La contraseña debe contener letras mayúsculas y minúsculas.',
                'password.uncompromised' => 'La contraseña ha aparecido en una filtración de datos. Por favor, elige otra diferente.',
                'password.confirmed' => 'La confirmación de la contraseña no coincide.',

            ]
        );
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Actualizar contraseña') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Asegúrate de que tu cuenta esté utilizando una contraseña larga y aleatoria para mantenerla segura.') }}
        </p>
    </header>

    <form wire:submit="updatePassword" class="mt-6 space-y-6">
        {{-- Contraseña actual --}}
        <div>
            <x-input-label for="update_password_current_password" :value="__('Contraseña actual')" />
            <div class="relative">
                <x-text-input
                    wire:model="current_password"
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="mt-1 block w-full pr-10"
                    autocomplete="current-password"
                />
                <button
                    type="button"
                    onclick="togglePassword('update_password_current_password')"
                    class="absolute inset-y-0 right-0 flex items-center px-2"
                >
                    {{-- Ojito negro sólido --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="black" class="size-4">
                        <path d="M8 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
                        <path fill-rule="evenodd" d="M1.38 8.28a.87.87 0 0 1 0-.566 7.003 7.003 0 0 1 13.238.006.87.87 0 0 1 0 .566A7.003 7.003 0 0 1 1.379 8.28ZM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
        </div>

        {{-- Nueva contraseña --}}
        <div>
            <x-input-label for="update_password_password" :value="__('Nueva contraseña')" />
            <div class="relative">
                <x-text-input
                    wire:model="password"
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full pr-10"
                    autocomplete="new-password"
                />
                <button
                    type="button"
                    onclick="togglePassword('update_password_password')"
                    class="absolute inset-y-0 right-0 flex items-center px-2"
                >
                    {{-- Ojito negro sólido --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="black" class="size-4">
                        <path d="M8 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
                        <path fill-rule="evenodd" d="M1.38 8.28a.87.87 0 0 1 0-.566 7.003 7.003 0 0 1 13.238.006.87.87 0 0 1 0 .566A7.003 7.003 0 0 1 1.379 8.28ZM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirmar contraseña --}}
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirmar contraseña')" />
            <div class="relative">
                <x-text-input
                    wire:model="password_confirmation"
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="mt-1 block w-full pr-10"
                    autocomplete="new-password"
                />
                <button
                    type="button"
                    onclick="togglePassword('update_password_password_confirmation')"
                    class="absolute inset-y-0 right-0 flex items-center px-2"
                >
                   {{-- Ojito negro sólido --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="black" class="size-4">
                        <path d="M8 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
                        <path fill-rule="evenodd" d="M1.38 8.28a.87.87 0 0 1 0-.566 7.003 7.003 0 0 1 13.238.006.87.87 0 0 1 0 .566A7.003 7.003 0 0 1 1.379 8.28ZM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Guardar') }}</x-primary-button>

            <x-action-message class="me-3" on="password-updated">
                {{ __('Guardado.') }}
            </x-action-message>
        </div>
    </form>
</section>
<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }
</script>



