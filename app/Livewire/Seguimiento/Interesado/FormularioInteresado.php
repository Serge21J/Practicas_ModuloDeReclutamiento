<?php

namespace App\Livewire\Seguimiento\Interesado;

use App\Exports\InteresadoExport;
use App\Models\Institucion;
use App\Models\Inscrito;
use App\Models\Interesado;
use App\Models\Mencion;
use App\Models\Periodo;
use App\Models\Programa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithPagination;

class FormularioInteresado extends Component
{
    use WithPagination;
    public $institucion;

    public $programas = [];
    public $programas_filtro = [];
    public $periodos = [];
    public $menciones = []; // Usaremos una propiedad computada para obtener las menciones
    public $asesores = [];

    public $regiones = [];
    public $menciones_filtro = [];
    public $provincias = [];

    public $filtro_programa = '';
    public $filtro_mencion = '';
    public $filtro_periodo = '';
    public $filtro_leyenda = '';
    public $filtro_mis_registros = false;

    public $filtro_asesor = '';

    public $interesadoId;

    public $nombres, $apellidos, $dni, $celular, $nro_referencia, $region, $provincia;

    public $programa_id, $mencion_id, $periodo_id;

    public $a_venta, $leyenda;

    public $fecha, $observacion;

    public $origen, $llamada, $mensaje, $institucion_id;

    public $modoEdicion = false;
    public $modalInteresado = false;

    /// Aqui se debe seleccionar si o si la sede de la que es la asesora.
    public $sedes = ["CAJAMARCA", "CHIMBOTE", "TRUJILLO"];

    public $sede = '';

    public $leyendas = ["INTERESADO", "QUEDO A DEPOSITAR", "PAGÓ", "NO DESEA EL SERVICIO"];
    public $leyendas_filtro = ["INTERESADO", "NO CUMPLE CON LOS REQUISITOS", "QUEDO A DEPOSITAR", "NO DESEA EL SERVICIO", "CITA", "INSCRITO"];

    public $origenes = ["WHATSAPP", "FACEBOOK", "APLICATIVO", "REFERIDOS"];

    public $llamadas = ["LLAMADA EFECTIVA", "NO CONTESTO"];

    public $mensajes = ["SI", "NO"];

    public string $search = '';

    public $sortField = ''; // Por defecto, ordenamos por nombre
    public $sortDirection = ''; // Ascendente por defecto

    public $fechaInicio;
    public $fechaFin;

    public function mount($institucion)
    {
        $fechaLimite = Carbon::now()->subDays(7);

        Interesado::whereNotNull('a_venta')
            ->where('estado', true)
            ->where('fecha', '<=', $fechaLimite)
            ->where('leyenda', '=', 'INTERESADO')
            ->update([
                'a_venta' => null
            ]);


        $this->institucion = $institucion;
        $this->menciones = [];

        $institucionModel = Institucion::where('nombre', $institucion)->firstOrFail();
        $this->institucion_id =  $institucionModel->id;

        $this->programas = Programa::where('institucion_id', $institucionModel->id)->get();
        $this->periodos = Periodo::all();
        $this->regiones = array_keys($this->getRegionesProvincias());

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

    public function updatedRegion($value)
    {
        $this->provincias = $this->getRegionesProvincias()[$value] ?? [];
        $this->provincia = null;
    }

    public function updatedProgramaId($value)
    {
        $this->menciones = Mencion::where('programa_id', $value)->get();
    }

    public function updatedFiltroPrograma($value)
    {
        $this->filtro_mencion = ''; // Reiniciar la mención seleccionada
        $this->menciones_filtro = Mencion::where('programa_id', $value)->get();
    }

    public function render()
    {
        $interesados = $this->baseQueryInteresados()->paginate(15);

        return view('livewire.seguimiento.interesado.formulario-interesado', [
            'interesados' => $interesados,
        ]);
    }


    private function baseQueryInteresados()
    {
        $user = auth()->user();


        $query = Interesado::query()
            ->select('interesados.*')
            ->leftJoin('programas', 'interesados.programa_id', '=', 'programas.id')
            ->leftJoin('menciones', 'interesados.mencion_id', '=', 'menciones.id')
            ->leftJoin('users', 'interesados.a_venta', '=', 'users.id')
            ->where('interesados.estado', true)
            ->whereNotNull('interesados.a_venta')
            ->where(function ($q) {
                $q->where('interesados.nombres', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.apellidos', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.leyenda', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.dni', 'like', '%' . $this->search . '%')
                    ->orWhere('interesados.celular', 'like', '%' . $this->search . '%')
                    ->orWhere('programas.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('menciones.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('users.name', 'like', '%' . $this->search . '%');
            });
        $query->where('interesados.institucion_id', $this->institucion_id);            // }


        if ($this->filtro_programa) {
            $query->where('interesados.programa_id', $this->filtro_programa);
            if (
                !$this->filtro_mencion ||
                !Mencion::where('programa_id', $this->filtro_programa)
                    ->where('id', $this->filtro_mencion)
                    ->exists()
            ) {
                $this->filtro_mencion = '';
            }
        }

        if ($this->filtro_asesor) {
            $query->where('users.id', $this->filtro_asesor);
        }
        
        if ($this->filtro_mencion) {
            $query->where('interesados.mencion_id', $this->filtro_mencion);
        }

        if ($this->filtro_periodo) {
            $query->where('interesados.periodo_id', $this->filtro_periodo);
        }

        if ($this->filtro_mis_registros) {
            $query->where('interesados.a_venta', $user->id);
        }

        if ($this->filtro_leyenda) {
            $query->where('interesados.leyenda', $this->filtro_leyenda);
        }

        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('interesados.fecha', [
                $this->fechaInicio,
                $this->fechaFin,
            ]);
        }

        // Ordenamiento
        if (!empty($this->sortField)) {
            if ($this->sortField === 'programa_id') {
                $query->orderBy('programas.nombre', $this->sortDirection);
            } elseif ($this->sortField === 'mencion_id') {
                $query->orderBy('menciones.nombre', $this->sortDirection);
            } else {
                $query->orderBy("interesados.{$this->sortField}", $this->sortDirection);
            }
        }else {
            $query->orderBy('interesados.id', 'desc');
        }
       

        return $query;
    }


    public function getMencionesProperty()
    {
        return $this->programa_id
            ? Mencion::where('programa_id', $this->programa_id)->get()
            : collect(); // devuelve colección vacía si no hay programa seleccionado
    }

    public function rules()
    {
        $dniRule = Rule::unique('interesados', 'dni')
            ->where(function ($query) {
                return $query->where('periodo_id', $this->periodo_id)
                        ->where('programa_id', $this->programa_id);

            });

        if ($this->modoEdicion && $this->interesadoId) {
            $dniRule->ignore($this->interesadoId);
        }


        $rules = [
            'nombres' => 'required|string|max:255|regex:/^[\pL\s]+$/u',
            'apellidos' => 'required|string|max:255|regex:/^[\pL\s]+$/u',
            'dni' => ['required', 'string', 'size:8', 'regex:/^\d+$/', $dniRule],
            'celular' => ['required', 'string', 'max:15', 'regex:/^\d+$/'],
            'nro_referencia' => 'nullable|string|max:15|regex:/^\d+$/',
            'programa_id' => 'required|exists:programas,id',
            'mencion_id' => 'required|exists:menciones,id',
            'periodo_id' => 'required|exists:periodos,id',
            'sede' => 'required|string|max:255',
            'fecha' => 'required|date',
            'leyenda' => 'required|string|max:255',
            'observacion' => 'nullable|string|max:255',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'nombres.required' => 'Los nombres es obligatorio.',
            'nombres.string' => 'El nombre  debe ser una cadena de texto.',
            'nombres.max' => 'El nombre no debe exceder los 255 caracteres.',
            'nombres.regex' => 'El nombre solo debe contener letras y espacios.',

            'apellidos.required' => 'Los apellidos es obligatorio.',
            'apellidos.string' => 'El apellido debee ser una cadena de texto.',
            'apellidos.max' => 'El apellido no debe exceder los 255 caracteres.',
            'apellidos.regex' => 'El apellido solo debe contener letras y espacios.',

            'dni.required' => 'El DNI es obligatorio.',
            'dni.string' => 'El DNI debe ser una cadena de texto.',
            'dni.size' => 'El DNI debe tener exactamente 8 caracteres.',
            'dni.unique' => 'El DNI ya existe en este periodo.',
            'dni.regex' => 'El DNI solo debe contener números.',

            'celular.required' => 'El celular es obligatorio.',
            'celular.string' => 'El celular son números',
            'celular.unique' => 'El celular ya esta registrado',
            'celular.regex' => 'El celular solo debe contener números.',
            'celular.max' => 'El celular no debe exceder los 15 caracteres.',

            'nro_referencia.regex' => 'El número de referencia solo debe contener números.',
            'nro_referencia.max' => 'El número de referencia no debe exceder los 15 caracteres.',

            'programa_id.required' => 'El programa es obligatoria.',
            'programa_id.exists' => 'El programa  seleccionada no es válida.',

            'mencion_id.required' => 'La mención es obligatoria.',
            'mencion_id.exists' => 'La mención  seleccionada no es válida.',

            'periodo_id.required' => 'El periodo es obligatoria.',
            'periodo_id.exists' => 'El periodo  seleccionada no es válida.',

            'fecha.required' => 'La fecha de inicio es obligatoria.',
            'fecha.date' => 'La fecha de inicio debe ser una fecha válida.',

            'sede.required' => 'La sede es obligatorio.',
            'sede.string' => 'La sede debe ser una cadena de texto.',
            'sede.max' => 'La sede no debe exceder los 255 caracteres.',

            'leyenda.required' => 'La leyenda es obligatorio.',
            'leyenda.string' => 'La leyenda debe ser una cadena de texto.',
            'leyenda.max' => 'La leyenda no debe exceder los 255 caracteres.',

            'observacion.required' => 'La observacion es obligatorio.',
            'observacion.string' => 'La observacion debe ser una cadena de texto.',
            'observacion.max' => 'La observacion no debe exceder los 255 caracteres.',
        ];
    }

    // Método único para validar cualquier campo actualizado
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function guardar()
    {

        $this->a_venta = auth()->user()->id; // Asignar el ID del usuario autenticado
        $this->validate();

        $data = $this->only([
            'nombres',
            'apellidos',
            'dni',
            'celular',
            'nro_referencia',
            'programa_id',
            'mencion_id',
            'periodo_id',
            'sede',
            'a_venta',
            'fecha',
            'leyenda',
            'region',
            'provincia',
            'observacion'
        ]);

        $data['institucion_id'] = auth()->user()->institucion_id;

        if (empty($data['nro_referencia'])) {
            $data['nro_referencia'] = null;
        }

        if ($this->modoEdicion) {
            $interesado = Interesado::find($this->interesadoId);

            // Recuperar historial existente
            $historial = $interesado->historial ?? [];

            // Añadir nuevo registro al historial con la fecha del formulario
            $historial[] = [
                'nombre_asesor' => auth()->user()->name,
                'fecha' => $data['fecha'],
            ];

            // Asignar historial actualizado
            $interesado->historial = $historial;

            // Actualizar otros datos
            $interesado->fill($data);
            $interesado->save();

            session()->flash('message', 'Interesado actualizado correctamente.');
        } else {
            // Crear historial inicial con la fecha del formulario
            $historial = [
                [
                    'nombre_asesor' => auth()->user()->name,
                    'fecha' => $data['fecha'],
                ],
            ];

            // Añadir historial al array de datos
            $data['historial'] = $historial;

            // Crear nuevo interesado
            Interesado::create($data);

            session()->flash('message', 'Interesado creado correctamente.');
        }

        $this->limpiar();
        $this->modalInteresado = false;
        $this->dispatch('interesado-changed', 'Interesado guardado con éxito!');
    }


    public function limpiar()
    {
        $this->reset([
            'apellidos',
            'nombres',
            'dni',
            'celular',
            'nro_referencia',
            'programa_id',
            'mencion_id',
            'periodo_id',
            'sede',
            'fecha',
            'leyenda',
            'region',
            'provincia',
            'observacion',
            'origen',
            'llamada',
            'mensaje',
        ]);
    }

    public function abrirModalInteresado()
    {
        $this->resetErrorBag();
        $this->limpiar();
        $this->modoEdicion = false;
        $this->modalInteresado = true; // si estás usando una propiedad para el modal
        $this->sede = auth()->user()->sede;
    }

    public function buscarPorDni()
    {
        $this->resetErrorBag(); // limpia errores previos

        if (!$this->dni || strlen($this->dni) !== 8 || !is_numeric($this->dni)) {
            $this->addError('dni', 'Debe ingresar un DNI válido de 8 dígitos.');
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.reniec.token'),
                'Content-Type' => 'application/json',
            ])->get("https://api.apis.net.pe/v2/reniec/dni", [
                'numero' => $this->dni,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                $this->nombres = $data['nombres'] ?? '';
                $this->apellidos = trim(($data['apellidoPaterno'] ?? '') . ' ' . ($data['apellidoMaterno'] ?? ''));
            } else {
                $this->addError('dni', 'No se encontraron datos para el DNI ingresado.');
            }
        } catch (\Exception $e) {
            $this->addError('dni', 'Error al consultar el DNI: ' . $e->getMessage());
        }
    }

    public function editar($id)
    {
        $this->modoEdicion = true;

        $this->resetErrorBag();
        $interesado = Interesado::findOrFail($id);

        $this->interesadoId = $interesado->id;

        $this->nombres = $interesado->nombres;
        $this->apellidos = $interesado->apellidos;
        $this->dni = $interesado->dni;
        $this->celular = $interesado->celular;
        $this->nro_referencia = $interesado->nro_referencia;

        // IMPORTANTE: primero asignar programa
        $this->programa_id = $interesado->programa_id;

        // Luego cargar las menciones del programa
        $this->menciones = Mencion::where('programa_id', $this->programa_id)->get();

        // Finalmente asignar mencion_id
        $this->mencion_id = $interesado->mencion_id;

        $this->periodo_id = $interesado->periodo_id;

        $this->sede = $interesado->sede;
        $this->fecha = Carbon::parse($interesado->fecha)->format('Y-m-d');
        $this->leyenda = $interesado->leyenda;
        $this->observacion = $interesado->observacion;
        $this->region = $interesado->region;
        $this->provincia = $interesado->provincia;

        $this->provincias = $this->getRegionesProvincias()[$this->region] ?? [];


        $this->origen = $interesado->origen;
        $this->llamada = $interesado->llamada;
        $this->mensaje = $interesado->mensaje;
    }

    public function confirmarEliminacion($id)
    {
        $this->interesadoId = $id;
        $this->modalInteresado = true; // Abrir el modal
    }

    public function eliminar($id)
    {
        // Encuentra el interesado por ID
        $interesado = Interesado::findOrFail($id);

        // Buscar inscrito asociado y eliminarlo si existe
        $inscrito = Inscrito::where('interesado_id', $interesado->id)->first();

        if ($inscrito) {
            $inscrito->delete();
        }

        // Eliminar el interesado
        $interesado->delete();

        // Mensaje de notificación
        session()->flash('message', 'Interesado e inscrito eliminados correctamente.');

        // Emitir evento para el front
        $this->dispatch('interesado-changed', 'Eliminación exitosa.');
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

    private function getRegionesProvincias()
    {
        return [
            "Amazonas" => ["Chachapoyas", "Bagua", "Bongará", "Condorcanqui", "Luya", "Rodríguez de Mendoza", "Utcubamba"],
            "Ancash" => ["Huaraz", "Aija", "Antonio Raymondi", "Asunción", "Bolognesi", "Carhuaz", "Carlos F. Fitzcarrald", "Casma", "Corongo", "Huari", "Huarmey", "Huaylas", "Mariscal Luzuriaga", "Ocros", "Pallasca", "Pomabamba", "Recuay", "Santa", "Sihuas", "Yungay"],
            "Apurímac" => ["Abancay", "Antabamba", "Aymaraes", "Cotabambas", "Grau", "Chincheros", "Andahuaylas"],
            "Arequipa" => ["Arequipa", "Camaná", "Caravelí", "Castilla", "Caylloma", "Condesuyos", "Islay", "La Unión"],
            "Ayacucho" => ["Cangallo", "Huanta", "Huamanga", "Huanca Sancos", "La Mar", "Lucanas", "Parinacochas", "Páucar del Sara Sara", "Sucre", "Víctor Fajardo", "Vilcashuamán"],
            "Cajamarca" => ["Cajamarca", "Cajabamba", "Celendín", "Chota", "Contumazá", "Cutervo", "Hualgayoc", "Jaén", "San Ignacio", "San Marcos", "San Miguel", "San Pablo", "Santa Cruz"],
            "Callao" => ["Callao"],
            "Cusco" => ["Cuzco", "Acomayo", "Anta", "Calca", "Canas", "Canchis", "Chumbivilcas", "Espinar", "La Convención", "Paruro", "Paucartambo", "Quispicanchi", "Urubamba"],
            "Huancavelica" => ["Huancavelica", "Acobamba", "Angaraes", "Castrovirreyna", "Churcampa", "Huaytará", "Tayacaja"],
            "Huánuco" => ["Huánuco", "Ambo", "Dos de Mayo", "Huacaybamba", "Huamalíes", "Leoncio Prado", "Marañón", "Pachitea", "Puerto Inca", "Lauricocha", "Yarowilca"],
            "Ica" => ["Ica", "Chincha", "Nazca", "Palpa", "Pisco"],
            "Junín" => ["Chanchamayo", "Chupaca", "Concepción", "Huancayo", "Jauja", "Junín", "Satipo", "Tarma", "Yauli"],
            "La Libertad" => ["Trujillo", "Ascope", "Bolívar", "Chepén", "Julcán", "Otuzco", "Gran Chimú", "Pacasmayo", "Pataz", "Sánchez Carrión", "Santiago de Chuco", "Virú"],
            "Lambayeque" => ["Chiclayo", "Ferreñafe", "Lambayeque"],
            "Lima" => ["Barranca", "Cajatambo", "Canta", "Cañete", "Huaral", "Huarochirí", "Huaura", "Lima", "Oyón", "Yauyos"],
            "Loreto" => ["Maynas", "Putumayo", "Alto Amazonas", "Loreto", "Mariscal Ramón Castilla", "Requena", "Ucayali", "Datem del Marañón"],
            "Madre de Dios" => ["Tambopata", "Manu", "Tahuamanu"],
            "Moquegua" => ["Mariscal Nieto", "General Sánchez Cerro", "Ilo"],
            "Pasco" => ["Pasco", "Oxapampa", "Daniel A. Carrión"],
            "Piura" => ["Ayabaca", "Huancabamba", "Morropón", "Piura", "Sechura", "Sullana", "Paita", "Talara"],
            "Puno" => ["San Román", "Puno", "Azángaro", "Chucuito", "El Collao", "Melgar", "Carabaya", "Huancané", "Sandia", "San Antonio de Putina", "Lampa", "Yunguyo", "Moho"],
            "San Martín" => ["Bellavista", "El Dorado", "Huallaga", "Lamas", "Mariscal Cáceres", "Moyobamba", "Picota", "Rioja", "San Martín", "Tocache"],
            "Tacna" => ["Tacna", "Candarave", "Jorge Basadre", "Tarata"],
            "Tumbes" => ["Tumbes", "Zarumilla", "Contralmirante Villar"],
            "Ucayali" => ["Coronel Portillo", "Atalaya", "Padre Abad", "Purús"]
        ];
    }


    public function exportarInteresados()
    {
        $interesados = $this->baseQueryInteresados()->get();

        return Excel::download(new InteresadoExport($interesados), 'interesados.xlsx');
    }

    public function exportarInteresadosPDF()
    {
        $datos = $this->baseQueryInteresados()->get(); // sin paginar

        $pdf = Pdf::loadView('pdf.seguimiento.interesados', compact('datos'))->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->stream()),
            'interesados.pdf'
        );
    }

    public function liberarDataManual()
    {
        Interesado::whereNotNull('a_venta')
            ->where('estado', true)
            ->where('institucion_id', $this->institucion_id)
            ->where('leyenda', '!=', 'PAGÓ')
            ->where('leyenda', '!=', 'INSCRITO')
            ->update([
                'a_venta' => null,
                'liberado_manual' => true,
            ]);

        session()->flash('message', 'Data liberada manualmente.');
    }
}


