<?php

namespace App\Livewire\Reclutamiento\Procesos;

use App\Models\Postulacion;
use App\Models\Postulante;
use App\Models\Vacante;
use App\Models\EstadoPostulacion;
use App\Models\FuenteReclutamiento;
use App\Models\Usuario;
use Livewire\Component;
use Livewire\WithPagination;

class CrudPostulacion extends Component
{
    use WithPagination;

    // Campos del formulario
    public $postulacion_id;
    public $postulante_id;
    public $vacante_id;
    public $estado_postulacion_id;
    public $fuente_id;
    public $usuario_id;
    public $fecha_postulacion;
    public $observaciones;

    // Campos de búsqueda (separados)
    public $filtro_postulante_id;
    public $filtro_vacante_id;
    public $filtro_estado_id;
    public $filtro_fuente_id;
    public $filtro_usuario_id;
    public $filtro_fecha;

    public $isModalOpen = false;
    public $search = '';
    public $filters = [];
    public $modoEdicion = false;

    protected $rules = [
        'postulante_id' => 'required|exists:postulantes,id',
        'vacante_id' => 'required|exists:vacantes,id',
        'estado_postulacion_id' => 'required|exists:estado_postulacions,id',
        'fuente_id' => 'nullable|exists:fuentes_reclutamiento,id',
        'usuario_id' => 'nullable|exists:usuarios,id',
        'fecha_postulacion' => 'required|date',
        'observaciones' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'postulante_id.required' => 'Debe seleccionar un postulante.',
        'vacante_id.required' => 'Debe seleccionar una vacante.',
        'estado_postulacion_id.required' => 'Debe seleccionar el estado de la postulación.',
        'fecha_postulacion.required' => 'Debe indicar la fecha de postulación.',
        'fecha_postulacion.date' => 'La fecha de postulación no es válida.',
    ];

    public function openModal()
    {
        $this->resetCampos();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function resetCampos()
    {
        $this->reset([
            'postulacion_id', 'postulante_id', 'vacante_id', 'estado_postulacion_id',
            'fuente_id', 'usuario_id', 'fecha_postulacion', 'observaciones',
        ]);
        $this->modoEdicion = false;
    }

    public function limpiarFiltros()
    {
        $this->reset([
            'search', 'filtro_postulante_id', 'filtro_vacante_id', 'filtro_estado_id',
            'filtro_fuente_id', 'filtro_usuario_id', 'filtro_fecha', 'filters'
        ]);
    }

    public function buscar()
    {
        $this->filters = [
            'search' => $this->search,
            'postulante_id' => $this->filtro_postulante_id,
            'vacante_id' => $this->filtro_vacante_id,
            'estado_postulacion_id' => $this->filtro_estado_id,
            'fuente_id' => $this->filtro_fuente_id,
            'usuario_id' => $this->filtro_usuario_id,
            'fecha_postulacion' => $this->filtro_fecha,
        ];
    }

    public function guardar()
    {
        $this->validate();

        // 🔹 Verificar si la vacante aún tiene cupos disponibles
        $vacante = Vacante::findOrFail($this->vacante_id);
        if ($vacante->vacantes_ocupadas >= $vacante->cantidad_vacantes) {
            session()->flash('error', 'Esta vacante ya no tiene cupos disponibles.');
            return;
        }

        // Crear o actualizar la postulación
        $nueva = !$this->postulacion_id;
        $postulacion = Postulacion::updateOrCreate(
            ['id' => $this->postulacion_id],
            [
                'postulante_id' => $this->postulante_id,
                'vacante_id' => $this->vacante_id,
                'estado_postulacion_id' => $this->estado_postulacion_id,
                'fuente_id' => $this->fuente_id,
                'usuario_id' => $this->usuario_id,
                'fecha_postulacion' => $this->fecha_postulacion,
                'observaciones' => $this->observaciones,
            ]
        );

        session()->flash('message', $this->postulacion_id ? 'Postulación actualizada correctamente.' : 'Postulación registrada correctamente.');

        $this->resetCampos();
        $this->closeModal();
    }

    public function editar($id)
    {
        $postulacion = Postulacion::findOrFail($id);

        $this->postulacion_id = $postulacion->id;
        $this->postulante_id = $postulacion->postulante_id;
        $this->vacante_id = $postulacion->vacante_id;
        $this->estado_postulacion_id = $postulacion->estado_postulacion_id;
        $this->fuente_id = $postulacion->fuente_id;
        $this->usuario_id = $postulacion->usuario_id;
        $this->fecha_postulacion = $postulacion->fecha_postulacion;
        $this->observaciones = $postulacion->observaciones;

        $this->modoEdicion = true;
        $this->isModalOpen = true;
    }

    public function eliminar($id)
    {
        $postulacion = Postulacion::findOrFail($id);

        // 🔹 Liberar cupo si la vacante aún existe
        if ($postulacion->vacante) {
            $vacante = $postulacion->vacante;

            if ($vacante->vacantes_ocupadas > 0) {
                $vacante->decrement('vacantes_ocupadas');
            }

            // 🔸 Si estaba cerrada pero aún hay cupos, reabrirla
            if ($vacante->estado == 2 && $vacante->vacantes_ocupadas < $vacante->cantidad_vacantes) {
                $vacante->update(['estado' => 1]); // 1 = Activa
            }
        }

        $postulacion->delete();
        session()->flash('message', 'Postulación eliminada correctamente.');
    }

    public function abrirDocumentos($postulacion_id)
    {
        return redirect()->route('reclutamiento.postulaciones.documentos', ['postulacion' => $postulacion_id]);
    }

    public function render()
    {
        $query = Postulacion::with(['postulante', 'vacante', 'estadoPostulacion', 'fuente', 'usuarioRegistro']);

        // Aplicar filtros
        if (!empty($this->filters)) {
            if (!empty($this->filters['search'])) {
                $query->where(function ($q) {
                    $q->whereHas('postulante', function ($sub) {
                        $sub->where('nombre', 'like', '%' . $this->filters['search'] . '%');
                    })->orWhereHas('vacante', function ($sub) {
                        $sub->where('cargo', 'like', '%' . $this->filters['search'] . '%');
                    });
                });
            }

            if (!empty($this->filters['postulante_id'])) {
                $query->where('postulante_id', $this->filters['postulante_id']);
            }

            if (!empty($this->filters['vacante_id'])) {
                $query->where('vacante_id', $this->filters['vacante_id']);
            }

            if (!empty($this->filters['estado_postulacion_id'])) {
                $query->where('estado_postulacion_id', $this->filters['estado_postulacion_id']);
            }

            if (!empty($this->filters['fuente_id'])) {
                $query->where('fuente_id', $this->filters['fuente_id']);
            }

            if (!empty($this->filters['usuario_id'])) {
                $query->where('usuario_id', $this->filters['usuario_id']);
            }

            if (!empty($this->filters['fecha_postulacion'])) {
                $query->whereDate('fecha_postulacion', $this->filters['fecha_postulacion']);
            }
        }

        $postulaciones = $query->latest()->paginate(5);

        return view('livewire.reclutamiento.procesos.crud-postulacion', [
            'postulaciones' => $postulaciones,
            // 🔹 Solo postulantes activos
            'postulantes' => Postulante::where('estado', 1)
                ->orderBy('nombre')
                ->get(),

            // 🔹 Solo mostrar vacantes activas con cupos disponibles
            'vacantes' => Vacante::where('estado', 1)
                ->whereColumn('vacantes_ocupadas', '<', 'cantidad_vacantes')
                ->orderBy('cargo')
                ->get(),

            'estados' => EstadoPostulacion::activos()->orderBy('nombre')->paginate(10),
            'fuentes' => FuenteReclutamiento::activos()->orderBy('nombre')->paginate(10),
            'usuarios' => Usuario::activos()->orderBy('nombre')->paginate(10),
        ]);
    }
}
