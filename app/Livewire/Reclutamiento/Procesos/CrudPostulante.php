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

class CrudPostulante extends Component
{
    use WithPagination, WithFileUploads;

    public $postulante_id;
    public $nombre, $apellido, $dni, $email, $telefono, $direccion, $fecha_nacimiento, $estado = 1;
    public $search = '';
    public $isModalOpen = false;

    // Campo para importar Excel
    public $archivoExcel;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $postulantes = Postulante::where(function ($query) {
            $query->where('nombre', 'like', "%{$this->search}%")
                ->orWhere('apellido', 'like', "%{$this->search}%")
                ->orWhere('dni', 'like', "%{$this->search}%");
        })
            ->whereNull('deleted_at')
            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('livewire.reclutamiento.procesos.crud-postulante', [
            'postulantes' => $postulantes,
        ]);
    }

    // Modales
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

    // Reglas de validación
    protected function rules()
    {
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
            'telefono' => ['required', 'digits_between:7,9'],
            'direccion' => ['required', 'string', 'min:5', 'max:150'],
            'fecha_nacimiento' => ['required', 'date'],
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
        'telefono.digits_between' => 'El teléfono debe tener entre 7 y 9 dígitos.',
        'direccion.required' => 'La dirección es obligatoria.',
        'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
    ];

    // Guardar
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

    // Eliminar
    public function delete($id)
    {
        $postulante = Postulante::findOrFail($id);
        $postulante->delete();

        session()->flash('message', ' Postulante eliminado correctamente.');
    }

    // Importar Excel
    protected $rulesExcel = [
        'archivoExcel' => 'required|mimes:xlsx,csv',
    ];

    public $importErrors = [];
    public $showImportModal = false;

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

        $import = new PostulantesImport();
        Excel::import($import, $this->archivoExcel->getRealPath());

        if (method_exists($import, 'failures') && $import->failures()->isNotEmpty()) {
            $this->importErrors = $import->failures()->map(function ($failure) {
                return [
                    'row' => $failure->row(),
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            })->toArray();

            session()->flash('error', 'Algunos registros no se importaron. Revisa los errores.');
        } else {
            $this->importErrors = [];
            session()->flash('message', 'Importación completada correctamente.');
            $this->closeImportModal();
        }

        $this->reset('archivoExcel');
    }

}
