<?php

namespace App\Livewire\Reclutamiento\Procesos;

use App\Models\Postulante;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

// AGREGADOS PARA IMPORTAR EXCEL
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PostulantesImport;
use Maatwebsite\Excel\Validators\ValidationException;

// AGREGADOS PARA EXPORTAR EXCEL Y PDF
use App\Exports\PostulantesExport;
// use Barryvdh\DomPDF\Facade\Pdf;


class CrudPostulante extends Component
{
    use WithPagination, WithFileUploads;

    public $postulante_id;
    public $nombre, $apellido, $dni, $email, $telefono, $direccion, $fecha_nacimiento, $estado = 1;
    public $search = '';
    public $isModalOpen = false;

    public $archivoExcel;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $postulantes = Postulante::query()
            ->where(function ($query) {
                $query->where('nombre', 'like', "%{$this->search}%")
                    ->orWhere('apellido', 'like', "%{$this->search}%")
                    ->orWhere('dni', 'like', "%{$this->search}%");
            })
            ->when($this->fecha_inicio && $this->fecha_fin, function ($query) {
                $query->whereBetween('created_at', [
                    $this->fecha_inicio . ' 00:00:00',
                    $this->fecha_fin . ' 23:59:59'
                ]);
            })
            ->whereNull('deleted_at')
            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('livewire.reclutamiento.procesos.crud-postulante', [
            'postulantes' => $postulantes,
        ]);
    }

    public function openModal()
    {
        $this->resetFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetFields()
    {
        $this->reset([
            'postulante_id',
            'nombre',
            'apellido',
            'dni',
            'email',
            'telefono',
            'direccion',
            'fecha_nacimiento',
            'estado',
        ]);
        $this->resetErrorBag();
    }

    protected function rules()
    {
        $hoy = now()->toDateString();
        $mayorDeEdad = now()->subYears(18)->toDateString();
        $edadMaxima = now()->subYears(100)->toDateString();

        return [
            'nombre' => ['required', 'regex:/^[\pL\s]+$/u', 'min:3', 'max:100'],
            'apellido' => ['required', 'regex:/^[\pL\s]+$/u', 'min:3', 'max:100'],

            'dni' => [
                'required',
                'digits:8',
                Rule::unique('postulantes', 'dni')->ignore($this->postulante_id),
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('postulantes', 'email')->ignore($this->postulante_id),
            ],

            'telefono' => ['required', 'digits_between:7,15'],

            'direccion' => ['required', 'string', 'min:5', 'max:150'],

            'fecha_nacimiento' => [
                'required',
                'date',
                "before_or_equal:$mayorDeEdad",
                "after_or_equal:$edadMaxima",
            ],
        ];
    }

    protected $messages = [
    'nombre.required' => 'El nombre es obligatorio.',
    'nombre.regex' => 'El nombre solo puede contener letras.',

    'apellido.required' => 'El apellido es obligatorio.',
    'apellido.regex' => 'El apellido solo puede contener letras.',

    'dni.required' => 'El DNI es obligatorio.',
    'dni.digits' => 'El DNI debe tener 8 dígitos.',
    'dni.unique' => 'El DNI ya está registrado.',

    'email.required' => 'El correo es obligatorio.',
    'email.email' => 'Debe ingresar un correo válido.',
    'email.unique' => 'El correo ya está registrado.',

    'telefono.required' => 'El teléfono es obligatorio.',
    'telefono.digits_between' => 'El teléfono debe tener entre 7 y 15 dígitos.',

    'direccion.required' => 'La dirección es obligatoria.',

    'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
    'fecha_nacimiento.date' => 'Debe ingresar una fecha válida.',
    'fecha_nacimiento.before_or_equal' => 'El postulante debe tener al menos 18 años para poder trabajar.',
    'fecha_nacimiento.after_or_equal' => 'La fecha de nacimiento es demasiado antigua. Ingrese una fecha realista.',
    ];

    public function save()
    {
        $this->validate();

        Postulante::updateOrCreate(
            ['id' => $this->postulante_id],
            [
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
                'dni' => $this->dni,
                'email' => $this->email,
                'telefono' => $this->telefono,
                'direccion' => $this->direccion,
                'fecha_nacimiento' => $this->fecha_nacimiento,
                'estado' => $this->estado,
            ]
        );

        session()->flash('message', $this->postulante_id
            ? ' Postulante actualizado correctamente.'
            : ' Postulante creado exitosamente.');

        $this->closeModal();
        $this->resetFields();
    }

    // Editar
    public function edit($id)
    {
        $postulante = Postulante::findOrFail($id);

        $this->postulante_id = $postulante->id;
        $this->nombre = $postulante->nombre;
        $this->apellido = $postulante->apellido;
        $this->dni = $postulante->dni;
        $this->email = $postulante->email;
        $this->telefono = $postulante->telefono;
        $this->direccion = $postulante->direccion;
        $this->fecha_nacimiento = $postulante->fecha_nacimiento;
        $this->estado = $postulante->estado;

        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        $postulante = Postulante::findOrFail($id);
        $postulante->delete();

        session()->flash('message', ' Postulante eliminado correctamente.');
    }

    public $importErrors = [];
    public $showImportModal = false;

    protected $rulesExcel = [
        'archivoExcel' => 'required|mimes:xlsx,xls,csv',
    ];

    public function openImportModal()
    {
        $this->reset(['archivoExcel', 'importErrors']);
        $this->showImportModal = true;
    }

    public function closeImportModal()
    {
        $this->reset(['archivoExcel', 'importErrors']);
        $this->showImportModal = false;
    }

    public function importarExcel()
    {
        $this->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new PostulantesImport(), $this->archivoExcel->getRealPath());

            session()->flash('message', 'Importación completada correctamente.');
            $this->closeImportModal();
        } catch (ValidationException $e) {

            $this->importErrors = collect($e->failures())->map(function ($failure) {
                return [
                    'row' => $failure->row(),
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            })->toArray();

            session()->flash('error', 'Error en la importación. Corrige los datos indicados e inténtalo nuevamente.');
        } catch (\Throwable $e) {

            session()->flash('error', 'Ocurrió un error inesperado durante la importación: ' . $e->getMessage());
        }

        $this->reset('archivoExcel');
    }


    public function exportExcel()
    {
        return Excel::download(new PostulantesExport($this->fecha_inicio, $this->fecha_fin),
    'postulantes_filtrados.xlsx');
    }


    public $fechaInicio;
    public $fechaFin;

    public function exportPDF()
    {
        $query = Postulante::orderBy('id', 'desc');

        if ($this->fecha_inicio && $this->fecha_fin) {
            $query->whereBetween('created_at', [
                $this->fecha_inicio . ' 00:00:00',
                $this->fecha_fin . ' 23:59:59'
            ]);
        }

        $postulantes = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'reclutamiento.reportes.postulantes',
            ['postulantes' => $postulantes]
        )->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'postulantes_filtrados.pdf'
        );
    }


    public $fecha_inicio;
    public $fecha_fin;
    public $totalPostulantesRango = 0;

    public function updatedFechaInicio()
    {
        $this->actualizarConteo();
    }

    public function updatedFechaFin()
    {
        $this->actualizarConteo();
    }

    public function actualizarConteo()
    {
        if (!$this->fecha_inicio || !$this->fecha_fin) {
            $this->totalPostulantesRango = 0;
            return;
        }

        $this->totalPostulantesRango = Postulante::whereBetween(
            'created_at',
            [$this->fecha_inicio . ' 00:00:00', $this->fecha_fin . ' 23:59:59']
        )->count();
    }

}
