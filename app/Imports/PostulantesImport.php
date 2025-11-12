<?php

namespace App\Imports;

use App\Models\Postulante;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PostulantesImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public function model(array $row)
    {
        if ($this->filaVacia($row)) {
            return null;
        }

        $fecha = null;
        if (!empty($row['fecha_nacimiento'])) {
            if (is_numeric($row['fecha_nacimiento'])) {
                $fecha = ExcelDate::excelToDateTimeObject($row['fecha_nacimiento'])->format('Y-m-d');
            } else {
                $fecha = date('Y-m-d', strtotime($row['fecha_nacimiento']));
            }
        }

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

    /**
     * Determina si una fila está completamente vacía
     */
    private function filaVacia(array $row): bool
    {
        foreach ($row as $valor) {
            if (!empty($valor) && trim($valor) !== '') {
                return false;
            }
        }
        return true;
    }

    public function rules(): array
    {
        return [
            '*.nombre' => ['required', 'regex:/^[\pL\s]+$/u', 'min:3', 'max:100'],
            '*.apellido' => ['required', 'regex:/^[\pL\s]+$/u', 'min:3', 'max:100'],
            '*.dni' => ['required', 'digits:8', Rule::unique('postulantes', 'dni')],
            '*.email' => ['required', 'email', Rule::unique('postulantes', 'email')],
            '*.telefono' => ['required', 'digits_between:7,15'],
            '*.direccion' => ['required', 'string', 'min:5', 'max:150'],
            '*.fecha_nacimiento' => ['required', 'date'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.nombre.required' => 'El nombre es obligatorio.',
            '*.nombre.regex' => 'El nombre solo puede contener letras y espacios.',
            '*.nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            '*.nombre.max' => 'El nombre no puede superar los 100 caracteres.',

            '*.apellido.required' => 'El apellido es obligatorio.',
            '*.apellido.regex' => 'El apellido solo puede contener letras y espacios.',
            '*.apellido.min' => 'El apellido debe tener al menos 3 caracteres.',
            '*.apellido.max' => 'El apellido no puede superar los 100 caracteres.',

            '*.dni.required' => 'El DNI es obligatorio.',
            '*.dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            '*.dni.unique' => 'Ya existe un postulante con este DNI.',

            '*.email.required' => 'El correo electrónico es obligatorio.',
            '*.email.email' => 'Debes ingresar un correo electrónico válido.',
            '*.email.unique' => 'Ya existe un postulante con este correo electrónico.',

            '*.telefono.required' => 'El número de teléfono es obligatorio.',
            '*.telefono.digits_between' => 'El teléfono debe tener entre 7 y 15 dígitos.',

            '*.direccion.required' => 'La dirección es obligatoria.',
            '*.direccion.min' => 'La dirección debe tener al menos 5 caracteres.',
            '*.direccion.max' => 'La dirección no puede superar los 150 caracteres.',

            '*.fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            '*.fecha_nacimiento.date' => 'La fecha de nacimiento debe tener un formato válido (YYYY-MM-DD).',
        ];
    }
}
