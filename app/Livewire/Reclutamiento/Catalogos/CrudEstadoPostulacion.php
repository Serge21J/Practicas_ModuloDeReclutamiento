<?php

namespace App\Livewire\Reclutamiento\Catalogos;

use App\Models\EstadoPostulacion;
use Livewire\Component;

class CrudEstadoPostulacion extends Component
{
    // Propiedades para el formulario
    public $estado_id;
    public $nombre;
    public $descripcion;
    public $estado = 1; // Default a activo (1)
    public $isModalOpen = false;

    // Mensajes personalizados para la validación
    protected $messages = [
        'nombre.required' => 'El nombre del estado es obligatorio.',
        'nombre.unique' => 'Ya existe un estado de postulación con este nombre.',
        'estado.required' => 'El estado (Activo/Inactivo) es obligatorio.',
    ];

    // Propiedades de validación base
    protected function rules()
    {
        // Regla base para el nombre
        $uniqueRule = 'required|string|max:255|unique:estado_postulacions,nombre';

        // Si existe un ID, ajustamos la regla para ignorar el registro actual
        if ($this->estado_id) {
            $uniqueRule .= ',' . $this->estado_id;
        }

        return [
            'nombre' => $uniqueRule,
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|in:0,1',
        ];
    }

    // Método para resetear las propiedades del formulario y cerrar el modal
    public function resetForm()
    {
        $this->estado_id = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->estado = 1;
        $this->isModalOpen = false;
        $this->resetValidation(); // Limpia los errores de validación
    }

    // Abre el modal para crear un nuevo registro
    public function create()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    // Método para guardar/actualizar el registro
    public function store()
    {
        // La validación se realiza usando el método rules() que maneja la unicidad condicional
        $this->validate();

        // CORRECCIÓN: Usar el modelo EstadoPostulacion
        EstadoPostulacion::updateOrCreate(['id' => $this->estado_id], [
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ]);

        session()->flash('message', 
            $this->estado_id ? 'Estado de Postulación actualizado exitosamente.' : 'Estado de Postulación creado exitosamente.');

        $this->resetForm();
    }

    // Método para editar un registro
    public function edit($id)
    {
        // CORRECCIÓN: Usar el modelo EstadoPostulacion
        $estado = EstadoPostulacion::findOrFail($id);
        
        $this->estado_id = $id;
        $this->nombre = $estado->nombre;
        $this->descripcion = $estado->descripcion;
        $this->estado = $estado->estado;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        // CORRECCIÓN: Usar el modelo EstadoPostulacion
        EstadoPostulacion::find($id)->delete();
        session()->flash('message', 'Estado de Postulación eliminado exitosamente.');
    }
    // Renderiza la vista con los datos
    public function render()
    {
        $estados = EstadoPostulacion::all();
        return view('livewire.reclutamiento.catalogos.crud-estado-postulacion', [
            'estados' => $estados,
        ]);
    }
}
