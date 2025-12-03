<?php

namespace App\Livewire\Reclutamiento\Procesos;

use App\Models\Vacante;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class CrudVacante extends Component
{
    use WithPagination;

    public $vacante_id;
    public $cargo, $descripcion, $requisitos, $fecha_publicacion, $fecha_cierre, $estado;
    public $cantidad_vacantes, $vacantes_ocupadas = 0;

    public $search = '';
    public $filtro_estado = '';

    public $fecha_desde;
    public $fecha_hasta;

    public $orden = 'fecha_desc'; // Orden por defecto

    public $isModalOpen = false;

    public function updatingOrden()
    {
        $this->resetPage();
    }

    protected $rules = [
        'cargo' => 'required|string|max:255|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]+$/',
        'descripcion' => 'required|string|max:500',
        'requisitos' => 'required|string|max:500',
        'fecha_publicacion' => 'required|date',
        'fecha_cierre' => 'nullable|date|after_or_equal:fecha_publicacion',
        'estado' => 'required|in:1,2,3',
        'cantidad_vacantes' => 'required|integer|min:1',
    ];

    protected $messages = [
        'cargo.required' => 'El cargo es obligatorio.',
        'cargo.regex' => 'El cargo solo puede contener letras, espacios y números.',
        'descripcion.required' => 'La descripción es obligatoria.',
        'requisitos.required' => 'Los requisitos son obligatorios.',
        'fecha_publicacion.required' => 'La fecha de publicación es obligatoria.',
        'fecha_cierre.after_or_equal' => 'La fecha de cierre debe ser igual o posterior a la fecha de publicación.',
        'estado.required' => 'Debe seleccionar un estado.',
        'cantidad_vacantes.required' => 'Debe indicar el número de vacantes disponibles.',
        'cantidad_vacantes.min' => 'Debe haber al menos una vacante disponible.',
    ];

public $fecha_inicio;
public $fecha_fin;

public function updatingFechaInicio() { $this->resetPage(); }
public function updatingFechaFin() { $this->resetPage(); }

    public function render()
    {

        Vacante::whereNotNull('fecha_cierre')
        ->where('fecha_cierre', '<', now())
        ->where('estado', 1)
        ->update(['estado' => 2]);

        $query = Vacante::query();

        // FILTRO BÚSQUEDA
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('cargo', 'like', '%' . $this->search . '%')
                    ->orWhere('descripcion', 'like', '%' . $this->search . '%')
                    ->orWhere('requisitos', 'like', '%' . $this->search . '%');
            });
        }

        // 🎯 FILTRO ESTADO
        if ($this->filtro_estado !== '') {
            $query->where('estado', $this->filtro_estado);
        }

        // 📅 FILTROS DE FECHA
        if ($this->fecha_inicio) {
            $query->whereDate('fecha_publicacion', '>=', $this->fecha_inicio);
        }
        if ($this->fecha_fin) {
            $query->whereDate('fecha_publicacion', '<=', $this->fecha_fin);
        }

        /* ✅ ORDENAMIENTO DINÁMICO */
        switch ($this->orden) {
            case 'cargo_asc':
                $query->orderBy('cargo', 'asc');
                break;

            case 'postulaciones_desc':
                $query->withCount('postulaciones')
                    ->orderBy('postulaciones_count', 'desc');
                break;

            case 'fecha_cierre_asc':
                $query->orderBy('fecha_cierre', 'asc');
                break;

            default: // fecha_desc
                $query->orderBy('fecha_publicacion', 'desc');
                break;
        }

        $vacantes = $query->paginate(6);

        $contadorActivas = (clone $query)->where('estado', 1)->count();
        $contadorCerradas = (clone $query)->where('estado', 2)->count();
        $contadorCanceladas = (clone $query)->where('estado', 3)->count();

        return view('livewire.reclutamiento.procesos.crud-vacante', [
            'vacantes' => $vacantes,
            'contadorActivas' => $contadorActivas,
            'contadorCerradas' => $contadorCerradas,
            'contadorCanceladas' => $contadorCanceladas,
        ]);
    }

    public function updatingSearch()         { $this->resetPage(); }
    public function updatingFiltroEstado()   { $this->resetPage(); }
    public function updatingFechaDesde()     { $this->resetPage(); }
    public function updatingFechaHasta()     { $this->resetPage(); }

    public function create()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $vacante = Vacante::findOrFail($id);

        $this->vacante_id        = $vacante->id;
        $this->cargo             = $vacante->cargo;
        $this->descripcion       = $vacante->descripcion;
        $this->requisitos        = $vacante->requisitos;
        $this->fecha_publicacion = $vacante->fecha_publicacion;
        $this->fecha_cierre      = $vacante->fecha_cierre;
        $this->estado            = $vacante->estado;
        $this->cantidad_vacantes = $vacante->cantidad_vacantes;
        $this->vacantes_ocupadas = $vacante->vacantes_ocupadas;

        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate();

        $this->cantidad_vacantes = (int) $this->cantidad_vacantes;

        Vacante::updateOrCreate(
            ['id' => $this->vacante_id],
            [
                'cargo'             => $this->cargo,
                'descripcion'       => $this->descripcion,
                'requisitos'        => $this->requisitos,
                'fecha_publicacion' => $this->fecha_publicacion,
                'fecha_cierre'      => $this->fecha_cierre,
                'estado'            => $this->estado,
                'cantidad_vacantes' => $this->cantidad_vacantes,
                'vacantes_ocupadas' => $this->vacante_id ? $this->vacantes_ocupadas : 0,
            ]
        );

        session()->flash('message', $this->vacante_id
            ? 'Vacante actualizada exitosamente.'
            : 'Vacante creada correctamente.'
        );

        $this->resetForm();
        $this->isModalOpen = false;
    }

    public function delete($id)
    {
        $vacante = Vacante::find($id);

        if ($vacante) {
            $vacante->delete();
            session()->flash('message', 'Vacante eliminada correctamente.');
        }
    }

    public function resetForm()
    {
        $this->reset([
            'vacante_id',
            'cargo',
            'descripcion',
            'requisitos',
            'fecha_publicacion',
            'fecha_cierre',
            'estado',
            'cantidad_vacantes',
            'vacantes_ocupadas',
        ]);
        $this->isModalOpen = false;
    }
}
