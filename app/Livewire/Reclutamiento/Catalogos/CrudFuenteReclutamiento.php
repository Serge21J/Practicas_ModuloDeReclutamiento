<?php

namespace App\Livewire\Reclutamiento\Catalogos;

use App\Models\FuenteReclutamiento;
use Livewire\Component;
use Livewire\WithPagination;

class CrudFuenteReclutamiento extends Component
{
    use WithPagination;

    // 🧩 Propiedades
    public $fuente_id;
    public $nombre;
    public $descripcion;
    public $estado = 1;
    public $isModalOpen = false;

    // 🔍 Filtros y búsqueda
    public $search = '';
    public $filtro_estado = '';

    // 🧾 Mensajes personalizados
    protected $messages = [
        'nombre.required' => 'El nombre de la fuente es obligatorio.',
        'nombre.unique' => 'Este nombre de fuente ya está registrado.',
        'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
        'estado.required' => 'El estado (Activo/Inactivo) es obligatorio.',
    ];

    // 📜 Reglas de validación
    protected function rules()
    {
        return [
            'nombre' => 'required|string|max:255|unique:fuentes_reclutamiento,nombre,' . $this->fuente_id,
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|in:0,1',
        ];
    }

    // 🧹 Resetear formulario
    public function resetForm()
    {
        $this->fuente_id = null;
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

        FuenteReclutamiento::updateOrCreate(['id' => $this->fuente_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ]);

        session()->flash('message', 
            $this->fuente_id ? 'Fuente de Reclutamiento actualizada exitosamente.' : 'Fuente de Reclutamiento creada exitosamente.'
        );

        $this->resetForm();
    }

    // ✏️ Editar
    public function edit($id)
    {
        $fuente = FuenteReclutamiento::findOrFail($id);

        $this->fuente_id = $id;
        $this->nombre = $fuente->nombre;
        $this->descripcion = $fuente->descripcion;
        $this->estado = $fuente->estado;
        $this->isModalOpen = true;
    }

    // 🗑️ Eliminar
    public function delete($id)
    {
        FuenteReclutamiento::find($id)->delete();
        session()->flash('message', 'Fuente de Reclutamiento eliminada exitosamente.');
    }

    // 🔍 Render con filtros dinámicos
    public function render()
    {
        $query = FuenteReclutamiento::query();

        // Filtro búsqueda
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            });
        }

        // Filtro estado
        if ($this->filtro_estado !== '') {
            $query->where('estado', $this->filtro_estado);
        }

        $fuentes = $query->orderBy('id', 'asc')->get();

        return view('livewire.reclutamiento.catalogos.crud-fuente-reclutamiento', [
            'fuentes' => $fuentes,
        ]);
    }
}
