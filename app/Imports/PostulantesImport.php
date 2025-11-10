<?php

namespace App\Imports;

use App\Models\Postulante;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PostulantesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        // Evitar filas vacías
        if (!isset($row['nombre']) || empty($row['nombre'])) {
            return null;
        }

        // Conversión de fecha
        $fecha = null;
        if (!empty($row['fecha_nacimiento'])) {
            if (is_numeric($row['fecha_nacimiento'])) {
                $fecha = ExcelDate::excelToDateTimeObject($row['fecha_nacimiento'])->format('Y-m-d');
            } else {
                $fecha = date('Y-m-d', strtotime($row['fecha_nacimiento']));
            }
        }

        // Conversión de estado a entero
        $estado = match (strtolower(trim($row['estado'] ?? 'activo'))) {
            'activo' => 1,
            'inactivo' => 0,
            default => 1,
        };

        return new Postulante([
            'nombre'           => $row['nombre'],
            'apellido'         => $row['apellido'],
            'dni'              => $row['dni'],
            'email'            => $row['email'],
            'telefono'         => $row['telefono'],
            'direccion'        => $row['direccion'],
            'fecha_nacimiento' => $fecha,
            'estado'           => $estado,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.nombre' => ['required', 'regex:/^[\pL\s]+$/u', 'min:3', 'max:100'],
            '*.apellido' => ['required', 'regex:/^[\pL\s]+$/u', 'min:3', 'max:100'],
            '*.dni' => ['required', 'digits:8', Rule::unique('postulantes', 'dni')],
            '*.email' => ['required', 'email', Rule::unique('postulantes', 'email')],
            '*.telefono' => ['required', 'digits_between:7,9'],
            '*.direccion' => ['required', 'string', 'min:5', 'max:150'],
            '*.fecha_nacimiento' => ['required', 'date'],
        ];
    }
}
