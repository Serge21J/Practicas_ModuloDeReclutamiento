<?php

namespace App\Exports;

use App\Models\Postulante;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PostulantesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
     * Retorna la colección de postulantes.
     */
    public function collection()
    {
        return Postulante::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Apellido',
            'DNI',
            'Correo',
            'Teléfono',
            'Dirección',
            'Fecha de Nacimiento',
            'Estado',
        ];
    }

    public function map($postulante): array
    {
        return [
            $postulante->id,
            $postulante->nombre,
            $postulante->apellido,
            $postulante->dni,
            $postulante->email,
            $postulante->telefono,
            $postulante->direccion,
            \Carbon\Carbon::parse($postulante->fecha_nacimiento)->format('d/m/Y'),
            $postulante->estado == 1 ? 'Activo' : 'Inactivo',
        ];
    }

    /**
     * Aplica estilos al Excel.
     */
    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);

        $sheet->getStyle('A1:I1')->getAlignment()->setHorizontal('center');

        $sheet->getStyle('A1:I1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9D9D9');

        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        return [];
    }
}
