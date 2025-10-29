<?php

namespace App\Http\Controllers\Reclutamiento;

use App\Http\Controllers\Controller;
use App\Models\Postulante;
use App\Models\ObservacionPostulacion;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function historialPostulante($id)
    {
        $postulante = Postulante::with([
            'postulaciones.vacante',
            'postulaciones.estadoPostulacion',
            'postulaciones.fuente',
            'postulaciones.evaluaciones',
            'postulaciones.entrevistas',
            'documentos'
        ])->findOrFail($id);

        $observaciones = ObservacionPostulacion::whereIn(
            'postulacion_id',
            $postulante->postulaciones->pluck('id')
        )->with('usuario')->get();

        $pdf = Pdf::loadView('reclutamiento.reportes.historial-postulante', [
            'postulante' => $postulante,
            'observaciones' => $observaciones
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('historial-postulante-' . $postulante->id . '.pdf');
    }
}
