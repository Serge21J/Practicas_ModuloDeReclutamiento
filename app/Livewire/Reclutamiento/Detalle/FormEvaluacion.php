<?php

namespace App\Livewire\Reclutamiento\Detalle;

use App\Models\EvaluacionPostulante;
use App\Models\Postulacion;
use App\Models\Usuario;
use Livewire\Component;
use Livewire\WithPagination;

class FormEvaluacion extends Component
{
    use WithPagination;
    protected string $paginationTheme = 'tailwind';

    // 🧠 Propiedades del formulario
    public $postulacion;
    public $evaluacion_id;
    public $usuario_id;
    public $fecha;
    public $tipo;
    public $puntaje;
    public $comentarios;
    public $modalOpen = false;

    // 🧾 Validaciones
    protected $rules = [
        'usuario_id' => 'required|exists:usuarios,id',
        'fecha' => 'required|date',
        'tipo' => 'required|string|max:255',
        'puntaje' => 'required|numeric|min:0|max:100',
        'comentarios' => 'nullable|string|max:1000',
    ];

    protected $messages = [
        'usuario_id.required' => 'Seleccione un evaluador.',
        'fecha.required' => 'La fecha de la evaluación es obligatoria.',
        'tipo.required' => 'Seleccione el tipo de evaluación.',
        'puntaje.required' => 'Debe asignar un puntaje.',
    ];

    // 🧩 Se monta el componente con la postulación
    public function mount(Postulacion $postulacion)
    {
        $this->postulacion = $postulacion;
    }

    // 🧼 Limpiar formulario
    public function resetForm()
    {
        $this->evaluacion_id = null;
        $this->usuario_id = '';
        $this->fecha = '';
        $this->tipo = '';
        $this->puntaje = '';
        $this->comentarios = '';
    }

    // ➕ Crear nueva evaluación
    public function create()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->modalOpen = true;
    }

    // 💾 Guardar (crear o actualizar)
    public function save()
    {
        $this->validate();

        EvaluacionPostulante::updateOrCreate(
            ['id' => $this->evaluacion_id],
            [
                'postulacion_id' => $this->postulacion->id,
                'usuario_id' => $this->usuario_id,
                'fecha' => $this->fecha,
                'tipo' => $this->tipo,
                'puntaje' => $this->puntaje,
                'comentarios' => $this->comentarios,
            ]
        );

        $this->modalOpen = false;
        $this->resetForm();
        session()->flash('message', 'Evaluación guardada correctamente.');
    }

    // ✏️ Editar evaluación existente
    public function edit($id)
    {
        $evaluacion = EvaluacionPostulante::where('postulacion_id', $this->postulacion->id)->findOrFail($id);

        $this->evaluacion_id = $evaluacion->id;
        $this->usuario_id = $evaluacion->usuario_id;
        $this->fecha = $evaluacion->fecha;
        $this->tipo = $evaluacion->tipo;
        $this->puntaje = $evaluacion->puntaje;
        $this->comentarios = $evaluacion->comentarios;
        $this->modalOpen = true;
    }

    // 🗑️ Eliminar evaluación
    public function delete($id)
    {
        EvaluacionPostulante::where('postulacion_id', $this->postulacion->id)->findOrFail($id)->delete();
        $this->resetPage();
        session()->flash('message', 'Evaluación eliminada correctamente.');
    }

    // 🖥️ Renderizar vista
    public function render()
    {
        return view('livewire.reclutamiento.detalle.form-evaluacion', [
            'evaluaciones' => EvaluacionPostulante::with('usuario')
                ->where('postulacion_id', $this->postulacion->id)
                ->orderBy('fecha', 'desc')
                ->paginate(5),
            'evaluadores' => Usuario::activos()->orderBy('nombre')->get(),
            'tipos' => ['Técnica', 'Psicológica', 'Médica', 'General'], // 🔹 tipos predefinidos
        ]);
    }
}
