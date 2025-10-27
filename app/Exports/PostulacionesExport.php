<?php

namespace App\Exports;

use App\Models\Postulacion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PostulacionesExport implements FromCollection, WithHeadings, WithMapping
{
    public $filtros;

    public function __construct($filtros = [])
    {
        $this->filtros = $filtros;
    }

    public function collection()
    {
        $query = Postulacion::with(['postulante', 'vacante', 'estadoPostulacion', 'fuente']);

        if (!empty($this->filtros['vacante_id'])) {
            $query->where('vacante_id', $this->filtros['vacante_id']);
        }

        if (!empty($this->filtros['estado_postulacion_id'])) {
            $query->where('estado_postulacion_id', $this->filtros['estado_postulacion_id']);
        }

        if (!empty($this->filtros['fuente_id'])) {
            $query->where('fuente_id', $this->filtros['fuente_id']);
        }

        if (!empty($this->filtros['fecha_inicio']) && !empty($this->filtros['fecha_fin'])) {
            $query->whereBetween('fecha_postulacion', [$this->filtros['fecha_inicio'], $this->filtros['fecha_fin']]);
        }

        return $query->orderBy('fecha_postulacion', 'desc')->get();
    }

    public function map($postulacion): array
    {
        return [
            $postulacion->id,
            $postulacion->postulante->nombre ?? '—',
            $postulacion->vacante->cargo ?? '—',
            $postulacion->estadoPostulacion->nombre ?? '—',
            $postulacion->fuente->nombre ?? '—',
            $postulacion->fecha_postulacion,
            $postulacion->observaciones,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Postulante',
            'Vacante',
            'Estado',
            'Fuente',
            'Fecha Postulación',
            'Observaciones',
        ];
    }
}
