<?php

namespace App\Livewire\Seguimiento\Otros;

use App\Models\Periodo;
use Livewire\Component;
use Livewire\Volt\Compilers\Mount;
use Livewire\WithPagination;

class Periodos extends Component
{
    use WithPagination;

    public $periodo_id;
    public $periodo;
    public $estado = false;
    public $periodoSeleccionado = null;


    public $modoEdicion = false;

    

    public function seleccionarPeriodo($id)
    {
        $this->periodoSeleccionado = $id;

        // Emitimos evento para el calendario con el periodo seleccionado
        $this->dispatch('periodoActualizado', periodoId : $this->periodoSeleccionado);
    }

    protected function rules()
    {
        return [
            'periodo' => 'required|string|max:255|unique:periodos,periodo' . ($this->periodo_id ? ',' . $this->periodo_id : ''),
            'estado' => 'boolean',
        ];
    }

    protected $messages = [
        'periodo.required' => 'El campo periodo es obligatorio.',
        'periodo.unique' => 'El periodo ya existe, por favor ingrese otro.',
        'periodo.max' => 'El campo periodo debe tener máximo 255 caracteres.',
    ];


    public function resetearCampos()
    {
        $this->periodo_id = null;
        $this->periodo = '';
        $this->estado = false;
        $this->modoEdicion = false;
    }

    public function guardar()
    {
        $this->validate($this->rules(), $this->messages);

        // Si se marca como activo, desactivar todos los demás
        if ($this->estado) {
            Periodo::query()->update(['estado' => false]);
        }

        Periodo::create([
            'periodo' => $this->periodo,
            'estado' => $this->estado,
        ]);

        $this->resetearCampos();

        $this->js("
            window.dispatchEvent(new CustomEvent('alert', {
                detail: { message: 'Evento creado correctamente.' }
            }));
        ");
    }


    public function editar($id)
    {
        $p = Periodo::findOrFail($id);

        $this->periodo_id = $p->id;
        $this->periodo = $p->periodo;
        $this->estado = (bool) $p->estado;
        $this->modoEdicion = true;
    }

    public function actualizar()
    {
        $this->validate($this->rules(), $this->messages);

        $p = Periodo::findOrFail($this->periodo_id);

        if ($this->estado) {
            Periodo::query()->where('id', '!=', $p->id)->update(['estado' => false]);
        }

        $p->update([
            'periodo' => $this->periodo,
            'estado' => $this->estado,
        ]);

        $this->resetearCampos();
        $this->js("
            window.dispatchEvent(new CustomEvent('alert', {
                detail: { message: 'Evento creado correctamente.' }
            }));
        ");

    }


    public function eliminar($id)
    {
        Periodo::findOrFail($id)->delete();
        session()->flash('success', 'Periodo eliminado.');
    }

    public function render()
    {
        return view('livewire.seguimiento.otros.periodos', [
            'periodos' => Periodo::paginate(10)
        ]);
    }
}
