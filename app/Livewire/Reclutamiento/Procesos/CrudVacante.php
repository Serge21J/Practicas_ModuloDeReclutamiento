<?php

namespace App\Livewire\Reclutamiento\Procesos;

use Livewire\Component;
use Livewire\WithPagination; 
use App\Models\Vacante; 
use Carbon\Carbon; // Para trabajar con fechas

class CrudVacante extends Component
{
    use WithPagination;
    
    public $search = '';
    protected $paginationTheme = 'bootstrap';

    // --- Variables para el Formulario y Modal ---
    public $showVacanteModal = false; // Controla si el modal está abierto
    public $vacanteId;
    public $cargo, $descripcion, $requisitos, $fecha_publicacion, $fecha_cierre, $estado;
    
    // Reglas de validación
    protected $rules = [
        'cargo' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'requisitos' => 'required|string',
        'fecha_publicacion' => 'required|date',
        'fecha_cierre' => 'nullable|date|after_or_equal:fecha_publicacion',
        'estado' => 'required|boolean',
    ];
    // ---------------------------------------------

    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Método llamado al presionar 'Nueva Vacante'
    public function createVacante()
    {
        $this->reset(['vacanteId', 'cargo', 'descripcion', 'requisitos', 'fecha_cierre']);
        // Establecer valores por defecto
        $this->fecha_publicacion = Carbon::now()->format('Y-m-d');
        $this->estado = true; // Activo por defecto
        $this->showVacanteModal = true;
    }

    // Método llamado al presionar 'Editar' en la tabla
    public function edit(Vacante $vacante)
    {
        $this->vacanteId = $vacante->id;
        $this->cargo = $vacante->cargo;
        $this->descripcion = $vacante->descripcion;
        $this->requisitos = $vacante->requisitos;
        $this->fecha_publicacion = $vacante->fecha_publicacion ? $vacante->fecha_publicacion->format('Y-m-d') : null;
        $this->fecha_cierre = $vacante->fecha_cierre ? $vacante->fecha_cierre->format('Y-m-d') : null;
        $this->estado = $vacante->estado;

        $this->showVacanteModal = true;
    }
    
    // Método para Guardar (Crear o Actualizar)
    public function saveVacante()
    {
        $this->validate();
        
        $data = $this->only(['cargo', 'descripcion', 'requisitos', 'fecha_publicacion', 'fecha_cierre', 'estado']);

        if ($this->vacanteId) {
            // Modo Edición
            $vacante = Vacante::find($this->vacanteId);
            $vacante->update($data);
            session()->flash('message', '¡Vacante actualizada con éxito!');
        } else {
            // Modo Creación
            Vacante::create($data);
            session()->flash('message', '¡Vacante creada con éxito!');
        }

        $this->showVacanteModal = false;
        $this->reset(['vacanteId', 'cargo', 'descripcion', 'requisitos', 'fecha_publicacion', 'fecha_cierre']);
    }

    // Método para Eliminar (Soft Delete) - Opcional, pero recomendado
    public function deleteVacante(Vacante $vacante)
    {
        // Si usas SoftDeletes en el modelo:
        // $vacante->delete(); 
        
        // Si no usas SoftDeletes:
        $vacante->forceDelete();
        session()->flash('message', '¡Vacante eliminada con éxito!');
    }

    public function render()
    {
        $vacantes = Vacante::query()
            ->when($this->search, function ($query) {
                $query->where('cargo', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            })
            // Con el withCount, contamos las postulaciones en la consulta
            ->withCount('postulaciones')
            ->latest() 
            ->paginate(10); 

        return view('livewire.reclutamiento.crudvacantes', [
            'vacantes' => $vacantes,
        ]);
    }
}