<?php

namespace App\Livewire\Seguimiento\DataInterna;

use App\Exports\DataInternaExport;
use App\Models\DataInternaRegistro;
use App\Models\Institucion;
use App\Models\Interesado;
use App\Models\Mencion;
use App\Models\Periodo;
use App\Models\Programa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithPagination;

class FormularioDataInterna extends Component
{
    use WithPagination;
    public $programas = [];
    public $programas_filtro = [];
    public $periodos = [];
    public $menciones = []; // Usaremos una propiedad computada para obtener las menciones
    public $menciones_filtro = [];
    public $filtro_asesor = '';
    public $asesores = [];


    public $filtro_programa = '';
    public $filtro_mencion = '';
    public $filtro_periodo = '';
    public $filtro_fecha_compromiso = '';
    public $filtro_leyenda = '';
    public $institucion;

    public $dataId;

    public $nombres, $apellidos, $dni, $celular, $nro_referencia;

    public $programa_id, $mencion_id, $periodo_id, $institucion_id;

    public $a_venta;

    public $fecha_recepcion, $fecha_compromiso, $observacion;

    public $origen;

    public $modoEdicion = false;
    public $modalData = false;

    /// Aqui se debe seleccionar si o si la sede de la que es la asesora.
    public $sedes = ["CAJAMARCA", "CHIMBOTE", "TRUJILLO"];

    public $sede = '';

    public $leyendas = ["INTERESADO", "NO CUMPLE CON LOS REQUISITOS", "QUEDO A DEPOSITAR", "NO DESEA EL SERVICIO", "CITA", "INSCRITO"];
    public $leyendas_filtro = ["INTERESADO", "NO CUMPLE CON LOS REQUISITOS", "QUEDO A DEPOSITAR", "NO DESEA EL SERVICIO", "CITA", "INSCRITO"];

    public $leyenda;

    public $origenes = ["WHATSAPP", "FACEBOOK", "APLICATIVO", "REFERIDOS", "FORMULARIO"];

    public string $search = '';

    public $sortField = ''; // Por defecto, ordenamos por nombre
    public $sortDirection = ''; // Ascendente por defecto

    protected $registrosDI;


    public $region;
    public $provincia;

    public $regiones = [];
    public $provincias = [];

    public $fechaInicio;
    public $fechaFin;

    public function mount($institucion)
    {
        $this->institucion = $institucion;
        $this->menciones = [];


        $institucionModel = Institucion::where('nombre', $institucion)->firstOrFail();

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

        $this->programas = Programa::where('institucion_id', $institucionModel->id)->get();
        $this->programas_filtro = Programa::where('institucion_id', $institucionModel->id)->get();

        $this->periodos = Periodo::all();
        $this->a_venta = auth()->id(); // Asignar el ID del usuario autenticado
        $this->regiones = array_keys($this->getRegionesProvincias());
    }

    public function updatedRegion($value)
    {
        // Cuando cambia el departamento, llena provincias
        $this->provincias = $this->getRegionesProvincias()[$value] ?? [];
        // Reinicia provincia
        $this->provincia = null;
    }

    public function updatedProgramaId($value)
    {
        $this->menciones = Mencion::where('programa_id', $this->programa_id)->get();
        $this->mencion_id = null; // resetear selección anterior
    }

    public function updatedFiltroPrograma($value)
    {
        $this->filtro_mencion = ''; // Reiniciar la mención seleccionada
        $this->menciones_filtro = Mencion::where('programa_id', $value)->get();
    }

    private function baseQuery()
    {
        $user = auth()->user();

        $tieneRol = $user->roles()->where(function ($query) {
            $query->where('name', 'LIKE', 'asesor_venta_%')
                ->orWhere('name', 'LIKE', 'jefe_venta_%');
        })->exists();

        $query = DataInternaRegistro::query()
            ->select('data_interna.*')
            ->leftJoin('programas', 'data_interna.programa_id', '=', 'programas.id')
            ->leftJoin('menciones', 'data_interna.mencion_id', '=', 'menciones.id')
            ->leftJoin('users', 'data_interna.a_venta', '=', 'users.id')
            ->where('data_interna.estado', true)
            ->where(function ($q) {
                $q->where('data_interna.nombres', 'like', '%' . $this->search . '%')
                    ->orWhere('data_interna.apellidos', 'like', '%' . $this->search . '%')
                    ->orWhere('data_interna.leyenda', 'like', '%' . $this->search . '%')
                    ->orWhere('data_interna.dni', 'like', '%' . $this->search . '%')
                    ->orWhere('data_interna.celular', 'like', '%' . $this->search . '%')
                    ->orWhere('programas.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('menciones.nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('users.name', 'like', '%' . $this->search . '%');
            });

        if ($tieneRol) {
            // Si es asesor_venta_* o jefa_venta_*, filtra por institución y sede
            if ($user->roles()->where('name', 'LIKE', 'asesor_venta_%')->exists()) {
                $query->where('data_interna.a_venta', $user->id);
            } elseif ($user->roles()->where('name', 'LIKE', 'jefe_venta_%')->exists()) {
                $query->where('data_interna.institucion_id', $user->institucion_id)
                    ->where('data_interna.sede', $user->sede);
            } elseif($user->roles()->where('name', 'LIKE', 'admin')->exists()){
                // Si es otro rol, filtra por institución
                $institucionModel = Institucion::where('nombre', $this->institucion)->firstOrFail();
                $query->where('data_interna.institucion_id', $institucionModel->id);
            }
        }
        // Si NO tiene esos roles, no aplicamos filtro por sede ni institucion y trae todo

        // Filtros adicionales si existen
        if ($this->filtro_programa) {
            $query->where('data_interna.programa_id', $this->filtro_programa);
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
            $query->where('data_interna.mencion_id', $this->filtro_mencion);
        }

        if ($this->filtro_periodo) {
            $query->where('data_interna.periodo_id', $this->filtro_periodo);
        }

        if ($this->filtro_fecha_compromiso) {
            $query->where('data_interna.fecha_compromiso', $this->filtro_fecha_compromiso);
        }

        if ($this->filtro_leyenda) {
            $query->where('data_interna.leyenda', $this->filtro_leyenda);
        }

        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('data_interna.fecha_recepcion', [
                $this->fechaInicio . ' 00:00:00',
                $this->fechaFin . ' 23:59:59',
            ]);
        }

        // Ordenamiento
        if (!empty($this->sortField)) {
            if ($this->sortField === 'programa_id') {
                $query->orderBy('programas.nombre', $this->sortDirection);
            } elseif ($this->sortField === 'mencion_id') {
                $query->orderBy('menciones.nombre', $this->sortDirection);
            } else {
                $query->orderBy("data_interna.{$this->sortField}", $this->sortDirection);
            }
        }else {
            $query->orderBy('data_interna.id', 'desc');
        }


        return $query;
    }


    public function render()
    {
        $registros = $this->baseQuery()->paginate(15);

        return view('livewire.seguimiento.data-interna.formulario-data-interna', [
            'registros' => $registros,
        ]);
    }

    public function getMencionesProperty()
    {
        return $this->programa_id
            ? Mencion::where('programa_id', $this->programa_id)->get()
            : collect(); // devuelve colección vacía si no hay programa seleccionado
    }

    public function rules()
    {
        $rules = [
            'nombres' => 'nullable|string|max:255|regex:/^[\pL\s]+$/u',
            'apellidos' => 'nullable|string|max:255|regex:/^[\pL\s]+$/u',
            'celular' => 'required|string|max:15|regex:/^\d+$/',
            'periodo_id' => 'required|exists:periodos,id',
            'sede' => 'required|string|max:255',
            'fecha_recepcion' => 'required|date',
            'observacion' => 'nullable|string|max:255',
            'origen' => 'required',
            'dni' => 'nullable|string|size:8'
        ];

        // // Si la leyenda es PAGO, hacemos que nombres, apellidos y dni sean obligatorios


        if (
            in_array($this->leyenda, ['INTERESADO', 'QUEDO A DEPOSITAR'])
        ) {
            $rules['nombres'] = 'required|string|max:255';
            $rules['apellidos'] = 'required|string|max:255';
            $rules['dni'] = 'required|string|max:20';
        }

        return $rules;
    }

    public function validarRegistroInteresado(array $data): bool
    {
        $dni = $data['dni'];
        $periodo_id = $data['periodo_id'];
        $nuevo_programa_id = $data['programa_id'];


        $nuevoPrograma = \App\Models\Programa::find($nuevo_programa_id);
        $nuevaInstitucionId = optional($nuevoPrograma)->institucion_id;
        $nuevoProgramaNombre = strtoupper(optional($nuevoPrograma)->nombre ?? '');

        // Traer interesados con ese DNI y periodo
        $interesados = Interesado::where('dni', $dni)
            ->where('periodo_id', $periodo_id)
            ->with('programa')
            ->get();

        // Filtrar SOLO los que son de la misma institución que el programa nuevo
        $interesados = $interesados->filter(
            fn($i) =>
            $i->programa && $i->programa->institucion_id == $nuevaInstitucionId
        );

        if ($interesados->count() >= 2) {
            // Si no hay interesados, no hay duplicados
            $this->dispatch('interesado-duplicado', 'El interesado ya no puede registrarse en algun programa mas. Ya tiene el limite de registros.');
            return false;
        }

        // 1. Si ya existe CARRERAS, bloquear
        if ($interesados->contains(fn($i) => strtoupper($i->programa->nombre) === 'CARRERAS')) {
            $this->dispatch('interesado-duplicado', 'Ya existe un registro en CARRERAS. No puede registrar ningún otro programa.');
            return false;
        }

        // 2. Si nuevo es CARRERAS y hay otros registros, bloquear
        if ($nuevoProgramaNombre === 'CARRERAS' && $interesados->count() > 0) {
            $this->dispatch('interesado-duplicado', 'No puede registrar CARRERAS si ya tiene otro programa registrado.');
            return false;
        }

        // Interesados con mismo programa para evitar duplicados
        $interesadosMismoPrograma = Interesado::where('dni', $dni)
            ->where('periodo_id', $periodo_id)
            ->where('programa_id', $nuevo_programa_id)
            ->get();

        // Buscar programas existentes
        $convalidacionesExistente = $interesados->first(fn($i) => strtoupper($i->programa->nombre) === 'CONVALIDACIONES');
        $segundaEspecialidadExistente = $interesados->first(fn($i) => strtoupper($i->programa->nombre) === 'SEGUNDA ESPECIALIDAD');
        $maestriasExistente = $interesados->first(fn($i) => strtoupper($i->programa->nombre) === 'MAESTRÍAS');

        // 3. Validar si CONVALIDACIONES existe y quieres registrar MAESTRÍAS o SEGUNDA ESPECIALIDAD
        if ($convalidacionesExistente && in_array($nuevoProgramaNombre, ['MAESTRÍAS', 'SEGUNDA ESPECIALIDAD'])) {

            // 3.1 Verificar si hay algún inscrito con ese DNI y periodo
            $existeAlgúnInscrito = \App\Models\Inscrito::whereHas('interesado', function ($q) use ($dni, $periodo_id) {
                $q->where('dni', $dni)
                    ->where('periodo_id', $periodo_id);
            })->exists();

            if (!$existeAlgúnInscrito) {
                // Como no hay inscrito, verificamos si hay un interesado de CONVALIDACIONES
                $existeInteresadoConva = \App\Models\Interesado::where('dni', $dni)
                    ->where('periodo_id', $periodo_id)
                    ->where('programa_id', $convalidacionesExistente->programa_id)
                    ->exists();

                if ($existeInteresadoConva) {
                    // Existe el interesado de CONVALIDACIONES pero no hay inscrito
                    $this->dispatch(
                        'interesado-duplicado',
                        'Se encontró el registro de CONVALIDACIONES pero no hay ningún inscrito relacionado. Debe definir el horario en la isncripcion.'
                    );
                }

                return false;
            }

            // 3.2 Si hay inscrito, ahora verificar que alguno tenga horario Lunes y Jueves
            $existeHorarioLunesJueves = \App\Models\Inscrito::whereHas('interesado', function ($q) use ($dni, $periodo_id) {
                $q->where('dni', $dni)
                    ->where('periodo_id', $periodo_id);
            })
                ->whereRaw("LOWER(TRIM(horario)) = 'Lunes a Jueves'")
                ->exists();

            if (!$existeHorarioLunesJueves) {
                $this->dispatch(
                    'interesado-duplicado',
                    'Debe existir al menos un inscrito con horario "Lunes y Jueves" para registrar MAESTRÍAS o SEGUNDA ESPECIALIDAD cuando CONVALIDACIONES ya existe.'
                );
                return false;
            }
        }



        // 4. Si nuevo es CONVALIDACIONES y ya hay MAESTRÍAS o SEGUNDA ESPECIALIDAD, avisar
        if ($nuevoProgramaNombre === 'CONVALIDACIONES' && ($maestriasExistente || $segundaEspecialidadExistente)) {
            $this->dispatch('interesado-duplicado', 'Recuerde que debe tomar el horario de Lunes y Jueves.');
        }

        // 5. Validar duplicado en mismo programa (si no es edición)
        if ($interesadosMismoPrograma->count() > 0) {
            $this->dispatch('interesado-duplicado', 'Ya existe un interesado registrado con este DNI, período y programa.');
            return false;
        }

        // Si pasa todas las validaciones, permitir
        return true;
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

            'celular.required' => 'El celular es obligatorio.',
            'celular.string' => 'El celular son números',
            'celular.unique' => 'El celular ya esta registrado',
            'celular.regex' => 'El celular solo debe contener números.',
            'celular.max' => 'El celular no debe exceder los 15 caracteres.',

            'programa_id.required' => 'Debe seleccionar un programa.',
            'programa_id.exists' => 'El programa seleccionado no es válido.',
            'mencion_id.required' => 'Debe seleccionar una mención.',
            'mencion_id.exists' => 'La mención seleccionada no es válida.',

            'periodo_id.exists' => 'El periodo  seleccionada no es válida.',

            'fecha_recepcion.required' => 'La fecha de inicio es obligatoria.',
            'fecha_recepcion.date' => 'La fecha de inicio debe ser una fecha válida.',

            'sede.required' => 'La sede es obligatorio.',
            'sede.string' => 'La sede debe ser una cadena de texto.',
            'sede.max' => 'La sede no debe exceder los 255 caracteres.',

            'observacion.string' => 'La observacion debe ser una cadena de texto.',
            'observacion.max' => 'La observacion no debe exceder los 255 caracteres.',

            'dni.required' => 'El DNI  obligatorio.',
            'dni.string' => 'El DNI debe ser una cadena de texto.',
            'dni.size' => 'El DNI debe tener exactamente 8 caracteres.',
            'dni.unique' => 'El DNI ya existe en este periodo.',
            'dni.regex' => 'El DNI solo debe contener números.',

            'origen.required' => 'El campo Origen es obligatorio.'
        ];
    }

    // Método único para validar cualquier campo actualizado
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    

    public function guardar()
    {
        $this->validate();

        $data = $this->only([
            'nombres',
            'apellidos',
            'celular',
            'sede',
            'dni',
            'programa_id',
            'mencion_id',
            'periodo_id',
            'fecha_recepcion',
            'fecha_compromiso',
            'leyenda',
            'region',
            'provincia',
            'a_venta',
            'observacion',
            'origen',
        ]);

        $data['institucion_id'] = auth()->user()->institucion_id;
        $data['programa_id'] = $data['programa_id'] ?: null;
        $data['mencion_id'] = $data['mencion_id'] ?: null;

        $leyenda = strtoupper($data['leyenda']);

        if (in_array($leyenda, ['INTERESADO', 'QUEDO A DEPOSITAR'])) {
            if (!$this->validarRegistroInteresado($data)) {
                if ($this->modoEdicion) {
                    $registro = DataInternaRegistro::find($this->dataId);
                    $registro->update(Arr::except($data, ['leyenda']));
                }
                return; // Detener si no pasa validación
            }
        }

        if (!$this->modoEdicion) {
            // Crear nuevo registro
            $existe = Interesado::where('dni', $data['dni'])
                ->where('periodo_id', $data['periodo_id'])
                ->where('programa_id', $this->programa_id)
                ->exists();

            if (in_array($leyenda, ['INTERESADO', 'QUEDO A DEPOSITAR']) && $existe) {
                $this->dispatch('interesado-duplicado', 'Ya existe el interesado para ese programa en este periodo.');
                return;
            }

            DataInternaRegistro::create($data);

            if (in_array($leyenda, ['INTERESADO', 'QUEDO A DEPOSITAR'])) {
                $this->crearInteresadoDesdeDataInterna($data);
            }

            session()->flash('message', 'Registro creado correctamente.');
        } else {
            // Edición
            $registro = DataInternaRegistro::find($this->dataId);

            // Validar existencia de interesado para evitar duplicados
            $existe = Interesado::where('dni', $data['dni'])
                ->where('periodo_id', $data['periodo_id'])
                ->where('programa_id', $this->programa_id)
                ->first();

            if (!$existe) {
                $registro->update($data);
                $this->crearInteresadoDesdeDataInterna($data);
            } else {
                $registro->update($data);
                if (in_array($leyenda, ['INTERESADO', 'QUEDO A DEPOSITAR'])) {
                    $registro->update(Arr::except($data, ['leyenda']));
                    $this->dispatch('interesado-duplicado', 'Ya existe un interesado con ese número en el mismo periodo. No puede registrarlo.');
                    return;
                }
            }

            session()->flash('message', 'Registro actualizado correctamente.');
        }

        $this->limpiar();
        $this->modalData = false;
        $this->dispatch('data-changed', 'Registro guardado con éxito!');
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

    private function crearInteresadoDesdeDataInterna(array $data)
    {
        if (in_array(strtoupper($data['leyenda']), ['QUEDO A DEPOSITAR', 'INTERESADO'])) {

            Interesado::create([
                'nombres' => $data['nombres'],
                'apellidos' => $data['apellidos'], // Ajustar si corresponde
                'dni' => $data['dni'],
                'celular' => $data['celular'],
                'nro_referencia' => $data['nro_referencia'] ?? null,
                'programa_id' => $data['programa_id'] ?? null,
                'mencion_id' => $data['mencion_id'] ?? null,
                'periodo_id' => $data['periodo_id'] ?? null,
                'sede' => $data['sede'],
                'a_venta' => auth()->id(),
                'fecha' => now(),
                'leyenda' => $data['leyenda'],
                'region' => $data['region'],
                'provincia' => $data['provincia'],
                // 'observacion' => $data['observacion'],
                'origen' => $data['origen'],
                'estado' => true,
                'institucion_id' => auth()->user()->institucion_id,

                // Aquí añadimos el historial
                'historial' => [
                    [
                        'nombre_asesor' => auth()->user()->name,
                        'fecha' => now()->toDateTimeString(),
                    ],
                ],
            ]);

            return true;
        }
    }




    public function limpiar()
    {
        $this->reset([
            'nombres',
            'apellidos',
            'dni',
            'celular',
            'programa_id',
            'mencion_id',
            'periodo_id',
            'sede',
            'fecha_recepcion',
            'leyenda',
            'region',
            'provincia',
            'observacion',
            'fecha_compromiso',
            'origen'
        ]);
    }

    public function abrirModalData()
    {
        $this->resetErrorBag();
        $this->limpiar();
        $this->modoEdicion = false;
        $this->modalData = true; // si estás usando una propiedad para el modal
        $this->periodo_id = Periodo::where('estado', true)->first()->id; // Asignar el último periodo por defecto
        $this->sede = auth()->user()->sede; // Asignar la sede del usuario autenticado
        // $this->fecha_recepcion = now()->format('Y-m-d H:i');
        //dd($this->fecha_recepcion);
    }

    public function editar($id)
    {
        $this->resetErrorBag();

        $registro = DataInternaRegistro::findOrFail($id);

        $this->dataId = $registro->id;
        $this->nombres = $registro->nombres;
        $this->apellidos = $registro->apellidos;
        $this->celular = $registro->celular;

        $this->dni = $registro->dni;

        $this->programa_id = $registro->programa_id;
        $this->menciones = Mencion::where('programa_id', $this->programa_id)->get();
        $this->mencion_id = $registro->mencion_id !== null ? (int) $registro->mencion_id : null;
        $this->periodo_id = $registro->periodo_id;

        $this->sede = $registro->sede;
        $this->fecha_recepcion = $registro->fecha_recepcion
            ? Carbon::parse($registro->fecha_recepcion)->format('Y-m-d\TH:i')
            : null;

        $this->a_venta = $registro->a_venta;
        $this->leyenda = $registro->leyenda;
        $this->region = $registro->region;
        $this->provincia = $registro->provincia;
        $this->fecha_compromiso = $registro->fecha_compromiso
            ? Carbon::parse($registro->fecha_compromiso)->format('Y-m-d')
            : null;
        $this->provincias = $this->getRegionesProvincias()[$this->region] ?? [];
        $this->observacion = $registro->observacion;
        $this->origen = $registro->origen;

        $this->modoEdicion = true;
    }



    public function confirmarEliminacion($id)
    {
        $this->dataId = $id;
        $this->modalData = true; // Abrir el modal
    }

    public function eliminar($id)
    {
        // Encuentra el registro por ID
        $registro = DataInternaRegistro::findOrFail($id);

        // Realiza el borrado lógico
        $registro->estado = false;
        $registro->save();

        // Mensaje de notificación
        session()->flash('message', 'Registro eliminado correctamente.');

        // Disparar evento Livewire (opcional)
        $this->dispatch('registro-actualizado', 'Registro eliminado con éxito!');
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

    public function exportarDataInterna()
    {
        $datos = $this->baseQuery()->get(); // OJO: sin paginar, todos los datos filtrados
        return Excel::download(new DataInternaExport($datos), 'datainterna.xlsx');
    }

    public function exportarDataInternaPDF()
    {
        $datos = $this->baseQuery()->get(); // sin paginar

        $pdf = Pdf::loadView('pdf.seguimiento.datainterna', compact('datos'))->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->stream()),
            'datainterna.pdf'
        );
    }
}

