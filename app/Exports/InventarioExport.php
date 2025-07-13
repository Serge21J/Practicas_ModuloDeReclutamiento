<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventarioExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $datos;

    public function __construct($datos)
    {
        $this->datos = $datos;
    }

     public function collection()
    {
        return $this->datos;
    }

    public function map($item): array
    {
        return [
            'codigo'        => $item->codigo,
            'cantidad'      => $item->cantidad,
            'clasificacion' => $item->clasificacion,
            'descripcion'   => $item->descripcion,
            'marca'         => $item->marca,
            'modelo'        => $item->modelo,
            'serie'         => $item->serie,
            'color'         => $item->color,
            'estado'        => $item->estado,
            'area'          => $item->area,
            'piso'          => $item->piso,
            'vida_util'     => $item->vida_util,
        ];
    }

    public function headings(): array
    {
        return [
            'Código',
            'Cantidad',
            'Clasificación',
            'Descripción',
            'Marca',
            'Modelo',
            'Serie',
            'Color',
            'Estado',
            'Área',
            'Piso',
            'Vida útil',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Primera fila en negrita
        ];
    }
}