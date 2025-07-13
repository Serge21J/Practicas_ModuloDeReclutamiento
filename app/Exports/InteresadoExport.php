<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InteresadoExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $interesados;

    public function __construct($interesados)
    {
        $this->interesados = $interesados;
    }

    public function collection()
    {
        return $this->interesados;
    }

    // Definir encabezados de columnas
    public function headings(): array
    {
        return [
            'ID',
            'Nombres',
            'Apellidos',
            'DNI',
            'Celular',
            'Nro Referencia',
            'Programa',
            'Mención',
            'Periodo',
            'Sede',
            'Asesor',
            'Fecha',
            'Leyenda',
            'Observación'
        ];
    }

    // Mapear los datos que quieres exportar
    public function map($interesado): array
    {
        return [
            $interesado->id,
            $interesado->nombres,
            $interesado->apellidos,
            $interesado->dni,
            $interesado->celular,
            $interesado->nro_referencia,
            optional($interesado->programa)->nombre,
            optional($interesado->mencion)->nombre,
            optional($interesado->periodo)->periodo ?? '', // si tienes relación periodo
            $interesado->sede,
            optional($interesado->asesorVenta)->name ?? '', // nombre del asesor
            $interesado->fecha ? $interesado->fecha->format('d/m/Y') : '',
            $interesado->leyenda,
            $interesado->observacion
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Primera fila en negrita
        ];
    }
}
