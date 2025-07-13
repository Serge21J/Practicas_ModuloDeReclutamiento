<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class UpdateProfilePhotoForm extends Component
{
    use WithFileUploads;

    public $photo;

    public function actualizarFotoPerfil()
    {
        $this->validate(
            [
                'photo' => 'image|max:2048', // Máx 2MB
            ],
            [
                'photo.image' => 'El archivo seleccionado debe ser una imagen.',
                'photo.max' => 'La imagen no puede pesar más de 2 MB.',
            ]
        );

        // Elimina foto anterior si existía
        if (Auth::user()->profile_photo_path) {
            Storage::disk('public')->delete(Auth::user()->profile_photo_path);
        }

        // Guarda nueva foto
        $path = $this->photo->store('profile-photos', 'public');

        // Actualiza usuario
        Auth::user()->update([
            'profile_photo_path' => $path,
        ]);

        $this->dispatch('evento-creado', 'Foto de perfil actualizada correctamente.');
    }

    public function eliminarFotoPerfil()
    {
        $user = Auth::user();

        // Si tiene una foto guardada, eliminarla del storage
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);

            // Limpiar la columna en la base de datos
            $user->update([
                'profile_photo_path' => null,
            ]);
        }

        // Resetear el campo Livewire por si había un upload pendiente
        $this->reset('photo');

        // Mensaje flash
        $this->dispatch('evento-creado', 'Foto de perfil eliminada correctamente.');
    }


    public function render()
    {
        return view('livewire.profile.update-profile-photo-form');
    }
}