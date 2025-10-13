<?php

namespace App\Livewire\Reclutamiento\Infraestructura;

use App\Models\Usuario;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class CrudUsuario extends Component
{
    use WithPagination;

    public $usuario_id;
    public $nombre, $apellido, $email, $telefono, $area_id, $cargo, $estado = 1, $password;
    public $search = '';
    public $isModalOpen = false;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $usuarios = Usuario::where(function ($query) {
            $query->where('nombre', 'like', "%{$this->search}%")
                ->orWhere('apellido', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%");
        })
            ->whereNull('deleted_at')
            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('livewire.reclutamiento.infraestructura.crud-usuario', [
            'usuarios' => $usuarios,
        ]);
    }

    // === ABRIR / CERRAR MODAL ===
    public function openModal()
    {
        $this->resetFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetFields()
    {
        $this->reset(['usuario_id', 'nombre', 'apellido', 'email', 'telefono', 'area_id', 'cargo', 'estado', 'password']);
        $this->resetErrorBag();
    }

    // === REGLAS DE VALIDACIÓN ===
    protected function rules()
    {
        return [
            'nombre' => 'required|string|min:3|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email,' . $this->usuario_id,
            'telefono' => 'nullable|digits_between:7,9',
            'cargo' => 'required|string|min:3|max:100',
            'password' => $this->usuario_id ? 'nullable|min:6' : 'required|min:6',
            'estado' => 'required|in:0,1',
        ];
    }

    protected $messages = [
        'nombre.required' => 'El nombre es obligatorio.',
        'apellido.required' => 'El apellido es obligatorio.',
        'email.required' => 'El correo es obligatorio.',
        'email.unique' => 'Este correo ya está registrado.',
        'password.required' => 'La contraseña es obligatoria.',
        'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        'cargo.required' => 'El cargo es obligatorio.',
    ];

    // === GUARDAR / ACTUALIZAR ===
    public function save()
    {
        $this->validate();

        $data = [
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'area_id' => $this->area_id,
            'cargo' => $this->cargo,
            'estado' => $this->estado,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        Usuario::updateOrCreate(['id' => $this->usuario_id], $data);

        session()->flash('message', $this->usuario_id ? '✅ Usuario actualizado correctamente.' : '✅ Usuario registrado exitosamente.');

        $this->closeModal();
        $this->resetFields();
    }

    // === EDITAR ===
    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);

        $this->usuario_id = $usuario->id;
        $this->nombre = $usuario->nombre;
        $this->apellido = $usuario->apellido;
        $this->email = $usuario->email;
        $this->telefono = $usuario->telefono;
        $this->area_id = $usuario->area_id;
        $this->cargo = $usuario->cargo;
        $this->estado = $usuario->estado;

        $this->isModalOpen = true;
    }

    // === ELIMINAR ===
    public function delete($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        session()->flash('message', '🗑️ Usuario eliminado correctamente.');
    }
}
