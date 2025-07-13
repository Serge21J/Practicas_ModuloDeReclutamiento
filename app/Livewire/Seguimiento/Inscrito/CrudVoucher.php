<?php

namespace App\Livewire\Seguimiento\Inscrito;

use App\Models\Inscrito;
use App\Models\Interesado;
use Livewire\Component;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CrudVoucher extends Component
{
    use WithFileUploads;

    public $inscritoId;
    public $interesadoId;
    public $concepto; // inscripcion, matricula, primera_cuota
    public $openModal = false;
    public $modoEdicion = false;
    public $institucionNombre;

    public $voucherId;
    public $medio, $entidad, $fecha, $noperacion, $monto, $doc_voucher, $observacion;

    public $confirmarEliminacion = false;
    public $voucherAEliminar = null;

    public $ordenCampo = 'fecha'; // Por defecto ordenar por fecha
    public $ordenDireccion = 'desc'; // asc o desc
    
    public $modo;

    protected function rules()
    {
        $voucherId = $this->voucherId; // Asegúrate de tener este ID cargado en edición

        return [
            'medio' => 'required|string|max:100', // podrías usar 'in:Deposito,Transferencia,Yape,...' si son fijos
            'entidad' => 'required|string|max:100',
            'fecha' => 'required|date',
            'noperacion' => [
                'required',
                'string',
                Rule::unique('vouchers', 'noperacion')->ignore($this->voucherId),
            ],
            'monto' => 'required|numeric|min:0',
            'doc_voucher' => ($this->modoEdicion ? 'nullable' : 'required') . '|file|mimes:jpg,jpeg,png|max:5120',
            'observacion' => 'nullable|string|max:255',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function messages()
    {
        return [
            'medio.required' => 'El campo medio es obligatorio.',
            'medio.string' => 'El medio debe ser un texto válido.',
            'medio.max' => 'El medio no debe superar los 100 caracteres.',

            'entidad.required' => 'El campo entidad es obligatorio.',
            'entidad.string' => 'La entidad debe ser un texto válido.',
            'entidad.max' => 'La entidad no debe superar los 100 caracteres.',

            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha no tiene un formato válido.',

            'noperacion.required' => 'El número de operación es obligatorio.',
            'noperacion.string' => 'El número de operación debe tener caracteres alfanumericos.',
            'noperacion.unique' => 'Ya existe un número de operación registrado.',

            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número válido.',
            'monto.min' => 'El monto no puede ser negativo.',

            'doc_voucher.required' => 'Debe adjuntar el archivo del voucher.',
            'doc_voucher.file' => 'El archivo del voucher no es válido.',
            'doc_voucher.mimes' => 'El archivo debe ser una imagen en formato JPG, JPEG o PNG.',
            'doc_voucher.max' => 'El archivo no debe superar los 5 MB (5120 KB).',

            'observacion.string' => 'La observación debe ser un texto válido.',
            'observacion.max' => 'La observación no debe superar los 255 caracteres.',
        ];
    }


    public function mount()
    {
        $interesado = Interesado::with('institucion')->find($this->interesadoId);
        $this->institucionNombre = $interesado?->institucion?->nombre;
    }

    public function render()
    {
        $vouchers = Voucher::where('inscrito_id', $this->inscritoId)
            ->where('concepto', $this->concepto)
            ->orderBy($this->ordenCampo, $this->ordenDireccion)
            ->get();

        return view('livewire.seguimiento.inscrito.crud-voucher', compact('vouchers'));
    }

    public function abrirModalVoucher()
    {
        $this->resetCampos();
        $this->openModal = true;
    }

    public function editar($id)
    {
        $voucher = Voucher::findOrFail($id);
        $this->voucherId = $voucher->id;
        $this->medio = $voucher->medio;
        $this->entidad = $voucher->entidad;
        $this->fecha = $voucher->fecha;
        $this->noperacion = $voucher->noperacion;
        $this->monto = $voucher->monto;
        $this->observacion = $voucher->observacion;
        $this->modoEdicion = true;
        $this->openModal = true;
    }

    public function guardar()
    {
        $this->validate();

        $path = null;

        // Obtenemos el voucher actual solo si estamos editando
        $voucherActual = $this->voucherId ? Voucher::find($this->voucherId) : null;

        if ($this->doc_voucher) {
            // Si estamos en edición y hay un archivo anterior, lo eliminamos
            if ($voucherActual && $voucherActual->doc_voucher && Storage::disk('public')->exists($voucherActual->doc_voucher)) {
                Storage::disk('public')->delete($voucherActual->doc_voucher);
            }

            // Obtener datos para ruta del nuevo archivo
            $inscrito = Inscrito::with(['interesado.programa', 'periodo'])->find($this->inscritoId);
            $interesado = $inscrito->interesado;

            $dni = $interesado->dni;
            $apellidos = Str::upper(Str::slug($interesado->apellidos ?? '', '_'));
            $nombrePeriodo = Str::upper(Str::slug($inscrito->periodo?->periodo ?? '', '_'));
            $nombrePrograma = Str::upper(Str::slug($interesado->programa?->nombre ?? '', '_'));
            $nombreInstitucion = Str::upper(Str::slug($this->institucionNombre ?? 'desconocido'));

            $nombreArchivo = $this->doc_voucher->getClientOriginalName();

            $carpetaBase = "seguimiento/{$nombreInstitucion}/inscritos/DOCS_{$dni}_{$apellidos}_{$nombrePeriodo}_{$nombrePrograma}";

            $path = $this->doc_voucher->storeAs($carpetaBase,$nombreArchivo, 'public');
        }

        Voucher::updateOrCreate(
            ['id' => $this->voucherId],
            [
                'inscrito_id' => $this->inscritoId,
                'concepto' => $this->concepto,
                'medio' => $this->medio,
                'entidad' => $this->entidad,
                'fecha' => $this->fecha,
                'noperacion' => $this->noperacion,
                'monto' => $this->monto,
                'doc_voucher' => $path ?? $voucherActual?->doc_voucher,
                'observacion' => $this->observacion ?? '',
            ]
        );

        $this->resetCampos();
        $this->openModal = false;

        $accion = $this->voucherId ? 'actualizado' : 'registrado';
        $concepto = strtoupper(str_replace('_', ' ', $this->concepto));
        $this->dispatch('alerta', "Voucher de $concepto $accion correctamente.");
    }


    public function confirmarEliminar($id)
    {
        $this->voucherAEliminar = $id;
        $this->confirmarEliminacion = true;
    }

    public function eliminarConfirmado()
    {
        $voucher = Voucher::findOrFail($this->voucherAEliminar);


        if ($voucher->doc_voucher && \Storage::exists($voucher->doc_voucher)) {
            dd($voucher->doc_voucher);
            \Storage::delete($voucher->doc_voucher);
        }
    
        // Eliminar el registro de la base de datos
        $voucher->delete();
    
        $this->voucherAEliminar = null;
        $this->confirmarEliminacion = false;
    
        $this->dispatch('alerta', 'Voucher eliminado correctamente');
    }


    public function resetCampos()
    {
        $this->reset(['voucherId', 'medio', 'entidad', 'fecha', 'noperacion', 'monto', 'doc_voucher', 'observacion', 'modoEdicion']);
    }

    public function cancelar()
    {
        $this->resetCampos();
        $this->openModal = false;
    }

    public function ordenarPor($campo)
    {
        if ($this->ordenCampo === $campo) {
            // Si hacen clic en el mismo campo, se invierte la dirección
            $this->ordenDireccion = $this->ordenDireccion === 'asc' ? 'desc' : 'asc';
        } else {
            $this->ordenCampo = $campo;
            $this->ordenDireccion = 'asc';
        }
    }
}
