<?php

namespace App\Livewire\Seguimiento\Otros;

use App\Models\Evento;
use App\Models\Institucion;
use Livewire\Component;
use Illuminate\Validation\Rule;


class Eventos extends Component
{
    public $eventos;
    public $instituciones;

    public $eventoId;
    public $institucion_id;
    public $descripcion;
    public $estado = false;

    public $isEditing = false;

    public function rules()
    {
        return [
            'institucion_id' => 'required|exists:instituciones,id',
            'descripcion' => [
                'required',
                'string',
                Rule::unique('eventos')->where(function ($query) {
                    return $query->where('institucion_id', $this->institucion_id);
                })->ignore($this->eventoId)
            ],
            'estado' => 'boolean',
        ];
    }


    public function messages()
    {
        return [
            'institucion_id.required' => 'La institución es obligatoria.',
            'institucion_id.exists' => 'La institución seleccionada no es válida.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.unique' => 'La descripción ya está en uso, elige otra.',
            'descripcion.string' => 'La descripción debe ser un texto válido.',
        ];
    }


    public function mount()
    {
        $this->loadEventos();
        $this->instituciones = Institucion::all();
    }

    public function loadEventos()
    {
        $this->eventos = Evento::with('institucion')->latest()->get();
    }

    public function resetForm()
    {
        $this->eventoId = null;
        $this->institucion_id = null;
        $this->descripcion = '';
        $this->estado = false;
        $this->isEditing = false;
    }

    public function store()
    {
        $this->validate();

        Evento::create([
            'institucion_id' => $this->institucion_id,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ]);

       $this->js("
            window.dispatchEvent(new CustomEvent('alert', {
                detail: { message: 'Evento creado correctamente.' }
            }));
        ");
      
        
        $this->resetForm();
        $this->loadEventos();
    }

    public function edit($id)
    {
        $evento = Evento::findOrFail($id);
        $this->eventoId = $evento->id;
        $this->institucion_id = $evento->institucion_id;
        $this->descripcion = $evento->descripcion;
        $this->estado = (bool) $evento->estado;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate();

        $evento = Evento::findOrFail($this->eventoId);

        $evento->update([
            'institucion_id' => $this->institucion_id,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ]);

        $this->js("
            window.dispatchEvent(new CustomEvent('alert', {
                detail: { message: 'Evento actualizado correctamente.' }
            }));
        ");
          
        $this->resetForm();
        $this->loadEventos();
    }

    public function delete($id)
    {
        Evento::findOrFail($id)->delete();
        session()->flash('message', 'Evento eliminado.');
        $this->loadEventos();
    }

    public function render()
    {
        return view('livewire.seguimiento.otros.eventos');
    }
}
