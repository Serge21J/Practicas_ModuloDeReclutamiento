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

    public $postulacion;
    public $evaluacion_id;
    public $usuario_id;
    public $fecha;
    public $tipo;
    public $puntaje;
    public $comentarios;
    public $modalOpen = false;

    public $tiposEvaluacion = [
        'Técnica' => ['tipo' => 'numero', 'min' => 0, 'max' => 100],
        'Psicológica' => ['tipo' => 'numero', 'min' => 0, 'max' => 100],
        'Idiomas' => ['tipo' => 'select', 'opciones' => ['A1', 'A2', 'B1', 'B2', 'C1', 'C2']],
        'Excel / Office' => ['tipo' => 'select', 'opciones' => ['Básico', 'Intermedio', 'Avanzado']],
        'Case Study' => ['tipo' => 'numero', 'min' => 0, 'max' => 10],
        'Assessment Center' => ['tipo' => 'numero', 'min' => 0, 'max' => 100],
        'Coding Challenge' => ['tipo' => 'numero', 'min' => 0, 'max' => 100],
    ];

    protected function rules()
    {
        $rules = [
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha' => 'required|date',
            'tipo' => 'required|string|max:255',
            'comentarios' => 'nullable|string|max:1000',
        ];

        if (isset($this->tiposEvaluacion[$this->tipo])) {
            $config = $this->tiposEvaluacion[$this->tipo];

            if ($config['tipo'] === 'numero') {
                $rules['puntaje'] = 'required|numeric|min:' . $config['min'] . '|max:' . $config['max'];
            } else {
                $rules['puntaje'] = 'required|string';
            }
        } else {
            $rules['puntaje'] = 'required';
        }

        return $rules;
    }

    protected $messages = [
        'usuario_id.required' => 'Seleccione un evaluador.',
        'fecha.required' => 'La fecha de la evaluación es obligatoria.',
        'tipo.required' => 'Seleccione el tipo de evaluación.',
        'puntaje.required' => 'Debe asignar un puntaje.',
    ];

    public function mount(Postulacion $postulacion)
    {
        $this->postulacion = $postulacion;
    }

    public function updatedTipo()
    {
        $this->puntaje = '';
    }

    public function interpretacionPuntaje($puntaje)
    {
        if (!is_numeric($puntaje)) return null;

        if ($puntaje >= 90) return 'Excelente';
        if ($puntaje >= 80) return 'Muy Bueno';
        if ($puntaje >= 70) return 'Bueno';
        if ($puntaje >= 60) return 'Suficiente';
        return 'Insuficiente';
    }

    public function resetForm()
    {
        $this->evaluacion_id = null;
        $this->usuario_id = '';
        $this->fecha = '';
        $this->tipo = '';
        $this->puntaje = '';
        $this->comentarios = '';
    }

    public function create()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->modalOpen = true;
    }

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

    // ELIMINAR
    public function delete($id)
    {
        EvaluacionPostulante::where('postulacion_id', $this->postulacion->id)->findOrFail($id)->delete();
        $this->resetPage();
        session()->flash('message', 'Evaluación eliminada correctamente.');
    }

    public function render()
    {
        return view('livewire.reclutamiento.detalle.form-evaluacion', [
            'evaluaciones' => EvaluacionPostulante::with('usuario')
                ->where('postulacion_id', $this->postulacion->id)
                ->orderBy('fecha', 'desc')
                ->paginate(5),

            'evaluadores' => Usuario::activos()->orderBy('nombre')->get(),
            'tipos' => array_keys($this->tiposEvaluacion),
        ]);
    }
}
