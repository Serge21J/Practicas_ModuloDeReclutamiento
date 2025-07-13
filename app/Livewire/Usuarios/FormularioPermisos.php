<?php

namespace App\Livewire\Usuarios;

use App\Models\Permiso;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

class FormularioPermisos extends Component
{
    public $modoEdicion = false;
    public $modalPermiso = false;

    public $permiso_id;

    public $name;

    public $guard_name = 'web';

    public function render()
    {
        $permisos = Permiso::all();

        return view('livewire.usuarios.formulario-permisos', compact('permisos'));
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255|regex:/^[\pL\s_]+$/u'
        ];

        return $rules;
    }

     public function messages()
    {
        return [
            'name.required' => 'El nombre del permiso es obligatorio.',
            'name.regex' => 'El nombre del permiso solo debe contener letras y espacios.'
        ];
    }
     public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function guardar()
    {


        $this->validate();

        $data = $this->only([
            'name',
            'guard_name'
        ]);

        if ($this->modoEdicion) {
            $permiso = Permiso::find($this->permiso_id);

            $permiso->update($data);

            session()->flash('message', 'Permiso actualizado correctamente.');
        } else {

            $permiso = Permiso::create($data);

            session()->flash('message', 'Permiso creado correctamente.');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->limpiar();
        $this->modalPermiso = false;
        $this->dispatch('permiso-changed', 'Permiso guardado con éxito!');
    }

    public function editar($id)
    {
        $this->resetErrorBag();

        $permiso = Permiso::findOrFail($id);

        $this->permiso_id = $permiso->id;
        $this->name = $permiso->name;
        // Cambiar a modo de edición
        $this->modoEdicion = true;
    }

    public function confirmarEliminacion($id)
    {
        $this->permiso_id = $id;
        $this->modalPermiso = true; // Abrir el modal
    }

    public function eliminar($id)
    {
        // Encuentra el programa por ID
        $permiso = Permiso::findOrFail($id);

        // Elimina el registro
        $permiso->delete();


        // Mensaje de notificación
        session()->flash('message', 'Permiso eliminado correctamente.');

        // Limpiar datos si es necesario (opcional)
        $this->dispatch('permiso-changed', 'Permiso eliminado con éxito!');
    }

    public function abrirModalPermiso()
    {
        $this->resetErrorBag();
        $this->limpiar();
        $this->modoEdicion = false;
        $this->modalPermiso = true; // si estás usando una propiedad para el modal

    }

    public function limpiar()
    {
        $this->reset([
            'name',
        ]);

        $this->permiso_id = null;
    }
}
