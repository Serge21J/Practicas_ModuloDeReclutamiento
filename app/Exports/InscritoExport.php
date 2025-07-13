<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InscritoExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
            'Fecha de Inscripcion',
            'DNI',
            'Nombres',
            'Apellidos',
            'Celular',
            'Ubigeo',
            'Sexo',
            'Fecha Nac.',
            'Estado Civil',
            'Correo',
            'Programa',
            'Mención',
            'Modalidad',
            'Mención Bachiller',
            'Año Bachiller',
            'Universidad',
            'Sede',
            'Asesor Venta',
            'Título',
            'Mención Título',
            'Nivel',
            'Especialidad',
            'Institución Labora',
            'Condición',
            'Habilidades Diferentes',
            'Tiempo Estudios',
            'LN País',
            'LN Dpto',
            'LN Provincia',
            'LN Distrito',
            'LR País',
            'LR Dpto',
            'LR Provincia',
            'LR Distrito',
            'LR Dirección',
            'Doc DNI',
            'Doc Foto',
            'Doc Dec. Jur.',
            'Doc Dec. Jur. Modalidad',
            'Doc Certificado',
            'Doc Bachiller',
            'Doc SUNEDU Bachiller',
            'Doc Título',
            'Doc SUNEDU Título',
            'Credenciales',
            'Rindio Examen',
            'Fecha de Examen de Admision',
            'Puntaje',
            'Constancia Ingreso',
            'Observación Prevalida',
            'Estado Prevalida',
            'Asesor Postventa',
            'Periodo',
        ];
    }

    public function map($inscrito): array
    {
        return [
            $inscrito->id,
            $inscrito->fecha ?? '-',
            $inscrito->interesado->dni ?? '-',
            $inscrito->interesado->nombres ?? '-',
            $inscrito->interesado->apellidos ?? '-',
            $inscrito->interesado->celular ?? '-',
            $inscrito->ubigeo ?? '-',
            $inscrito->sexo ?? '-',
            $inscrito->fecha_nac ?? '-',
            $inscrito->estado_civil ?? '-',
            $inscrito->correo ?? '-',
            $inscrito->programa->nombre ?? '-',
            $inscrito->mencion->nombre ?? '-',
            $inscrito->modalidad ?? '-',
            $inscrito->mencion_bachiller ?? '-',
            $inscrito->ano_bachiller ?? '-',
            $inscrito->universidad ?? '-',
            $inscrito->sede ?? '-',
            $inscrito->asesorVenta->name ?? '-',
            $inscrito->titulo ?? '-',
            $inscrito->mencion_titulo ?? '-',
            $inscrito->nivel ?? '-',
            $inscrito->especialidad ?? '-',
            $inscrito->institucion_labora ?? '-',
            $inscrito->condicion ?? '-',
            $inscrito->habilidades_diferentes ?? '-',
            $inscrito->tiempo_estudios ?? '-',
            $inscrito->ln_pais ?? '-',
            $inscrito->ln_departamento ?? '-',
            $inscrito->ln_provincia ?? '-',
            $inscrito->ln_distrito ?? '-',
            $inscrito->lr_pais ?? '-',
            $inscrito->lr_departamento ?? '-',
            $inscrito->lr_provincia ?? '-',
            $inscrito->lr_distrito ?? '-',
            $inscrito->lr_direccion ?? '-',
            $inscrito->doc_dni ? env('DOMINIO_APP') . $inscrito->doc_dni : '-',
            $inscrito->doc_foto ? env('DOMINIO_APP') . $inscrito->doc_foto : '-',
            $inscrito->doc_dec_jur ? env('DOMINIO_APP') . $inscrito->doc_dec_jur : '-',
            $inscrito->doc_dec_jur_modalidad ? env('DOMINIO_APP') . $inscrito->doc_dec_jur_modalidad : '-',
            $inscrito->doc_certificado ? env('DOMINIO_APP') . $inscrito->doc_certificado : '-',
            $inscrito->doc_bachiller ? env('DOMINIO_APP') . $inscrito->doc_bachiller : '-',
            $inscrito->doc_sunedu_bachiller ? env('DOMINIO_APP') . $inscrito->doc_sunedu_bachiller : '-',
            $inscrito->doc_titulo ? env('DOMINIO_APP') . $inscrito->doc_titulo : '-',
            $inscrito->doc_sunedu_titulo ? env('DOMINIO_APP') . $inscrito->doc_sunedu_titulo : '-',
            $inscrito->credenciales ? env('DOMINIO_APP') . $inscrito->credenciales : '-',
            $inscrito->rindio_examen ? 'Sí' : 'No',
            $inscrito->periodoEvento?->fecha ? \Carbon\Carbon::parse($inscrito->periodoEvento->fecha)->format('d/m/Y') : '-',
            $inscrito->puntaje ?? '-',
            $inscrito->constancia_ingreso ? env('DOMINIO_APP') . $inscrito->constancia_ingreso : '-',
            $inscrito->pv_observacion ?? '-',
            $inscrito->pv_estado ?? '-',
            $inscrito->asesorPostVenta->name ?? '-',
            $inscrito->periodo->periodo ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
