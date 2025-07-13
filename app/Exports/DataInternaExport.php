<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DataInternaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $registros;

    public function __construct($registros)
    {
        $this->registros = $registros;
    }

    public function collection()
    {
        return $this->registros;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombres',
            'Celular',
            'Nro Referencia',
            'Programa',
            'Mención',
            'Periodo',
            'Asesor de Venta',
            'Sede',
            'Fecha Recepción',
            'Leyenda',
            'Observación',
            'Origen',
        ];
    }

    public function map($registro): array
    {
        return [
            $registro->id,
            $registro->nombres,
            $registro->celular,
            $registro->nro_referencia ?? '-',
            $registro->programa->nombre ?? '-',
            $registro->mencion->nombre ?? '-',
            $registro->periodo->periodo ?? '-', // si tienes relación periodo
            $registro->asesorVenta->name ?? '-', // si `a_venta` relaciona a users
            $registro->sede ?? '-',
            optional($registro->fecha_recepcion)->format('d/m/Y H:i'),
            $registro->leyenda ?? '-',
            $registro->observacion ?? '-',
            $registro->origen ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Primera fila en negrita
        ];
    }
}
