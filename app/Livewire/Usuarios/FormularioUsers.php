<?php

namespace App\Livewire\Usuarios;

use App\Models\Institucion;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

class FormularioUsers extends Component
{
    public $modoEdicion = false;
    public $modalUser = false;

    public $sedes = ["CAJAMARCA", "CHIMBOTE", "TRUJILLO"];

    #FORM CAMPOS
    public $name, $email, $password, $sede;

    public $rol_id, $institucion_id;
    #####

    ##USER ID
    public $user_id;

    public string $search = '';
    public $filtro_sede = '';
    public $filtro_institucion = '';
    public $filtro_rol = '';

    public $sortDirection = 'asc';
    public $sortField = 'name';

    public function render()
    {
        $instituciones = Institucion::all();
        $roles = Rol::all();

        $query = User::select('users.*', 'roles.name as rol_nombre', 'instituciones.nombre as institucion_nombre')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->leftJoin('instituciones', 'users.institucion_id', '=', 'instituciones.id')
            ->where('users.estado', true);

        // Filtro por sede
        if ($this->filtro_sede) {
            $query->where('users.sede', $this->filtro_sede);
        }

        // Filtro por institución
        if ($this->filtro_institucion) {
            $query->where('users.institucion_id', $this->filtro_institucion);
        }

        // Búsqueda general
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('users.name', 'like', '%' . $this->search . '%')
                    ->orWhere('users.email', 'like', '%' . $this->search . '%')
                    ->orWhere('users.sede', 'like', '%' . $this->search . '%')
                    ->orWhere('roles.name', 'like', '%' . $this->search . '%')
                    ->orWhere('instituciones.nombre', 'like', '%' . $this->search . '%');
            });
        }

        // Ordenamiento
        if ($this->sortField === 'institucion_id') {
            $query->orderBy('instituciones.nombre', $this->sortDirection);
        } else {
            $query->orderBy("users.{$this->sortField}", $this->sortDirection);
        }

        $usuarios = $query->paginate(15);

        return view('livewire.usuarios.formulario-users', compact('instituciones', 'roles', 'usuarios'));
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255|regex:/^[\pL\s]+$/u',
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._%-]+@erpcapellan\.com$/',
                'unique:users,email' . ($this->modoEdicion ? ',' . $this->user_id : ''),
            ],
            'sede' => 'string|max:255',
            // 'rol_id' => 'required|exists:tipo_roles,id',
            'institucion_id' => 'exists:instituciones,id',
        ];

        if ($this->modoEdicion) {
            if ($this->password) {
                $rules['password'] = 'string|min:6|max:255';
            }
        } else {
            $rules['password'] = 'required|string|min:6|max:255';
        }

        // Validación condicional de sede e institucion_id
        if ($this->rol_id) {
            $rol = \Spatie\Permission\Models\Role::find($this->rol_id);

            if ($rol && preg_match('/^(asesor_venta_|jefe_venta_)/', $rol->name)) {
                $rules['sede'] = 'required|string|max:255';
                $rules['institucion_id'] = 'required|exists:instituciones,id';
            } else {
                $rules['sede'] = 'nullable|string|max:255';
                $rules['institucion_id'] = 'nullable|exists:instituciones,id';
            }
        } else {
            // Si no se ha seleccionado rol todavía
            $rules['sede'] = 'nullable|string|max:255';
            $rules['institucion_id'] = 'nullable|exists:instituciones,id';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre de usuario es obligatorio.',
            'name.regex' => 'El nombre solo debe contener letras y espacios.',

            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo debe ser válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'email.regex' => 'El correo debe terminar en @erpcapellan.com y no debe contener la letra "ñ".',

            'password.required' => 'Debe ingresar una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',

            'rol_id.required' => 'Seleccione un rol.',
            'institucion_id.required' => 'Seleccione una institución.',
            'sede.required' => 'Seleccione una sede.',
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
            'email',
            'rol_id',
            'institucion_id',
            'sede'
        ]);

        // Solo agregar password si se ingresó
        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->modoEdicion) {
            $usuario = User::find($this->user_id);

            if ($this->password) {
                $data['password'] = Hash::make($this->password);
            } else {
                unset($data['password']);
            }

            $usuario->update($data);

            // Asignar rol según el rol_id (actualizar rol si cambia)
            $rol = Rol::find($data['rol_id']);
            if ($rol) {
                $usuario->syncRoles([$rol->name]);
            }
            session()->flash('message', 'Usuario actualizado correctamente.');
        } else {
            // En creación, la contraseña es obligatoria
            $data['password'] = Hash::make($this->password);
            $usuario = User::create($data);


            // Asignar rol según el rol_id
            $rol = Rol::find($data['rol_id']);
            if ($rol) {
                $usuario->assignRole($rol->name);
            }

            $nombreRol = $roles[(int)$data['rol_id']] ?? null;

            if ($nombreRol) {
                $usuario->assignRole($nombreRol); // Asigna el rol, y ya tiene los permisos
            }

            session()->flash('message', 'Usuario creado correctamente.');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->limpiar();
        $this->modalUser = false;
        $this->dispatch('user-changed', 'Usuario guardado con éxito!');
    }

    public function abrirModalUser()
    {
        $this->resetErrorBag();
        $this->limpiar();
        $this->modoEdicion = false;
        $this->modalUser = true; // si estás usando una propiedad para el modal

    }

    public function limpiar()
    {
        $this->reset([
            'name',
            'email',
            'password',
            'rol_id',
            'institucion_id',
            'sede'
        ]);

        $this->user_id = null;
    }

    public function editar($id)
    {
        $this->resetErrorBag();

        $usuario = User::findOrFail($id);

        $this->user_id = $usuario->id;
        $this->name = $usuario->name;
        $this->email = $usuario->email;
        $this->sede = $usuario->sede;
        $this->institucion_id = $usuario->institucion_id;
        $this->rol_id = $usuario->rol_id;
        $this->password = '';
        // Cambiar a modo de edición
        $this->modoEdicion = true;
    }

    public function confirmarEliminacion($id)
    {
        $this->user_id = $id;
        $this->modalUser = true; // Abrir el modal
    }

    public function eliminar($id)
    {
        // Encuentra el programa por ID
        $usuario = User::findOrFail($id);

        // Realiza el borrado lógico
        $usuario->estado = false;
        $usuario->save();

        // Mensaje de notificación
        session()->flash('message', 'Usuario eliminado correctamente.');

        // Limpiar datos si es necesario (opcional)
        $this->dispatch('user-changed', 'Usuario eliminado con éxito!');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            // Si el campo es el mismo, alterna la dirección
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // Si el campo es diferente, establece la ordenación ascendente
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
}
