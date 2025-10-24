<?php

namespace App\Livewire\Reclutamiento\Detalle;

use App\Models\Entrevista;
use App\Models\Postulacion;
use App\Models\Usuario;
use Livewire\Component;
use Livewire\WithPagination;

class FormEntrevista extends Component
{
    use WithPagination;
    protected string $paginationTheme = 'tailwind';

    // Propiedades
    public $postulacion;
    public $entrevista_id;
    public $usuario_id;
    public $fecha;
    public $resultado;
    public $comentarios;
    public $modalOpen = false;

    protected $rules = [
        'usuario_id' => 'required|exists:usuarios,id',
        'fecha' => 'required|date',
        'resultado' => 'nullable|string|max:255',
        'comentarios' => 'nullable|string|max:1000',
    ];

    protected $messages = [
        'usuario_id.required' => 'Seleccione un evaluador.',
        'fecha.required' => 'La fecha de la entrevista es obligatoria.',
    ];

    // Montar componente con la postulación
    public function mount(Postulacion $postulacion)
    {
        $this->postulacion = $postulacion;
    }

    // Limpiar formulario
    public function resetForm()
    {
        $this->entrevista_id = null;
        $this->usuario_id = '';
        $this->fecha = '';
        $this->resultado = '';
        $this->comentarios = '';
    }

    // Crear nueva entrevista
    public function create()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->modalOpen = true;
    }

    // Guardar (crear o actualizar)
    public function save()
    {
        $this->validate();

        Entrevista::updateOrCreate(
            ['id' => $this->entrevista_id],
            [
                'postulacion_id' => $this->postulacion->id,
                'usuario_id' => $this->usuario_id,
                'fecha' => $this->fecha,
                'resultado' => $this->resultado,
                'comentarios' => $this->comentarios,
            ]
        );

        $this->modalOpen = false;
        $this->resetForm();
        session()->flash('message', 'Entrevista guardada correctamente.');
    }

    // Editar entrevista
    public function edit($id)
    {
        $entrevista = Entrevista::where('postulacion_id', $this->postulacion->id)->findOrFail($id);
        $this->entrevista_id = $entrevista->id;
        $this->usuario_id = $entrevista->usuario_id;
        $this->fecha = $entrevista->fecha;
        $this->resultado = $entrevista->resultado;
        $this->comentarios = $entrevista->comentarios;
        $this->modalOpen = true;
    }

    // Eliminar entrevista
    public function delete($id)
    {
        Entrevista::where('postulacion_id', $this->postulacion->id)->findOrFail($id)->delete();
        $this->resetPage();
        session()->flash('message', 'Entrevista eliminada correctamente.');
    }

    // Renderizar vista
    public function render()
    {
        return view('livewire.reclutamiento.detalle.form-entrevista', [
            'entrevistas' => Entrevista::where('postulacion_id', $this->postulacion->id)
                ->orderBy('fecha', 'desc')
                ->paginate(5),
            'evaluadores' => Usuario::activos()->orderBy('nombre')->get(),
        ]);
    }
}
