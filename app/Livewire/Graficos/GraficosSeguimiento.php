<?php

namespace App\Livewire\Graficos;

use App\Models\Inscrito;
use App\Models\Institucion;
use App\Models\Interesado;
use App\Models\Programa;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;



class GraficosSeguimiento extends Component
{

    public $sede = '';
    public $esJefe = false;
    /// REPORTE 1: AVANCE POR SEDE
    /// Muestra el avance de los asesores por sede, con el total de inscritos por programa y el porcentaje de cada uno.
    public $programas = [];
    public $resumen = [];
    public $totalGlobal;
    public $institucion;

    public $filasAsesores = [];
    public $datosPorPrograma = [];
    public $fechaInicio, $fechaFin;

    public function mount($institucion)
    {
        $roles = auth()->user()->roles->pluck('name')->toArray();

        $this->esJefe = collect($roles)->contains(function ($rol) {
            return Str::startsWith($rol, 'jefe_venta_');
        });

        if($this->esJefe) {
            $this->sede = auth()->user()->sede;
            $this->getResumenPorSede();
        } else {
            $this->institucion = Institucion::where('nombre', $institucion)->firstOrFail();
        }
    }

    public function updatedSede()
    {
        $this->getResumenPorSede();
    }

    public function updatedFechaInicio()
    {
        $this->getResumenPorSede();
    }

    public function actualizarDatosGrafico()
    {
        $resumenCollection = collect($this->resumen);

        $this->filasAsesores = $resumenCollection
            ->filter(fn($fila) => $fila['nombre'] !== 'Total por programa')
            ->values()
            ->toArray(); // ← importante para Livewire

        $this->datosPorPrograma = [];

        $pastelColors = [
            '#FFB3BA', '#FFDFBA', '#FFFFBA', '#BAFFC9',
            '#BAE1FF', '#D7BAFF', '#C2F0FC', '#FDE2FF',
            '#E0F7FA', '#FFF3E0', '#E1F5FE', '#F8BBD0'
        ];


        foreach ($this->programas as $i => $programa) {
            $this->datosPorPrograma[] = [
                'label' => $programa,
                'data' => collect($this->filasAsesores)->map(fn($fila) => $fila[$programa] ?? 0)->toArray(),
                'backgroundColor' => $pastelColors[$i % count($pastelColors)],
            ];
        }

        // Emitir el evento JS con los datos
        $this->dispatch('chart-updated', [
            'labels' => collect($this->filasAsesores)->pluck('nombre'),
            'datasets' => $this->datosPorPrograma,
        ]);
    }



    /// REPORTE 1: AVANCE POR SEDE
    public function getResumenPorSede()
    {
        $resumen = $this->queryResumenPorSede();
        $this->programas = $resumen['programas'];
        $this->resumen = $resumen['resumen']->toArray(); // 👈 aquí
        $this->totalGlobal = $resumen['total_global'];

        $this->actualizarDatosGrafico();
    }

    public function queryResumenPorSede()
    {
        $auth = Auth::user();
        $institucionId = $this->esJefe ? $auth->institucion_id : $this->institucion->id;
        $sede = $this->sede ?? $auth->sede;


        // Obtener asesores y jefes
        $usuarios = User::where('institucion_id', $institucionId)
            ->where('sede', $sede)
            ->with('roles')
            ->get()
            ->filter(function ($user) {
                return $user->roles->pluck('name')->contains(fn($rol) =>
                    Str::startsWith($rol, 'asesor_venta') || Str::startsWith($rol, 'jefe_venta')
                );
            });


        // Obtener todos los programas válidos (de esta sede e institución)
        $programas = Programa::where('institucion_id', $institucionId)
            ->pluck('nombre')
            ->unique();


        $resumen = $usuarios->map(function ($usuario) use ($programas) {
            $inscritos = Inscrito::with('programa')
                ->where('a_venta', $usuario->id);

            if (!empty($this->fechaInicio) && !empty($this->fechaFin)) {
                $inscritos->whereBetween('fecha', [$this->fechaInicio, $this->fechaFin]);
            }

            $inscritos = $inscritos->get();

            $fila = ['nombre' => $usuario->name];
            $total = 0;

            foreach ($programas as $programaNombre) {
                $cantidad = $inscritos->filter(fn($inscrito) => optional($inscrito->programa)->nombre === $programaNombre)->count();
                $fila[$programaNombre] = $cantidad;
                $total += $cantidad;
            }

            $fila['total'] = $total;
            return $fila;
        });

        $totalGlobal = $resumen->sum('total');

        // Añadir porcentaje para cada asesor
        $resumen = $resumen->map(function ($fila) use ($totalGlobal) {
            $fila['porcentaje'] = $totalGlobal > 0
                ? round(($fila['total'] / $totalGlobal) * 100, 2)
                : 0;
            return $fila;
        });

        // --- Aquí agregamos la fila con totales por programa y total global ---
        $totalesPorPrograma = ['nombre' => 'Total por programa'];
        foreach ($programas as $programaNombre) {
            $totalesPorPrograma[$programaNombre] = $resumen->sum(fn($fila) => $fila[$programaNombre]);
        }
        $totalesPorPrograma['total'] = $totalGlobal;
        $totalesPorPrograma['porcentaje'] = 100;

        // Añadimos esta fila al resumen
        $resumen->push($totalesPorPrograma);

        return [
            'programas' => $programas->values(), // para cabecera
            'resumen' => $resumen,
            'total_global' => $totalGlobal,
        ];
    }




    public function render()
    {
        return view('livewire.graficos.grafico-interesados');
    }
}
