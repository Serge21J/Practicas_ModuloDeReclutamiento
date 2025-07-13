<?php

namespace App\Livewire\Usuarios;

use App\Models\Permiso;
use App\Models\Rol;
use App\Models\RolPermiso;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;
use Livewire\WithPagination;

class FormularioRoles extends Component
{
    use WithPagination;
    public $modoEdicion = false;
    public $modalRol = false;

    public $selecPermisos = [];

    public $rol_id;

    public $name;

    public $guard_name = 'web';
    public function render()
    {
        $roles = Rol::all();
        $permisos = Permiso::all();

        return view('livewire.usuarios.formulario-roles', compact('roles', 'permisos'));
    }

    public function rules()
    {
        return [
            'name' => [
            'required',
            'string',
            'max:255',
            'regex:/^[\pL\s\-_]+$/u'
            ],
            'selecPermisos' => 'required|array|min:1',
            'selecPermisos.*' => 'exists:permissions,id', // valida cada ID
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.regex' => 'El nombre del rol solo debe contener letras y espacios.',

            'selecPermisos.required' => 'Debe seleccionar al menos un permiso.',
            'selecPermisos.array' => 'El campo permisos debe ser una lista válida.',
            'selecPermisos.min' => 'Debe seleccionar al menos un permiso.',
            'selecPermisos.*.exists' => 'Uno de los permisos seleccionados no es válido.',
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
            $rol = Rol::find($this->rol_id);

            $rol->update($data);

            // Eliminar los permisos existentes
            RolPermiso::where('role_id', $rol->id)->delete();

            // Insertar los nuevos permisos seleccionados
            foreach ($this->selecPermisos as $permisoId) {
                $created = RolPermiso::create([
                    'role_id' => $rol->id,
                    'permission_id' => $permisoId,
                ]);

            }


            session()->flash('message', 'Rol actualizado correctamente.');
        } else {

            $rol = Rol::create($data);

            foreach ($this->selecPermisos as $permisoId) {
                RolPermiso::create([
                    'role_id' => $rol->id,
                    'permission_id' => $permisoId,
                ]);
            }

            session()->flash('message', 'Rol creado correctamente.');
        }

         app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->limpiar();
        $this->modalRol = false;
        $this->dispatch('rol-changed', 'Rol guardado con éxito!');
    }

    public function editar($id)
    {
        $this->resetErrorBag();

        $rol = Rol::findOrFail($id);

        $this->rol_id = $rol->id;
        $this->name = $rol->name;
        $this->selecPermisos = $rol->permisos()->pluck('id')->toArray(); // ✅ correcto

        // Cambiar a modo de edición
        $this->modoEdicion = true;
    }

    public function confirmarEliminacion($id)
    {
        $this->rol_id = $id;
        $this->modalRol = true; // Abrir el modal
    }

    public function eliminar($id)
    {
        // Encuentra el programa por ID
        $rol = Rol::findOrFail($id);

        // Eliminar relaciones con permisos
        $rol->permisos()->detach();

        // Elimina el registro
        $rol->delete();


        // Mensaje de notificación
        session()->flash('message', 'Rol eliminado correctamente.');

        // Limpiar datos si es necesario (opcional)
        $this->dispatch('rol-changed', 'Rol eliminado con éxito!');
    }

    public function abrirModalRol()
    {
        $this->resetErrorBag();
        $this->limpiar();
        $this->modoEdicion = false;
        $this->modalRol = true; // si estás usando una propiedad para el modal

    }

    public function limpiar()
    {
        $this->reset([
            'name',
            'selecPermisos',
        ]);

        $this->rol_id = null;
    }
}
