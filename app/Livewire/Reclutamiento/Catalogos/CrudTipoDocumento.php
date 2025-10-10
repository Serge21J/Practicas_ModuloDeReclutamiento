<?php

namespace App\Livewire\Reclutamiento\Catalogos;

use App\Models\TipoDocumentoPostulante;
use Livewire\Component;
use Livewire\WithPagination;

class CrudTipoDocumento extends Component
{
    use WithPagination;

    // 🧩 Propiedades
    public $tipo_id;
    public $nombre;
    public $descripcion;
    public $estado = 1;
    public $isModalOpen = false;

    // 🔍 Filtros
    public $search = '';
    public $filtro_estado = '';

    // 🧾 Mensajes personalizados
    protected $messages = [
        'nombre.required' => 'El nombre del tipo de documento es obligatorio.',
        'nombre.unique' => 'Este tipo de documento ya está registrado.',
        'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
        'estado.required' => 'Debe seleccionar un estado (Activo/Inactivo).',
    ];

    // 📜 Reglas de validación
    protected function rules()
    {
        return [
            'nombre' => 'required|string|max:255|unique:tipo_documento_postulantes,nombre,' . $this->tipo_id,
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|in:0,1',
        ];
    }

    // 🧹 Resetear formulario
    public function resetForm()
    {
        $this->tipo_id = null;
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

    // 💾 Guardar
    public function store()
    {
        $this->validate();

        TipoDocumentoPostulante::updateOrCreate(['id' => $this->tipo_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ]);

        session()->flash('message', 
            $this->tipo_id ? 'Tipo de documento actualizado exitosamente.' : 'Tipo de documento creado exitosamente.'
        );

        $this->resetForm();
    }

    // ✏️ Editar
    public function edit($id)
    {
        $tipo = TipoDocumentoPostulante::findOrFail($id);

        $this->tipo_id = $id;
        $this->nombre = $tipo->nombre;
        $this->descripcion = $tipo->descripcion;
        $this->estado = $tipo->estado;
        $this->isModalOpen = true;
    }

    // 🗑️ Eliminar
    public function delete($id)
    {
        TipoDocumentoPostulante::find($id)->delete();
        session()->flash('message', 'Tipo de documento eliminado exitosamente.');
    }

    // 🔍 Render con filtros dinámicos
    public function render()
    {
        $query = TipoDocumentoPostulante::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filtro_estado !== '') {
            $query->where('estado', $this->filtro_estado);
        }

        $tipos = $query->orderBy('id', 'asc')->paginate(10);

        return view('livewire.reclutamiento.catalogos.crud-tipo-documento', [
            'tipos' => $tipos,
        ]);
    }
}
