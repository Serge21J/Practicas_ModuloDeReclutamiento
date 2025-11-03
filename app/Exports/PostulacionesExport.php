<?php

namespace App\Exports;

use App\Models\Postulacion;
use App\Models\Vacante;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PostulacionesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public $filtros;

    public function __construct($filtros = [])
    {
        $this->filtros = $filtros;
    }

    public function collection()
    {
        $query = Postulacion::with(['postulante', 'vacante', 'estadoPostulacion', 'fuente', 'usuarioRegistro']);

        if (!empty($this->filtros['postulante'])) {
            $valor = $this->filtros['postulante'];
            $query->whereHas('postulante', function ($q) use ($valor) {
                $q->where('nombre', 'like', "%$valor%")
                    ->orWhere('apellido', 'like', "%$valor%")
                    ->orWhere('dni', 'like', "%$valor%");
            });
        }

        if (!empty($this->filtros['vacantes'])) {
            $nombresCargos = $this->filtros['vacantes'];
            $vacanteIds = Vacante::whereIn('cargo', $nombresCargos)->pluck('id')->toArray();

            if (!empty($vacanteIds)) {
                $query->whereIn('vacante_id', $vacanteIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        foreach (['estado_postulacion_id', 'fuente_id', 'usuario_id'] as $campo) {
            if (!empty($this->filtros[$campo])) {
                $query->where($campo, $this->filtros[$campo]);
            }
        }

        if (!empty($this->filtros['fecha_inicio']) && !empty($this->filtros['fecha_fin'])) {
            $query->whereBetween('fecha_postulacion', [
                $this->filtros['fecha_inicio'],
                $this->filtros['fecha_fin'],
            ]);
        }

        return $query->orderBy('fecha_postulacion', 'desc')->get();
    }

    public function map($p): array
    {
        return [
            $p->id,
            $p->postulante->nombre ?? '—',
            $p->postulante->apellido ?? '—',
            $p->postulante->dni ?? '—',
            $p->vacante->cargo ?? '—',
            $p->estadoPostulacion->nombre ?? '—',
            $p->fuente->nombre ?? '—',
            optional($p->usuarioRegistro)->nombre ?? '—',
            $p->fecha_postulacion,
            $p->observaciones ?? '—',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Apellido',
            'DNI',
            'Vacante',
            'Estado',
            'Fuente',
            'Responsable',
            'Fecha Postulación',
            'Observaciones',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'], 
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0D6EFD'],
                ],
            ],
        ];
    }
}
