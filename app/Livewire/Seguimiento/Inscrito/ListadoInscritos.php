<?php

namespace App\Livewire\Seguimiento\Inscrito;

use App\Exports\InscritoExport;
use App\Models\Inscrito;
use App\Models\Institucion;
use App\Models\Mencion;
use App\Models\Programa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithPagination;

class ListadoInscritos extends Component
{
    use WithPagination;
    public string $search = '';
    public string $institucion;

    public $programas = [];
    public $asesores = [];
    public $programa_id;
    public $menciones = [];

    public $filtro_programa = '';
    public $filtro_mencion = '';
    public $filtro_asesor = '';

    public $sortField = 'apellidos'; // Por defecto, ordenamos por nombre
    public $sortDirection = 'asc'; // Ascendente por defecto

    public $fechaInicio;
    public $fechaFin;
    
    public $filtro_mis_inscritos=false;

    public function mount($institucion)
    {
        $this->institucion = $institucion;
        $this->menciones = [];

        $institucionModel = Institucion::where('nombre', $institucion)->firstOrFail();

        $this->programas = Programa::where('institucion_id', $institucionModel->id)->get();

        $user = auth()->user();

        if ($user->roles()->where('name', 'LIKE', 'jefe_venta_%')->exists()) {
            $this->asesores = User::where(function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('name', 'LIKE', 'asesor_venta_%');
                })
                    ->orWhereHas('roles', function ($q) {
                        $q->where('name', 'LIKE', 'jefe_venta_%');
                    });
            })
                ->where('sede', $user->sede)
                ->where('institucion_id', $institucionModel->id)
                ->get();
        }
    }

    public function updatedFiltroPrograma($value)
    {
        $this->filtro_mencion = ''; // Reiniciar la mención seleccionada
        $this->menciones = Mencion::where('programa_id', $value)->get();
    }


    private function baseQueryInscritos()
    {
        $user = auth()->user();

        $institucionModel = Institucion::where('nombre', $this->institucion)->firstOrFail();

        $query = Inscrito::query()
            ->select('inscritos.*')
            ->join('interesados', 'inscritos.interesado_id', '=', 'interesados.id')
            ->leftJoin('programas', 'inscritos.programas_id', '=', 'programas.id')
            ->leftJoin('menciones', 'inscritos.menciones_id', '=', 'menciones.id')
            ->where('interesados.institucion_id', "=", $institucionModel->id)
            ->leftJoin('users', 'interesados.a_venta', '=', 'users.id')
            ->where(function ($q) {
                $q->where('interesados.nombres', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.apellidos', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.dni', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.celular', 'like', '%' . $this->search . '%')
                    ->orWhere('programas.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('menciones.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('inscritos.pv_estado', 'like', '%' . $this->search . '%');
            });

        // if ($tieneRol) {
        //     if ($user->roles()->where('name', 'LIKE', 'asesor_venta_%')->exists()) {
        //         // Solo los inscritos donde él fue el asesor
        //         $query->where('interesados.a_venta', $user->id);
        //     }
        // } 

        if ($this->filtro_asesor) {
            $query->where('users.id', $this->filtro_asesor);
        }
        
        if ($this->filtro_mis_inscritos) {
            $query->where('interesados.a_venta', $user->id);
        }
        
        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('inscritos.fecha', [
                $this->fechaInicio,
                $this->fechaFin,
            ]);
        }
        

        if ($this->filtro_programa) {
            $query->where('inscritos.programas_id', $this->filtro_programa);
            if (
                !$this->filtro_mencion ||
                !Mencion::where('programa_id', $this->filtro_programa)
                    ->where('id', $this->filtro_mencion)
                    ->exists()
            ) {
                $this->filtro_mencion = '';
            }
        }

        if ($this->filtro_mencion) {
            $query->where('inscritos.menciones_id', $this->filtro_mencion);
        }

        if ($this->sortField === 'programa_id') {
            $query->orderBy('programas.nombre', $this->sortDirection);
        } elseif ($this->sortField === 'mencion_id') {
            $query->orderBy('menciones.nombre', $this->sortDirection);
        } elseif ($this->sortField === 'asesor_venta') {
            $query->orderBy('users.name', $this->sortDirection);
        } elseif (in_array($this->sortField, ['nombres', 'apellidos', 'celular', 'dni'])) {
            $query->orderBy("interesados.{$this->sortField}", $this->sortDirection);
        } else {
            $query->orderBy("inscritos.{$this->sortField}", $this->sortDirection);
        }

        return $query;
    }



    public function render()
    {
        $query = $this->baseQueryInscritos()
            ->with(['interesado', 'programa', 'mencion']);

        $inscritos = $query->paginate(15);

        return view('livewire.seguimiento.inscrito.listado-inscritos', [
            'inscritos' => $inscritos,
            'institucion' => $this->institucion,
        ]);
    }


    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            // Si el campo es el mismo, alterna la dirección
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // Si el campo es diferente, establece la ordenación ascendente
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function exportarInscritos()
    {
        $inscritos = $this->baseQueryInscritos()->get(); // sin paginar

        return Excel::download(new InscritoExport($inscritos), 'inscritos.xlsx');
    }

    public function exportarInscritosPDF()
    {
        $inscritos = $this->baseQueryInscritos()->get(); // sin paginar

        $pdf = Pdf::loadView('pdf.seguimiento.inscritos', compact('inscritos'))->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->stream()),
            'inscritos.pdf'
        );
    }

    protected function rules()
    {
        return [
            'fechaInicio' => 'required|date',
            'fechaFin' => 'required|date|after_or_equal:fechaInicio',
        ];
    }
}

