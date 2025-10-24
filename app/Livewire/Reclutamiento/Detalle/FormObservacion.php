<?php

namespace App\Livewire\Reclutamiento\Detalle;

use App\Models\ObservacionPostulacion;
use App\Models\Postulacion;
use App\Models\Usuario;
use Livewire\Component;
use Livewire\WithPagination;

class FormObservacion extends Component
{
    use WithPagination;
    protected string $paginationTheme = 'tailwind';

    // Propiedades
    public $postulacion;
    public $observacion_id;
    public $usuario_id;
    public $comentario;
    public $modalOpen = false;

    // Validaciones
    protected $rules = [
        'usuario_id' => 'required|exists:usuarios,id',
        'comentario' => 'required|string|max:1000',
    ];

    protected $messages = [
        'usuario_id.required' => 'Seleccione un usuario responsable.',
        'comentario.required' => 'Debe ingresar un comentario.',
    ];

    public function mount(Postulacion $postulacion)
    {
        $this->postulacion = $postulacion;
    }

    // Limpiar formulario
    public function resetForm()
    {
        $this->observacion_id = null;
        $this->usuario_id = '';
        $this->comentario = '';
    }

    // ➕ Crear nueva observación
    public function create()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->modalOpen = true;
    }

    // Guardar o actualizar
    public function save()
    {
        $this->validate();

        ObservacionPostulacion::updateOrCreate(
            ['id' => $this->observacion_id],
            [
                'postulacion_id' => $this->postulacion->id,
                'usuario_id' => $this->usuario_id,
                'comentario' => $this->comentario,
            ]
        );

        $this->modalOpen = false;
        $this->resetForm();
        session()->flash('message', 'Observación guardada correctamente.');
    }

    // Editar
    public function edit($id)
    {
        $observacion = ObservacionPostulacion::where('postulacion_id', $this->postulacion->id)->findOrFail($id);

        $this->observacion_id = $observacion->id;
        $this->usuario_id = $observacion->usuario_id;
        $this->comentario = $observacion->comentario;
        $this->modalOpen = true;
    }

    // Eliminar
    public function delete($id)
    {
        ObservacionPostulacion::where('postulacion_id', $this->postulacion->id)->findOrFail($id)->delete();
        $this->resetPage();
        session()->flash('message', 'Observación eliminada correctamente.');
    }

    // Renderizar vista
    public function render()
    {
        return view('livewire.reclutamiento.detalle.form-observacion', [
            'observaciones' => ObservacionPostulacion::with('usuario')
                ->where('postulacion_id', $this->postulacion->id)
                ->orderBy('created_at', 'desc')
                ->paginate(5),

            'usuarios' => Usuario::activos()
                ->orderBy('nombre')
                ->get(),
        ]);
    }
}
