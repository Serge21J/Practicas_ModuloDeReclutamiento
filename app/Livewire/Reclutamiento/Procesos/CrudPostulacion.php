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

    public $postulacion_id, $postulante_id, $vacante_id, $estado_postulacion_id;
    public $fuente_id, $usuario_id, $fecha_postulacion, $observaciones;

    public $filtro_postulante = '';
    public $sugerenciasPostulantes;
    public $filtro_vacantes = [];
    public $filtro_estado_id = '';
    public $filtro_fuente_id = '';
    public $filtro_usuario_id = '';
    public $fecha_inicio, $fecha_fin;
    public $filters = [];

    public $isModalOpen = false;
    public $modoEdicion = false;
    public $historial = [];
    public $postulanteSeleccionado = null;

    // PROPIEDADES DEL DASHBOARD
    public $tasa_aprobados = 0;
    public $tasa_rechazados = 0;
    public $top_fuentes_efectivas = [];
    public $grafico_tipo = 'barras';
    public $grafico_data = [];

    protected $rules = [
        'postulante_id' => 'required|exists:postulantes,id',
        'vacante_id' => 'required|exists:vacantes,id',
        'estado_postulacion_id' => 'required|exists:estado_postulacions,id',
        'fuente_id' => 'required|exists:fuentes_reclutamiento,id',
        'usuario_id' => 'required|exists:usuarios,id',
        'fecha_postulacion' => 'required|date',
        'observaciones' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'postulante_id.required' => 'Debe seleccionar un postulante.',
        'vacante_id.required' => 'Debe seleccionar una vacante.',
        'estado_postulacion_id.required' => 'Debe seleccionar el estado de la postulación.',
        'fuente_id.required' => 'Debe seleccionar la fuente de reclutamiento.',
        'usuario_id.required' => 'Debe seleccionar el usuario que registra la postulación.',
        'fecha_postulacion.required' => 'Debe indicar la fecha de postulación.',
    ];

    public function mount()
    {
        $this->sugerenciasPostulantes = collect();
    }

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

        if ($isNew) {
            $vacante = Vacante::findOrFail($this->vacante_id);
            
            if ($vacante->vacantes_ocupadas >= $vacante->cantidad_vacantes) {
                session()->flash('error', 'No hay cupos disponibles para esta vacante.');
                return;
            }
        }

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

        $this->actualizarEstadoVacantes($postulacion);
        $this->actualizarVacantesOcupadas($postulacion);

        $this->calcularDashboardMetricas(); 

        session()->flash('message', $isNew ? 'Postulación registrada correctamente.' : 'Postulación actualizada correctamente.');
        $this->resetCampos();
        $this->closeModal();
    }

    private function actualizarEstadoVacantes($postulacion)
    {
        $nuevoEstado = $postulacion->estado_postulacion_id;
        $nuevoOcupa = in_array($nuevoEstado, [2, 4, 5]);

        $estadoAnterior = $postulacion->getOriginal('estado_postulacion_id');
        $ocupabaAntes = $estadoAnterior ? in_array($estadoAnterior, [2, 4, 5]) : false;

        $vacante = $postulacion->vacante()->lockForUpdate()->first();

        if ($vacante) {
            if ($nuevoOcupa && !$ocupabaAntes) {
                $vacante->vacantes_ocupadas = min(
                    $vacante->vacantes_ocupadas + 1,
                    $vacante->cantidad_vacantes
                );
            }

            if ($ocupabaAntes && !$nuevoOcupa) {
                $vacante->vacantes_ocupadas = max(
                    $vacante->vacantes_ocupadas - 1,
                    0
                );
            }

            $vacante->save();

            if ($vacante->vacantes_ocupadas >= $vacante->cantidad_vacantes && $vacante->estado != 2) {
                $vacante->update(['estado' => 2]); // Cerrada
            } elseif ($vacante->vacantes_ocupadas < $vacante->cantidad_vacantes && $vacante->estado == 2) {
                $vacante->update(['estado' => 1]); // Activa
            }
        }

        if ($postulacion->wasChanged('vacante_id') && $postulacion->getOriginal('vacante_id')) {

            $vacanteAnterior = Vacante::lockForUpdate()->find(
                $postulacion->getOriginal('vacante_id')
            );

            if ($vacanteAnterior) {
                if ($ocupabaAntes) {
                    $vacanteAnterior->vacantes_ocupadas =
                        max($vacanteAnterior->vacantes_ocupadas - 1, 0);
                    $vacanteAnterior->save();
                }

                if (
                    $vacanteAnterior->vacantes_ocupadas < $vacanteAnterior->cantidad_vacantes &&
                    $vacanteAnterior->estado == 2
                ) {
                    $vacanteAnterior->update(['estado' => 1]);
                }
            }
        }
    }

    private function actualizarVacantesOcupadas($postulacion)
    {
        $vacante = $postulacion->vacante;

        if (!$vacante) return;

        $ocupadas = Postulacion::where('vacante_id', $vacante->id)
            ->whereIn('estado_postulacion_id', [2, 4, 5]) // Evaluado o Aprobado o Contratado
            ->count();

        $vacante->update(['vacantes_ocupadas' => $ocupadas]);
    }

    public function updatedFiltroPostulante($value)
    {
        $value = trim($value);

        if (strlen($value) < 2) {
            $this->sugerenciasPostulantes = collect();
            return;
        }
        if (is_numeric($value)) {
            $this->sugerenciasPostulantes = Postulante::where('estado', 1)
                ->where('dni', 'like', "%$value%")
                ->orderBy('dni')
                ->limit(8)
                ->get();
        }
        else {
            $this->sugerenciasPostulantes = Postulante::where('estado', 1)
                ->where(function ($q) use ($value) {
                    $q->where('nombre', 'like', "%$value%")
                    ->orWhere('apellido', 'like', "%$value%");
                })
                ->orderBy('nombre')
                ->limit(8)
                ->get();
        }
    }

    public function seleccionarPostulante($id)
    {
        $postulante = Postulante::find($id);

        if ($postulante) {
            $this->postulante_id = $postulante->id;

            $this->filtro_postulante = $postulante->nombre . ' ' . $postulante->apellido;
        }

        $this->sugerenciasPostulantes = collect();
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

    public function eliminar($id)
    {
        $postulacion = Postulacion::findOrFail($id);
        $vacante = $postulacion->vacante;
        
        $postulacion->delete();
        
        if ($vacante) {
            $vacante->refresh();
            
            if ($vacante->estado == 2 && $vacante->vacantes_ocupadas < $vacante->cantidad_vacantes) {
                $vacante->update(['estado' => 1]);
            }
        }
        
        $this->calcularDashboardMetricas(); 
        $this->actualizarVacantesOcupadas($postulacion);


        session()->flash('message', 'Postulación eliminada correctamente.');
    }

    public function limpiarFiltros()
    {
        $this->reset([
            'filtro_postulante', 'filtro_vacantes', 'filtro_estado_id',
            'filtro_fuente_id', 'filtro_usuario_id', 'fecha_inicio', 'fecha_fin', 'filters'
        ]);
        $this->buscar(); 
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
        $this->resetPage();
        
        $this->calcularDashboardMetricas();
    }

    public function abrirDocumentos($postulacionId)
    {
        return redirect()->route('reclutamiento.postulaciones.documentos', $postulacionId);
    }


    public function exportarExcel()
    {
        return Excel::download(new PostulacionesExport($this->filters), 'postulaciones.xlsx');
    }

    public function exportarPDF()
    {
        $postulaciones = (new PostulacionesExport($this->filters))->collection();

        $html = File::get(resource_path('views/reclutamiento/reportes/postulaciones-pdf.blade.php'));
        $html = view()->make('reclutamiento.reportes.postulaciones-pdf', compact('postulaciones'))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'postulaciones.pdf');
    }

    public function verHistorial($postulanteId)
    {
        $this->postulanteSeleccionado = Postulante::find($postulanteId);
        $this->historial = Postulacion::with('vacante', 'estadoPostulacion')
            ->where('postulante_id', $postulanteId)
            ->orderBy('fecha_postulacion', 'desc')
            ->get();
        $this->dispatch('abrirHistorialModal');
    }

    private function consultarPostulaciones()
    {
        $query = Postulacion::with(['postulante', 'vacante', 'estadoPostulacion', 'fuente', 'usuarioRegistro']);

        if (!empty($this->filters['postulante'])) {
            $valor = $this->filters['postulante'];

            $query->whereHas('postulante', function ($q) use ($valor) {
                $q->where('nombre', 'like', "%$valor%")
                ->orWhere('apellido', 'like', "%$valor%")
                ->orWhere('dni', 'like', "%$valor%");
            });
        }

        if (!empty($this->filters['vacantes'])) {
            $nombres_cargos_seleccionados = $this->filters['vacantes'];
            
            $vacante_ids = Vacante::whereIn('cargo', $nombres_cargos_seleccionados)
                                    ->pluck('id')
                                    ->toArray();
            
            if (!empty($vacante_ids)) {
                $query->whereIn('vacante_id', $vacante_ids);
            } else {
                $query->whereRaw('1 = 0'); 
            }
        }

        foreach (['estado_postulacion_id', 'fuente_id', 'usuario_id'] as $filtro) {
            if (!empty($this->filters[$filtro])) {
                $query->where($filtro, $this->filters[$filtro]);
            }
        }

        if (!empty($this->filters['fecha_inicio']) && !empty($this->filters['fecha_fin'])) {
            $query->whereBetween('fecha_postulacion', [$this->filters['fecha_inicio'], $this->filters['fecha_fin']]);
        }

        return $query;
    }

    public function calcularDashboardMetricas()
    {
        $postulacionesFiltradas = $this->obtenerPostulacionesParaMetricas();
        
        $total = $postulacionesFiltradas->count();

        $this->calcularTasaAprobadosRechazados($postulacionesFiltradas, $total);

        $this->calcularTopFuentesEfectivas($postulacionesFiltradas);
        
        $this->calcularGraficoData($postulacionesFiltradas);
        
        // ** DISPATCH: Notifica al JavaScript para que actualice el Chart **
        $this->dispatch('dashboard-updated', data: $this->grafico_data, type: $this->grafico_tipo);
    }

    private function obtenerPostulacionesParaMetricas()
    {
        return $this->consultarPostulaciones()->get(); 
    }

    private function calcularTasaAprobadosRechazados($postulaciones, $total)
    {
        if ($total === 0) {
            $this->tasa_aprobados = 0;
            $this->tasa_rechazados = 0;
            return;
        }

        $aprobados = $postulaciones->filter(function ($p) {
            return in_array($p->estadoPostulacion->nombre, ['Contratado']);
        })->count();

        $rechazados = $postulaciones->filter(function ($p) {
            return in_array($p->estadoPostulacion->nombre, ['Rechazado']);
        })->count();

        $this->tasa_aprobados = round(($aprobados / $total) * 100, 2);
        $this->tasa_rechazados = round(($rechazados / $total) * 100, 2);
    }

    private function calcularTopFuentesEfectivas($postulaciones)
    {
        $contratados = $postulaciones->filter(function ($p) {
            return $p->estadoPostulacion->nombre === 'Contratado';
        });
        
        $agrupado = $contratados->groupBy('fuente.nombre')->map(function ($items, $nombreFuente) use ($postulaciones) {
            
            $contratadosCount = $items->count();
            
            $aprobadosCount = $postulaciones->filter(function($p) use ($nombreFuente) {
                return $p->fuente->nombre === $nombreFuente && in_array($p->estadoPostulacion->nombre, ['Aprobado', 'Contratado']);
            })->count();

            return [
                'fuente' => $nombreFuente,
                'contratados' => $contratadosCount,
                'aprobados' => $aprobadosCount,
            ];
        });

        $this->top_fuentes_efectivas = $agrupado->sortByDesc('contratados')
                                            ->sortByDesc('aprobados')
                                            ->sortBy('fuente')
                                            ->take(3)
                                            ->values()
                                            ->toArray();
    }

    public function calcularGraficoData($postulaciones)
    {
        if ($postulaciones instanceof \Illuminate\Database\Eloquent\Builder) {
            $postulaciones = $postulaciones->get();
        }
        
        $conteoPorEstado = $postulaciones->groupBy('estadoPostulacion.nombre')
            ->map(fn($item) => $item->count())
            ->sortDesc()
            ->toArray();

        $this->grafico_data = $conteoPorEstado;
        
        $this->dispatch('grafico-actualizado', data: $this->grafico_data, tipo: $this->grafico_tipo);
    }

    public function cambiarTipoGrafico(string $tipo)
    {
        if (!in_array($tipo, ['barras', 'pastel'])) {
            return;
        }
        
        $this->grafico_tipo = $tipo;
        
        $postulacionesFiltradas = $this->obtenerPostulacionesParaMetricas();
        $this->calcularGraficoData($postulacionesFiltradas);
        
        $this->dispatch('grafico-actualizado', 
            data: $this->grafico_data, 
            tipo: $this->grafico_tipo
        );
    }

    public function render()
    {
        // ** Inicialización para la PRIMERA carga **
        if (empty($this->filters)) {
            $this->filters = [
                'postulante' => $this->filtro_postulante,
                'vacantes' => $this->filtro_vacantes,
                'estado_postulacion_id' => $this->filtro_estado_id,
                'fuente_id' => $this->filtro_fuente_id,
                'usuario_id' => $this->filtro_usuario_id,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_fin' => $this->fecha_fin,
            ];
            $this->calcularDashboardMetricas(); 
        }

        $todasPostulaciones = $this->consultarPostulaciones()->get();
        $this->calcularGraficoData($todasPostulaciones);

        $postulaciones = $this->consultarPostulaciones()
            ->orderByDesc('id')
            ->paginate(10);

        $vacantesAgrupadas = Vacante::select('id', 'cargo')
            ->orderBy('cargo')
            ->get()
            ->groupBy('cargo');

        $vacantes = Vacante::orderBy('cargo')->get();

        $vacantesActivas = Vacante::where('estado', 1)
            ->orderBy('cargo')
            ->get();

        return view('livewire.reclutamiento.procesos.crud-postulacion', [
            'postulaciones' => $postulaciones,
            //'postulantes' => Postulante::where('estado', 1)->orderBy('nombre')->get(),
            'vacantesAgrupadas' => $vacantesAgrupadas,
            'vacantes' => $vacantes,
            'vacantesActivas' => Vacante::where('estado', 1)->orderBy('cargo')->get(),
            'estados' => EstadoPostulacion::activos()->orderBy('nombre')->get(),
            'fuentes' => FuenteReclutamiento::activos()->orderBy('nombre')->get(),
            'usuarios' => Usuario::activos()->orderBy('nombre')->get(),
        ]);
    }
}