<?php

namespace App\Livewire\Seguimiento\Interesado;

use App\Models\Institucion;
use App\Models\Interesado;
use App\Models\Mencion;
use App\Models\Periodo;
use App\Models\Programa;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DataLiberada extends Component
{
    use WithPagination;
    public $programas = [];
    public $periodos = [];
    public $menciones = []; // Usaremos una propiedad computada para obtener las menciones
    public $filtro_asesor = '';
    public $asesores = [];
    public $institucion, $a_venta;
    public $filtro_programa = '';
    public $filtro_mencion = '';
    public $filtro_periodo = '';
    public string $search = '';

    public $sortField = 'nombres'; // Por defecto, ordenamos por nombre
    public $sortDirection = 'asc'; // Ascendente por defecto


    public function mount($institucion)
    {
        $this->institucion = $institucion;
        $this->menciones = [];

        $institucionModel = Institucion::where('nombre', $institucion)->firstOrFail();


        $this->programas = Programa::where('institucion_id', $institucionModel->id)->get();
        $this->periodos = Periodo::all();        
        $this->a_venta = auth()->id(); // Asignar el ID del usuario autenticado
    }
    
    private function baseQueryInteresados()
    {
        $user = auth()->user();

        $query = Interesado::query()
            ->select('interesados.*')
            ->leftJoin('programas', 'interesados.programa_id', '=', 'programas.id')
            ->leftJoin('menciones', 'interesados.mencion_id', '=', 'menciones.id')
            ->where('interesados.estado', true)
            ->where('interesados.institucion_id', $user->institucion_id)
            ->whereNull('interesados.a_venta')

            // ✅ Lógica de liberación por sede/institución/liberado_manual
            ->where(function($q) use ($user) {
                $q
                // Mostrar si está liberado manualmente y es del mismo sede
                ->orWhere(function($sub) use ($user) {
                    $sub->where('interesados.liberado_manual', true)
                        ->where('interesados.sede', $user->sede);
                })

                // Mostrar si pasaron 7 días y es del mismo sede
                ->orWhere(function($sub) use ($user) {
                    $sub->whereDate('interesados.fecha', '<=', now()->subDays(7))
                        ->where('interesados.sede', $user->sede);
                })

                // Mostrar si pasaron 10 días, sin importar sede
                ->orWhere(function($sub) {
                    $sub->whereDate('interesados.fecha', '<=', now()->subDays(10));
                });
            })

            // 🔍 Filtro de búsqueda
            ->where(function($q) {
                $q->where('interesados.nombres', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.apellidos', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.leyenda', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.dni', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.celular', 'like', '%' . $this->search . '%')
                    ->orWhere('programas.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('menciones.nombre', 'like', '%' . $this->search . '%');
            });

        return $query;
    }


    public function render()
    {
        $interesados = $this->baseQueryInteresados()->paginate(15);

        return view('livewire.seguimiento.interesado.data-liberada', [
            'interesados' => $interesados,
        ]);
    }

   public function tomarInteresado($id)
{
    $interesado = Interesado::findOrFail($id);

    // Solo si no tiene ya un a_venta asignado
    if (is_null($interesado->a_venta)) {
        $interesado->a_venta = auth()->id();
        $interesado->fecha = now();

        // Recuperar historial actual o inicializar
        $historial = $interesado->historial ?? [];

        // Añadir el registro al historial
        $historial[] = [
            'nombre_asesor' => auth()->user()->name,
            'fecha' => now()->toDateTimeString(),
        ];

        // Asignar historial actualizado
        $interesado->historial = $historial;

        // Resetear liberado_manual porque ahora está tomado nuevamente
        $interesado->liberado_manual = false;
        
        $interesado->leyenda = 'PAGÓ';

        // Guardar todo
        $interesado->save();

        session()->flash('message', 'Interesado tomado con éxito.');
    } else {
        session()->flash('error', 'Este interesado ya fue tomado por otro asesor.');
    }

    $this->dispatch('data-changed', 'Registro guardado con éxito!');
}


}
