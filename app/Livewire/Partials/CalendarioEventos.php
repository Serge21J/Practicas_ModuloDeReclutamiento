<?php

namespace App\Livewire\Partials;

use App\Models\Evento;
use App\Models\PeriodoEvento;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class CalendarioEventos extends Component
{
    public $eventoId = null; // Para el select
    public $tiposEventos = []; // Se llena en mount o constructor
    public $periodoId = null;
    public $eventos = []; // Para FullCalendar

    #[On('periodoActualizado')]
    public function cargarEventosPorPeriodo($periodoId)
    {
        $this->periodoId = $periodoId;
            info("Evento recibido: periodoId = $periodoId");

        $this->cargarEventos();

    }

    #[On('eliminar-evento')]
    public function eliminarEvento($id)
    {
        PeriodoEvento::find($id)?->delete();
        $this->cargarEventos();
    }

    public function mount($periodoId = null)    
    {
        $this->periodoId = $periodoId;
        $this->cargarEventos();
        $this->tiposEventos = Evento::where('estado',"=",true)->get(); // O el modelo que uses para tipos
    }

    public function cargarEventos()
    {
         if (!$this->periodoId) {
            $this->eventos = [];
            return;
        }
        // Carga todos los eventos y mapea al formato que usa FullCalendar
        $this->eventos = PeriodoEvento::with('evento')
            ->where('periodo_id', $this->periodoId)
            ->get()
            ->map(function ($pe) {
                return [
                    'id' => $pe->id,
                    'title' => $pe->evento->descripcion . ' - ' . $pe->evento->institucion->nombre ?? 'Evento',
                    'start' => $pe->fecha,
                    'allDay' => true,
                ];
            })
            ->values()
            ->all();
        $this->dispatch('eventos-actualizados', eventos: $this->eventos);

    }

    protected function rules()
    {
        return [
            'eventoId' => ['required', Rule::exists('eventos', 'id')],
        ];
    }

    protected $messages = [
        'eventoId.required' => 'Debe seleccionar un tipo de evento.',
        'eventoId.exists' => 'El tipo de evento seleccionado no es válido.',
    ];

    public function crearEvento($fecha)
    {
        $this->validate();

        PeriodoEvento::create([
            'fecha' => $fecha,
            'evento_id' => $this->eventoId,
            'periodo_id' => $this->periodoId
        ]);
        $this->dispatch('cerrar-modal');

        $this->dispatch('evento-creado', 'Evento creado exitosamente.');
        $this->cargarEventos();
    
    }

    

    public function render()
    {
        return view('livewire.partials.calendario-eventos');
    }
}
