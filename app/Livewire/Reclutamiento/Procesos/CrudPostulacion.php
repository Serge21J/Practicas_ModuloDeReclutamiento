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
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PostulacionesExport;
use Illuminate\Support\Facades\File;

class CrudPostulacion extends Component
{
    use WithPagination;

    // =======================
    // 🔹 CAMPOS DEL FORMULARIO
    // =======================
    public $postulacion_id, $postulante_id, $vacante_id, $estado_postulacion_id;
    public $fuente_id, $usuario_id, $fecha_postulacion, $observaciones;

    // =======================
    // 🔹 FILTROS DE BÚSQUEDA
    // =======================
    public $filtro_postulante = ''; // DNI o nombre
    public $filtro_vacantes = []; // selección múltiple (contiene NOMBRES)
    public $filtro_estado_id = '';
    public $filtro_fuente_id = '';
    public $filtro_usuario_id = '';
    public $fecha_inicio, $fecha_fin;
    public $filters = [];

    // =======================
    // 🔹 CONTROL DE INTERFAZ
    // =======================
    public $isModalOpen = false;
    public $modoEdicion = false;
    public $historial = [];
    public $postulanteSeleccionado = null;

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
    ];

    // =======================
    // 🔹 MÉTODOS CRUD
    // =======================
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

    public function guardar()
    {
        $this->validate();

        $isNew = is_null($this->postulacion_id);

        // 🔹 Verificar disponibilidad de cupos ANTES de guardar
        if ($isNew) {
            $vacante = Vacante::findOrFail($this->vacante_id);
            
            if ($vacante->vacantes_ocupadas >= $vacante->cantidad_vacantes) {
                session()->flash('error', 'No hay cupos disponibles para esta vacante.');
                return;
            }
        }

        // 🔹 Si es edición y cambió de vacante, verificar cupos en la nueva
        if (!$isNew) {
            $postulacionExistente = Postulacion::find($this->postulacion_id);
            
            if ($postulacionExistente && $postulacionExistente->vacante_id !== $this->vacante_id) {
                $vacante = Vacante::findOrFail($this->vacante_id);
                
                if ($vacante->vacantes_ocupadas >= $vacante->cantidad_vacantes) {
                    session()->flash('error', 'No hay cupos disponibles en la nueva vacante.');
                    return;
                }
            }
        }

        // 🔹 Crear o actualizar la postulación
        // Los eventos del modelo se encargan de actualizar vacantes_ocupadas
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

        // 🔹 Actualizar estado de las vacantes (cerrar si están llenas)
        $this->actualizarEstadoVacantes($postulacion);

        session()->flash('message', $isNew ? 'Postulación registrada correctamente.' : 'Postulación actualizada correctamente.');
        $this->resetCampos();
        $this->closeModal();
    }

    // 🔹 Método auxiliar para actualizar estados de vacantes
    private function actualizarEstadoVacantes($postulacion)
    {
        // Actualizar estado de la vacante actual
        $vacante = $postulacion->vacante()->lockForUpdate()->first();
        
        if ($vacante) {
            if ($vacante->vacantes_ocupadas >= $vacante->cantidad_vacantes && $vacante->estado != 2) {
                $vacante->update(['estado' => 2]); // Cerrada
            } elseif ($vacante->vacantes_ocupadas < $vacante->cantidad_vacantes && $vacante->estado == 2) {
                $vacante->update(['estado' => 1]); // Activa
            }
        }
        
        // Si cambió de vacante, actualizar también la anterior
        if ($postulacion->wasChanged('vacante_id') && $postulacion->getOriginal('vacante_id')) {
            $vacanteAnterior = Vacante::lockForUpdate()->find($postulacion->getOriginal('vacante_id'));
            
            if ($vacanteAnterior) {
                if ($vacanteAnterior->vacantes_ocupadas < $vacanteAnterior->cantidad_vacantes && $vacanteAnterior->estado == 2) {
                    $vacanteAnterior->update(['estado' => 1]); // Activar si tiene cupos
                }
            }
        }
    }

    public function editar($id)
    {
        $p = Postulacion::findOrFail($id);
        $this->fill([
            'postulacion_id' => $p->id,
            'postulante_id' => $p->postulante_id,
            'vacante_id' => $p->vacante_id,
            'estado_postulacion_id' => $p->estado_postulacion_id,
            'fuente_id' => $p->fuente_id,
            'usuario_id' => $p->usuario_id,
            'fecha_postulacion' => $p->fecha_postulacion,
            'observaciones' => $p->observaciones,
        ]);
        $this->modoEdicion = true;
        $this->isModalOpen = true;
    }

    // 🔹 Método eliminar simplificado (el evento deleted() del modelo se encarga del decremento)
    public function eliminar($id)
    {
        $postulacion = Postulacion::findOrFail($id);
        $vacante = $postulacion->vacante;
        
        // El evento deleted() en el modelo se encarga de decrementar automáticamente
        $postulacion->delete();
        
        // Actualizar estado de la vacante si es necesario
        if ($vacante) {
            $vacante->refresh(); // Refrescar para obtener el nuevo valor de vacantes_ocupadas
            
            if ($vacante->estado == 2 && $vacante->vacantes_ocupadas < $vacante->cantidad_vacantes) {
                $vacante->update(['estado' => 1]); // Activar si tiene cupos disponibles
            }
        }
        
        session()->flash('message', 'Postulación eliminada correctamente.');
    }

    // =======================
    // 🔹 FILTROS Y BÚSQUEDA
    // =======================
    public function limpiarFiltros()
    {
        $this->reset([
            'filtro_postulante', 'filtro_vacantes', 'filtro_estado_id',
            'filtro_fuente_id', 'filtro_usuario_id', 'fecha_inicio', 'fecha_fin', 'filters'
        ]);
    }

    public function buscar()
    {
        $this->filters = [
            'postulante' => $this->filtro_postulante,
            'vacantes' => $this->filtro_vacantes,
            'estado_postulacion_id' => $this->filtro_estado_id,
            'fuente_id' => $this->filtro_fuente_id,
            'usuario_id' => $this->filtro_usuario_id,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
        ];
    }

    // =======================
    // 🔹 EXPORTACIONES
    // =======================
    public function exportarExcel()
    {
        return Excel::download(new PostulacionesExport($this->filters), 'postulaciones.xlsx');
    }


    public function exportarPDF()
    {
        $postulaciones = (new PostulacionesExport($this->filters))->collection();

        $html = File::get(resource_path('views/reclutamiento/reportes/postulaciones-pdf.blade.php'));
        $html = view()->make('reclutamiento.reportes.postulaciones-pdf', compact('postulaciones'))->render();

        $pdf = Pdf::loadHTML($html);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'postulaciones.pdf');
    }

    // =======================
    // 🔹 HISTORIAL POSTULANTE
    // =======================
    public function verHistorial($postulanteId)
    {
        $this->postulanteSeleccionado = Postulante::find($postulanteId);
        $this->historial = Postulacion::with('vacante', 'estadoPostulacion')
            ->where('postulante_id', $postulanteId)
            ->orderBy('fecha_postulacion', 'desc')
            ->get();
        $this->dispatch('abrirHistorialModal');
    }

    // =======================
    // 🔹 CONSULTA Y RENDER
    // =======================
    private function consultarPostulaciones()
    {
        $query = Postulacion::with(['postulante', 'vacante', 'estadoPostulacion', 'fuente', 'usuarioRegistro']);

        // Filtro por postulante (nombre o DNI)
        if (!empty($this->filters['postulante'])) {
            $valor = $this->filters['postulante'];
            $query->whereHas('postulante', function ($q) use ($valor) {
                $q->where('nombre', 'like', "%$valor%")
                  ->orWhere('dni', 'like', "%$valor%");
            });
        }

        // Filtro por vacantes (múltiple)
        if (!empty($this->filters['vacantes'])) {
            $nombres_cargos_seleccionados = $this->filters['vacantes'];
            
            // 1. Obtener los IDs de todas las vacantes que tienen el cargo seleccionado
            $vacante_ids = Vacante::whereIn('cargo', $nombres_cargos_seleccionados)
                                  ->pluck('id')
                                  ->toArray();
            
            // 2. Aplicar el filtro a las postulaciones usando los IDs obtenidos
            if (!empty($vacante_ids)) {
                $query->whereIn('vacante_id', $vacante_ids);
            } else {
                $query->whereRaw('1 = 0'); 
            }
        }

        // Otros filtros directos
        foreach (['estado_postulacion_id', 'fuente_id', 'usuario_id'] as $filtro) {
            if (!empty($this->filters[$filtro])) {
                $query->where($filtro, $this->filters[$filtro]);
            }
        }

        // Rango de fechas
        if (!empty($this->filters['fecha_inicio']) && !empty($this->filters['fecha_fin'])) {
            $query->whereBetween('fecha_postulacion', [$this->filters['fecha_inicio'], $this->filters['fecha_fin']]);
        }

        return $query;
    }

    public function render()
    {
        $postulaciones = $this->consultarPostulaciones()
            ->orderByDesc('id')
            ->paginate(10);

        // 🔸 Agrupar vacantes por nombre (para filtros)
        $vacantesAgrupadas = Vacante::select('id', 'cargo')
            ->where('estado', 1) // solo activas
            ->orderBy('cargo')
            ->get()
            ->groupBy('cargo');

        // 🔸 Obtener todas las vacantes activas (para formularios)
        $vacantes = Vacante::where('estado', 1)
            ->orderBy('cargo')
            ->get();

        return view('livewire.reclutamiento.procesos.crud-postulacion', [
            'postulaciones' => $postulaciones,
            'postulantes' => Postulante::where('estado', 1)->orderBy('nombre')->get(),
            'vacantesAgrupadas' => $vacantesAgrupadas,
            'vacantes' => $vacantes,
            'estados' => EstadoPostulacion::activos()->orderBy('nombre')->get(),
            'fuentes' => FuenteReclutamiento::activos()->orderBy('nombre')->get(),
            'usuarios' => Usuario::activos()->orderBy('nombre')->get(),
        ]);
    }

    public function abrirDocumentos($postulacionId)
    {
        return redirect()->route('reclutamiento.postulaciones.documentos', $postulacionId);
    }
}