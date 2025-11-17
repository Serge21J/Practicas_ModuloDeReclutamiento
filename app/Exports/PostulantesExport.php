<?php

namespace App\Exports;

use App\Models\Postulante;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PostulantesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public $inicio;
    public $fin;

    public function __construct($inicio = null, $fin = null)
    {
        $this->inicio = $inicio;
        $this->fin = $fin;
    }

    public function collection()
    {
        return Postulante::query()
            ->when($this->inicio && $this->fin, function ($query) {
                $query->whereBetween('created_at', [
                    $this->inicio . ' 00:00:00',
                    $this->fin . ' 23:59:59'
                ]);
            })
            ->orderBy('id', 'desc')
            ->get();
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
            'Fecha de Registro',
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
            Carbon::parse($postulante->fecha_nacimiento)->format('d/m/Y'),
            $postulante->estado == 1 ? 'Activo' : 'Inactivo',
            Carbon::parse($postulante->created_at)->format('d/m/Y H:i'),
        ];
    }

    /**
     * Estilos aplicados al Excel.
     */
    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);

        $sheet->getStyle('A1:J1')->getAlignment()->setHorizontal('center');

        $sheet->getStyle('A1:J1')->getFill()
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
