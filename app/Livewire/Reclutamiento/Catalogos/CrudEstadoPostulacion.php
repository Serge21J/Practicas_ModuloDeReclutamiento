<?php

namespace App\Livewire\Reclutamiento\Catalogos;

use App\Models\EstadoPostulacion;
use Livewire\Component;
use Livewire\WithPagination;

class CrudEstadoPostulacion extends Component
{
    use WithPagination;

    // 🧩 Propiedades
    public $estado_id;
    public $nombre;
    public $descripcion;
    public $estado = 1;
    public $isModalOpen = false;

    // 🔍 Filtros y búsqueda
    public $search = '';
    public $filtro_estado = '';

    // 📋 Lista de nombres válidos
    public $nombres_validos = ['Postulado', 'Evaluado', 'Rechazado', 'Aprobado', 'Contratado'];

    // 🧾 Mensajes personalizados
    protected $messages = [
        'nombre.required' => 'El nombre del estado es obligatorio.',
        'nombre.in' => 'El nombre debe ser uno de los valores permitidos: Postulado, Evaluado, Rechazado, Aprobado o Contratado.',
        'nombre.unique' => 'El nombre del estado ya existe, elija otro.',
        'estado.required' => 'El estado (Activo/Inactivo) es obligatorio.',
    ];

    // 📜 Reglas de validación
    protected function rules()
    {
        return [
            'nombre' => 'required|string|in:Postulado,Evaluado,Rechazado,Aprobado,Contratado|unique:estado_postulacions,nombre,' . $this->estado_id,
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|in:0,1',
        ];
    }

    // 🧹 Resetear formulario
    public function resetForm()
    {
        $this->estado_id = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->estado = 1;
        $this->isModalOpen = false;
        $this->resetValidation();
    }

    // ➕ Crear
    public function create()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    // 💾 Guardar o actualizar
    public function store()
    {
        $this->validate();

        EstadoPostulacion::updateOrCreate(
            ['id' => $this->estado_id],
            [
                'nombre' => $this->nombre,
                'descripcion' => $this->descripcion,
                'estado' => $this->estado,
            ]
        );

        session()->flash('message', 
            $this->estado_id ? 'Estado de Postulación actualizado exitosamente.' : 'Estado de Postulación creado exitosamente.'
        );

        $this->resetForm();
    }

    // ✏️ Editar
    public function edit($id)
    {
        $estado = EstadoPostulacion::findOrFail($id);

        $this->estado_id = $id;
        $this->nombre = $estado->nombre;
        $this->descripcion = $estado->descripcion;
        $this->estado = $estado->estado;
        $this->isModalOpen = true;
    }

    // 🗑️ Eliminar
    public function delete($id)
    {
        EstadoPostulacion::find($id)?->delete();
        session()->flash('message', 'Estado de Postulación eliminado exitosamente.');
    }

    // 🔍 Render con filtros dinámicos
    public function render()
    {
        $query = EstadoPostulacion::query();

        // Filtro búsqueda por nombre o descripción
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            });
        }

        // Filtro por estado (activo/inactivo)
        if ($this->filtro_estado !== '') {
            $query->where('estado', $this->filtro_estado);
        }

        $estados = $query->orderBy('id', 'desc')->paginate(10);

        return view('livewire.reclutamiento.catalogos.crud-estado-postulacion', [
            'estados' => $estados,
            'nombres_validos' => $this->nombres_validos,
        ]);
    }
}
