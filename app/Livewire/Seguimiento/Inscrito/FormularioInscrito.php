<?php

namespace App\Livewire\Seguimiento\Inscrito;

use App\Models\Alumno;
use App\Models\Inscrito;
use App\Models\Institucion;
use App\Models\Interesado;
use App\Models\Mencion;
use App\Models\Programa;
use App\Models\Periodo;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FormularioInscrito extends Component
{

    use WithFileUploads;

    public $institucionNombre;
    public $interesado_id;

    public $modo;


    public $dni, $nombres, $apellidos, $celular, $nro_referencia;
    public $sede, $programas_id, $menciones_id;
    public $institucion_id;
    public $programas = [];
    public $menciones = [];
    public $programaSeleccionado;
    public $isOk;

    public $periodo_id;


    public $sedes = ["CAJAMARCA", "CHIMBOTE", "TRUJILLO"];

    public $ubigeo, $sexo, $fecha_nac, $correo, $estado_civil, $modalidad;

    public $fecha, $mencion_bachiller, $ano_bachiller, $universidad;

    public $titulo, $mencion_titulo, $nivel, $especialidad, $institucion_labora;

    public $condicion, $habilidades_diferentes, $tiempo_estudios, $ln_pais;

    public $ln_departamento, $ln_provincia, $ln_distrito, $lr_pais, $lr_departamento;

    public $lr_provincia, $lr_distrito, $lr_direccion;

    public $indiscapacidad;

    public $documento;

    ##VARIABLES DOCS
    public $doc_dni, $doc_foto, $doc_dec_jur;

    public $doc_dec_jur_modalidad, $doc_dec_jur_compromiso, $doc_certificado, $doc_bachiller, $doc_sunedu_bachiller;

    public $doc_titulo, $doc_sunedu_titulo;

    public $constancia_ingreso, $credenciales; // Nuevos campos para constancia de ingreso y credenciales
    ######

    public $pv_observacion, $rev_v_observacion;
    public $obs_venta;


    public $horario;

    public $pv_estado = 'PENDIENTE'; // Estado por defecto
    public $rev_v_estado = 'PENDIENTE'; // Estado por defecto
    
    public $inscrito_id;

    public $fecha_examen, $rindio_examen, $puntaje, $fecha_inicio;        // fecha seleccionada
    public $fechasEventos = [];  // fechas disponibles filtradas
    public $fechasInicioClases = [];
    public $programaNombre, $mencionNombre;

    public function mount($institucion, $interesado)
    {
        \Carbon\Carbon::setLocale('es');
        $this->modo = request()->query('modo', 'nuevo');
        $this->institucionNombre = $institucion;
        $this->interesado_id = $interesado;
        $institucionModel = Institucion::where('nombre', $this->institucionNombre)->first();
        

        $institucionModel = Institucion::where('nombre', $institucion)->firstOrFail();

        if ($institucionModel) {
            $this->institucion_id = $institucionModel->id;
            $this->programas = Programa::where('institucion_id', $this->institucion_id)->get();
        }
        

        if (in_array($this->modo, ['edicion', 'revision'])) {
            


            $this->inscrito_id = Inscrito::findOrFail($interesado)->id; // ← aquí ahora usas el id del inscrito

            $inscrito = Inscrito::findOrFail($interesado); // ← aquí ahora usas el id del inscrito
            
            $this->isOk = ($inscrito->pv_estado == 'APROBADO' && $inscrito->rev_v_estado == 'APROBADO');

            $interesadoData = $inscrito->interesado;
            $this->interesado_id = $interesadoData->id;
            $this->periodo_id = $inscrito->periodo_id ?? null;

            // Datos personales del interesado
            $this->dni = $interesadoData->dni;
            $this->nombres = $interesadoData->nombres;
            $this->apellidos = $interesadoData->apellidos;
            $this->celular = $interesadoData->celular;
            $this->nro_referencia = $interesadoData->nro_referencia;

            // Datos del inscrito
            $this->sexo = $inscrito->sexo;
            $this->fecha_nac = $inscrito->fecha_nac;
            $this->estado_civil = $inscrito->estado_civil;
            $this->correo = $inscrito->correo;
            $this->ubigeo = $inscrito->ubigeo;
            $this->programas_id = $inscrito->programas_id;
            $this->menciones_id = $inscrito->menciones_id;
            $this->modalidad = $inscrito->modalidad;
            $this->indiscapacidad = $inscrito->indiscapacidad;
            $this->fecha = $inscrito->fecha;
            $this->sede = $inscrito->sede;
            $this->mencion_bachiller = $inscrito->mencion_bachiller;
            $this->ano_bachiller = $inscrito->ano_bachiller;
            $this->universidad = $inscrito->universidad;
            $this->titulo = $inscrito->titulo;
            $this->mencion_titulo = $inscrito->mencion_titulo;
            $this->nivel = $inscrito->nivel;
            $this->especialidad = $inscrito->especialidad;
            $this->institucion_labora = $inscrito->institucion_labora;
            $this->condicion = $inscrito->condicion;
            $this->habilidades_diferentes = $inscrito->habilidades_diferentes;
            $this->documento = $inscrito->documento;
            $this->tiempo_estudios = $inscrito->tiempo_estudios;
            #
            #
            $this->doc_dni = $inscrito->doc_dni;
            $this->doc_foto = $inscrito->doc_foto;
            $this->doc_dec_jur = $inscrito->doc_dec_jur;
            $this->doc_dec_jur_modalidad = $inscrito->doc_dec_jur_modalidad;
            $this->doc_dec_jur_compromiso = $inscrito->doc_dec_jur_compromiso;
            $this->doc_certificado = $inscrito->doc_certificado;
            $this->doc_bachiller = $inscrito->doc_bachiller;
            $this->doc_sunedu_bachiller = $inscrito->doc_sunedu_bachiller;
            $this->doc_titulo = $inscrito->doc_titulo;
            $this->doc_sunedu_titulo = $inscrito->doc_sunedu_titulo;

            $this->constancia_ingreso = $inscrito->constancia_ingreso;
            $this->credenciales = $inscrito->credenciales;

            $this->pv_observacion = $inscrito->pv_observacion;
            $this->pv_estado = $inscrito->pv_estado;
            $this->obs_venta = $inscrito->obs_venta;
            $this->horario = $inscrito->horario;

            //DATOS DE UBICACION
            $this->ln_pais = $inscrito->ln_pais;
            $this->ln_departamento = $inscrito->ln_departamento;
            $this->ln_provincia = $inscrito->ln_provincia;
            $this->ln_distrito = $inscrito->ln_distrito;

            $this->lr_pais = $inscrito->lr_pais;
            $this->lr_departamento = $inscrito->lr_departamento;
            $this->lr_provincia = $inscrito->lr_provincia;
            $this->lr_distrito = $inscrito->lr_distrito;
            $this->lr_direccion = $inscrito->lr_direccion;

            $this->rev_v_observacion = $inscrito->rev_v_observacion;
            $this->rev_v_estado = $inscrito->rev_v_estado;
            $this->pv_estado = $inscrito->pv_estado;
            $this->pv_observacion = $inscrito->pv_observacion;
        

            $this->puntaje = $inscrito->puntaje;
            $this->fecha_examen = $inscrito->fecha_examen;
            $this->fecha_inicio = $inscrito->fecha_inicio;
            $this->rindio_examen = $inscrito->rindio_examen;
        

            $this->menciones = Mencion::where('programa_id', $this->programas_id)->get();
            $this->programaSeleccionado = Programa::find($this->programas_id)?->nombre ?? '';
            
            $this->programaNombre = Programa::find($this->programas_id)?->nombre ?? '';
            $this->mencionNombre  = Mencion::find($this->menciones_id)?->nombre ?? '';
            
            $this->cargarFechasInicioClases();
        } else {
            // NUEVO REGISTRO: recibir ID del interesado
            $this->interesado_id = $interesado;
            $interesadoData = Interesado::findOrFail($interesado);
            $this->periodo_id = $interesadoData->periodo_id ?? null;
            $this->dni = $interesadoData->dni;
            $this->nombres = $interesadoData->nombres;
            $this->apellidos = $interesadoData->apellidos;
            $this->celular = $interesadoData->celular;
            $this->nro_referencia = $interesadoData->nro_referencia;

            $institucion = Institucion::where('nombre', $this->institucionNombre)->first();

            if ($institucion) {
                $this->institucion_id = $institucion->id;

                // Cargar programas de esa institución
                $this->programas = Programa::where('institucion_id', $this->institucion_id)->get();

                // Obtener interesado
                $interesado = Interesado::find($this->interesado_id);
                if ($interesado) {
                    $this->programas_id = $interesado->programa_id;
                    $this->programaSeleccionado = Programa::find($this->programas_id)->nombre;
                    // Cargar menciones para ese programa
                    $this->menciones = Mencion::where('programa_id', $this->programas_id)->get();
                    $this->menciones_id = $interesado->mencion_id;
                    $this->sede = $interesado->sede;
                    $this->nro_referencia = $interesado->nro_referencia;
                }
            }
            
            $this->programaNombre = Programa::find($this->programas_id)?->nombre ?? '';
            $this->mencionNombre  = Mencion::find($this->menciones_id)?->nombre ?? '';
            
            $this->cargarFechasInicioClases();
        }
        
        $this->cargarFechasEventos();

    }

   

   public function cargarFechasEventos()
    {
        $institucionId = auth()->user()->institucion_id;
        $programaNombre = strtolower(Programa::find($this->programas_id)->nombre ?? '' );

        $this->fechasEventos = \App\Models\PeriodoEvento::query()
            ->whereHas('evento', function ($q) use ($institucionId, $programaNombre) {
                $q->where('institucion_id', $institucionId)
                ->where('estado', true);

                if ($institucionId == 2) {

                    // Filtrado dinámico por programa
                    $filtros = [
                        'convalidaciones' => '%convalidacion%',
                        'carreras' => '%carreras%',
                        'maestrias' => '%maestrias%',
                        'segunda especialidad' => '%segunda especialidad%',
                    ];


                    if (array_key_exists($programaNombre, $filtros)) {
                        $q->whereRaw('LOWER(descripcion) LIKE ?', [$filtros[$programaNombre]]);
                    } else {
                        // Si no se reconoce el programa, puedes usar un filtro por defecto
                        $q->whereRaw('LOWER(descripcion) LIKE ?', ['%examen%']);
                    }
                } else {
                    $q->whereRaw('LOWER(descripcion) LIKE ?', ['%examen%']);
                }
            })
            ->whereHas('periodo', function ($q) {
                $q->where('estado', true);
            })
            ->with(['evento'])
            ->orderBy('fecha')
            ->get(['id', 'fecha', 'evento_id']);

    }
    
    public function cargarFechasInicioClases()
    {
        \Carbon\Carbon::setLocale('es');

        $fechas = \App\Models\PeriodoEvento::query()
            ->whereHas('evento', function ($q) {
                $q->where('institucion_id', $this->institucion_id)
                    ->where('estado', true)
                    ->whereRaw('LOWER(descripcion) LIKE ?', ['%clases%']);
            })
            ->whereHas('periodo', function ($q) {
                $q->where('estado', true);
            })
            ->with(['evento'])
            ->orderBy('fecha')
            ->get(['id', 'fecha', 'evento_id']);


        $this->fechasInicioClases = $fechas->filter(function ($fecha) {
            $mes = \Carbon\Carbon::parse($fecha->fecha)->translatedFormat('F');
            // dd($this->programaNombre, $this->mencionNombre);
            return $this->mesPermitido($mes, $this->programaNombre, $this->mencionNombre);
        })->values();
    }


    private function mesPermitido($mes, $programa, $mencion)
    {
        $reglas = [
            'SEGUNDA ESPECIALIDAD' => [
                'default' => ['AGOSTO'],
            ],
            'MAESTRÍAS' => [
                'PSICOLOGÍA EDUCATIVA Y PSICOPEDAGOGÍA' => ['AGOSTO'],
                'CIENCIAS DE LA EDUCACIÓN Y GESTIÓN EDUCATIVA' => ['AGOSTO'],
                'EDUCACIÓN EN ENTORNOS VIRTUALES Y TECNOLOGÍA EDUCATIVA' => ['AGOSTO'],
                'INVESTIGACIÓN Y DOCENCIA UNIVERSITARIA' => ['AGOSTO'],
                'DERECHO ADMINISTRATIVO Y GESTIÓN PÚBLICA' => ['JUNIO', 'SEPTIEMBRE'],
                'DERECHO CIVIL Y COMERCIAL' => ['JUNIO', 'SEPTIEMBRE'],
                'DERECHO ANTICORRUPCIÓN, LAVADO DE ACTIVOS Y DELITOS CONEXOS' => ['JUNIO', 'SEPTIEMBRE'],
                'DERECHO PENAL Y CRIMINOLOGÍA' => ['JUNIO', 'SEPTIEMBRE'],
            ],
            'CONVALIDACIONES' => [
                'DERECHO' => ['JUNIO', 'AGOSTO'],
                'ADMINISTRACIÓN DE EMPRESAS' => ['JUNIO', 'AGOSTO'],
                'CONTABILIDAD Y FINANZAS' => ['JUNIO', 'AGOSTO'],
                'INGENIERÍA CIVIL' => ['JUNIO', 'AGOSTO'],
                'EDUCACIÓN INICIAL' => ['AGOSTO'],
                'EDUCACIÓN FÍSICA Y CIENCIAS DEL DEPORTE' => ['AGOSTO'],
                'EDUCACIÓN MATEMÁTICA E INFORMÁTICA' => ['AGOSTO'],
                'EDUCACIÓN SECUNDARIA CON MENCIÓN EN CIENCIAS SOCIALES' => ['AGOSTO'],
                'EDUCACIÓN PRIMARIA' => ['AGOSTO'],
                'EDUCACIÓN CON MENCIÓN EN IDIOMAS EXTRANJEROS' => ['AGOSTO'],
            ],
            'CARRERAS' => [
                'default' => ['AGOSTO'],
            ],
        ];

        $mes = mb_strtoupper($mes);
        $programa = mb_strtoupper($programa);
        $mencion = mb_strtoupper($mencion);



        if (isset($reglas[$programa][$mencion])) {
            return in_array($mes, $reglas[$programa][$mencion]);
        }

        if (isset($reglas[$programa]['default'])) {
            return in_array($mes, $reglas[$programa]['default']);
        }

        return false;
    }

    public function updatedMencionesId()
    {
        $this->mencionNombre = Mencion::find($this->menciones_id)?->nombre ?? '';
        $this->cargarFechasInicioClases();
    }




    public function updatedUbigeo($value)
    {
        if (strlen($value) === 6 && is_numeric($value)) {
            $this->consultarUbigeoApi($value);
        }
    }


    public function updatedProgramasId($value)
    {
        $programa = Programa::find($value);

        if ($programa) {
            $this->programaSeleccionado = $programa->nombre;
            $this->menciones_id = null;
            $this->menciones = Mencion::where('programa_id', $value)->get();
        } else {
            $this->programaSeleccionado = null;
            $this->menciones_id = null;
            $this->menciones = collect(); // o []
        }
    }


    public function render()
    {
        $inscrito = null;

        if (in_array($this->modo, ['edicion', 'revision'])) {
            $inscrito = Inscrito::where('interesado_id', $this->interesado_id)->firstOrFail();
        }

        return view('livewire.seguimiento.inscrito.formulario', compact('inscrito'));
    }

    public function guardar()
    {

        $this->validate($this->rules());


        $this->puntaje = $this->puntaje ?: null;

        $this->guardarArchivos(); // Guardar archivos antes de guardar datos

        if ($this->modo === 'edicion' || $this->modo === 'revision') {
            $inscrito = Inscrito::where('interesado_id', $this->interesado_id)->firstOrFail();

            $inscrito->update([
                'sexo' => $this->sexo,
                'fecha_nac' => $this->fecha_nac,
                'estado_civil' => $this->estado_civil,
                'correo' => $this->correo,
                'programas_id' => $this->programas_id,
                'menciones_id' => $this->menciones_id,
                'modalidad' => $this->modalidad,
                'fecha' => $this->fecha,
                'sede' => $this->sede,
                'ubigeo' => $this->ubigeo,
                'mencion_bachiller' => $this->mencion_bachiller,
                'ano_bachiller' => $this->ano_bachiller,
                'universidad' => $this->universidad,
                'titulo' => $this->titulo,
                'mencion_titulo' => $this->mencion_titulo,
                'nivel' => $this->nivel,
                'especialidad' => $this->especialidad,
                'institucion_labora' => $this->institucion_labora,
                'condicion' => $this->condicion,
                'indiscapacidad' => $this->indiscapacidad,
                'habilidades_diferentes' => $this->habilidades_diferentes ?? 0,
                'documento' => $this->documento ?? '',
                'tiempo_estudios' => $this->tiempo_estudios,
                'ln_pais' => $this->ln_pais,
                'ln_departamento' => $this->ln_departamento,
                'ln_provincia' => $this->ln_provincia,
                'ln_distrito' => $this->ln_distrito,
                'lr_pais' => $this->lr_pais ?? '',
                'lr_departamento' => $this->lr_departamento ?? '',
                'lr_provincia' => $this->lr_provincia ?? '',
                'lr_distrito' => $this->lr_distrito ?? '',
                'lr_direccion' => $this->lr_direccion ?? '',
                'doc_dni' => $this->doc_dni ?? '',
                'doc_foto' => $this->doc_foto ?? '',
                'doc_dec_jur' => $this->doc_dec_jur ?? '',
                'doc_dec_jur_modalidad' => $this->doc_dec_jur_modalidad ?? '',
                'doc_dec_jur_compromiso' => $this->doc_dec_jur_compromiso ?? '',
                'doc_certificado' => $this->doc_certificado ?? '',
                'doc_bachiller' => $this->doc_bachiller ?? '',
                'doc_sunedu_bachiller' => $this->doc_sunedu_bachiller ?? '',
                'doc_titulo' => $this->doc_titulo ?? '',
                'doc_sunedu_titulo' => $this->doc_sunedu_titulo ?? '',
                'constancia_ingreso' => $this->constancia_ingreso ?? '',
                'credenciales' => $this->credenciales ?? '',

                /// EXAMEN ALUMNO
                'fecha_examen' => $this->fecha_examen,
                'fecha_inicio' => $this->fecha_inicio,

                'rindio_examen' => (bool) $this->rindio_examen,
                'puntaje' => $this->puntaje,

                'rev_v_observacion' => $this->rev_v_observacion,
                'rev_v_estado' => $this->rev_v_estado,
                'pv_observacion' => $this->pv_observacion,
                'horario' => $this->horario,
                'pv_estado' => $this->pv_estado,
                'obs_venta' => $this->obs_venta,

                
            ]);

            $interesado = Interesado::findOrFail($inscrito->interesado_id); // Asegúrate de tener el ID
            $interesado->update([
                'leyenda' => 'INSCRITO',
            ]);

            if($this->pv_estado == 'APROBADO' && $this->rev_v_estado == 'APROBADO') {
                Alumno::create([
                    'inscrito_id' => $inscrito->id,
                    'estado' => true
                ]);

                $this->dispatch('inscrito-changed', 'Inscrito actualizado correctamente. Se ha creado el alumno.');
            } else {
                $this->dispatch('inscrito-changed', 'Inscrito actualizado correctamente.');
            }

        } else {
            Inscrito::create([
                'interesado_id' => $this->interesado_id,
                'ubigeo' => $this->ubigeo, //
                'sexo' => $this->sexo, //
                'fecha_nac' => $this->fecha_nac, //
                'estado_civil' => $this->estado_civil, //
                'correo' => $this->correo, //
                'programas_id' => $this->programas_id,
                'menciones_id' => $this->menciones_id,
                'modalidad' => $this->modalidad ?? 'N/A',
                'fecha' => $this->fecha ?? now()->format('Y-m-d'),
                'sede' => $this->sede,
                'mencion_bachiller' => $this->mencion_bachiller,
                'ano_bachiller' => $this->ano_bachiller,
                'universidad' => $this->universidad,
                'titulo' => $this->titulo,
                'mencion_titulo' => $this->mencion_titulo,
                'nivel' => $this->nivel,
                'indiscapacidad' => $this->indiscapacidad ?? '',
                'especialidad' => $this->especialidad,
                'institucion_labora' => $this->institucion_labora,
                'condicion' => $this->condicion,
                'habilidades_diferentes' => $this->habilidades_diferentes ?? 0,
                'documento' => $this->documento ?? '',
                'tiempo_estudios' => $this->tiempo_estudios,
                'ln_pais' => $this->ln_pais,
                'ln_departamento' => $this->ln_departamento,
                'ln_provincia' => $this->ln_provincia,
                'ln_distrito' => $this->ln_distrito,
                'lr_pais' => $this->lr_pais ?? '',
                'lr_departamento' => $this->lr_departamento ?? '',
                'lr_provincia' => $this->lr_provincia ?? '',
                'lr_distrito' => $this->lr_distrito ?? '',
                'lr_direccion' => $this->lr_direccion ?? '',
                'doc_dni' => $this->doc_dni ?? '',
                'doc_foto' => $this->doc_foto ?? '',
                'doc_dec_jur' => $this->doc_dec_jur ?? '',
                'doc_dec_jur_modalidad' => $this->doc_dec_jur_modalidad ?? '',
                'doc_dec_jur_compromiso' => $this->doc_dec_jur_compromiso ?? '',
                'doc_certificado' => $this->doc_certificado ?? '',
                'doc_bachiller' => $this->doc_bachiller ?? '',
                'doc_sunedu_bachiller' => $this->doc_sunedu_bachiller ?? '',
                'doc_titulo' => $this->doc_titulo ?? '',
                'doc_sunedu_titulo' => $this->doc_sunedu_titulo ?? '',
                'pv_observacion' => $this->pv_observacion,
                'rev_v_observacion' => $this->rev_v_observacion,
                'rev_v_estado' => $this->rev_v_estado,

                /// EXAMEN ALUMNO
                'fecha_examen' => $this->fecha_examen,
                'fecha_inicio' => $this->fecha_inicio,
                'rindio_examen' => (bool) $this->rindio_examen,
                'puntaje' => $this->puntaje,

                
                'horario' => $this->horario,
                'pv_estado' => $this->pv_estado,
                'obs_venta' => $this->obs_venta,
                'a_venta' => auth()->user()->id,
                'periodo_id' => $this->periodo_id,
            ]);

            $interesado = Interesado::findOrFail($this->interesado_id); // Asegúrate de tener el ID
            $interesado->update([
                'leyenda' => 'INSCRITO',
            ]);


            // Opcionalmente, puedes agregar un mensaje de éxito
            $this->dispatch('inscrito-changed', 'Se ha registrado con exito al inscrito.');
        }
        // Redirigir a la lista de inscritos de la institución

        return redirect()->route('seguimiento.institucion.inscritos', ['institucion' => $this->institucionNombre]);
    }

    public function consultarUbigeoApi($codigoUbigeo)
    {
        try {
            $response = Http::get("https://free.e-api.net.pe/ubigeo/{$codigoUbigeo}.json");

            if ($response->successful()) {
                $data = $response->json();
                // Suponiendo que la API retorna algo como:
                // { "departamento": "LIMA", "provincia": "LIMA", "distrito": "MIRAFLORES" }
                $this->ln_departamento = $data['departamento'] ?? '';
                $this->ln_provincia = $data['provincia'] ?? '';
                $this->ln_distrito = $data['distrito'] ?? '';
                $this->ln_pais = 'PERU';
            } else {
                $this->addError('ubigeo', 'Ubigeo no válido.');
            }
        } catch (\Exception $e) {
            $this->addError('ubigeo', 'Error al consultar el ubigeo.');
        }
    }



    public function rules()
    {
        if ($this->modo === 'revision') {
            return [
                'pv_observacion' => 'nullable|string|max:255',
                'pv_estado' => 'nullable|string|max:50',
                'rev_v_observacion' => 'nullable|string|max:255',
                'rev_v_estado' => 'nullable|string|max:50',
            ];
        }

        $reglaArchivo = 'file|mimes:pdf,jpg,jpeg,png|max:5120';
        
        $dniRule = Rule::unique('interesados', 'dni')
            ->where(function ($query) {
            return $query->where('periodo_id', $this->periodo_id)            
            ->where('programa_id', $this->programas_id);
        });

        if ($this->interesado_id) {
            $dniRule->ignore($this->interesado_id);
        }


        $rules = [
            'horario' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $horario = strtolower(trim($value));
                    if (!$value || trim($value) === '') {
                        return;
                    }
                    // Verificar que el programa actual es CONVALIDACIONES
                    $programaActual = \App\Models\Programa::find($this->programas_id);
                    if (! $programaActual || strtoupper($programaActual->nombre) !== 'CONVALIDACIONES') {
                        // No es CONVALIDACIONES, no validar nada
                        return;
                    }
                                            
                    // Institución del programa actual
                    $institucionId = $programaActual->institucion_id;

                    // Buscar en Inscritos (solo de la misma institución)
                    $existeInscrito = \App\Models\Inscrito::whereHas('interesado', function ($q) use ($institucionId) {
                        $q->where('dni', $this->dni)
                        ->where('periodo_id', $this->periodo_id)
                        ->whereHas('programa', function ($p) use ($institucionId) {
                            $p->whereIn('nombre', ['MAESTRÍAS', 'SEGUNDA ESPECIALIDAD'])
                                ->where('institucion_id', $institucionId);
                        });
                    })->exists();

                    // Buscar en Interesados (solo de la misma institución)
                    $existeInteresado = \App\Models\Interesado::where('dni', $this->dni)
                        ->where('periodo_id', $this->periodo_id)
                        ->whereHas('programa', function ($p) use ($institucionId) {
                            $p->whereIn('nombre', ['MAESTRÍAS', 'SEGUNDA ESPECIALIDAD'])
                            ->where('institucion_id', $institucionId);
                        })->exists();
                    
                    if (($existeInscrito || $existeInteresado) && $this->horario !== 'Lunes a Jueves' ) {
                        $fail('Este horario no es compatible con el horario registrado en otro programa (MAESTRÍAS o SEGUNDA ESPECIALIDAD).');
                    }
                },
            ],
            // Campos generales
            'fecha' => 'required|date',
            'dni' => ['required', 'digits:8', $dniRule],
            'nombres' => 'required|string|max:100|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'apellidos' => 'required|string|max:100|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'ubigeo' => 'nullable|string|size:6',
            'sexo' => 'required',
            'fecha_nac' => 'required|date',
            'estado_civil' => 'required|string|max:50',
            'celular' => 'required|string|max:15',
            'correo' => 'required|email|max:100',
            'nro_referencia' => 'nullable|string|max:100',
            'mencion_bachiller' => 'nullable|string|max:100',
            'mencion_titulo' => 'nullable|string|max:100',
            'nivel' => 'nullable|string|max:100',
            'especialidad' => 'nullable|string|max:100',
            'institucion_labora' => 'nullable|string|max:255',
            'condicion' => 'nullable|string|max:255',
            'programas_id' => 'required|exists:programas,id',
            'menciones_id' => 'required|exists:menciones,id',
            'habilidades_diferentes' => 'nullable',
            'documento' => 'nullable',
            'modalidad' => 'nullable|string|max:100',
            'sede' => 'nullable|string|max:100',
            'obs_venta'=>'nullable',
            'pv_observacion' => 'nullable|string|max:255',
            'pv_estado' => 'nullable|string|max:50',
            'rev_v_observacion' => 'nullable|string|max:255',
            'rev_v_estado' => 'nullable|string|max:50',

            // Info de matricula

            
            // Lugar de nacimiento (ln_)
            'ln_pais' => 'nullable|string|max:100',
            'ln_departamento' => 'nullable|string|max:100',
            'ln_provincia' => 'nullable|string|max:100',
            'ln_distrito' => 'nullable|string|max:100',

            // Lugar de residencia (lr_)
            'lr_pais' => 'nullable|string|max:100',
            'lr_departamento' => 'nullable|string|max:100',
            'lr_provincia' => 'nullable|string|max:100',
            'lr_distrito' => 'nullable|string|max:100',
            'lr_direccion' => 'nullable|string|max:255',
        ];


        if ($this->modo !== 'edicion') {
            $rules['doc_dni'] = "nullable|$reglaArchivo";
            $rules['doc_dec_jur'] = "nullable|$reglaArchivo";
            $rules['doc_dec_jur_modalidad'] = "nullable|$reglaArchivo";
        } else {
            if ($this->doc_dni instanceof UploadedFile) {
                $rules['doc_dni'] = $reglaArchivo;
            }
            if ($this->doc_dec_jur instanceof UploadedFile) {
                $rules['doc_dec_jur'] = $reglaArchivo;
            }
            if ($this->doc_dec_jur_modalidad instanceof UploadedFile) {
                $rules['doc_dec_jur_modalidad'] = $reglaArchivo;
            }

            if ($this->doc_dec_jur_compromiso instanceof UploadedFile) {
                $rules['doc_dec_jur_compromiso'] = $reglaArchivo;
            }
        }

        // Opcionales
        foreach (
            [
                'doc_foto',
                'doc_certificado',
                'doc_bachiller',
                'doc_sunedu_bachiller',
                'doc_titulo',
                'doc_sunedu_titulo',
            ] as $campo
        ) {
            if ($this->$campo instanceof UploadedFile) {
                $rules[$campo] = $reglaArchivo;
            }
        }

        return $rules;
    }


    public function messages()
    {
        return [
            'programas_id.required'=>'El programa es requerido',
            'menciones_id.required'=>'La mención es requerido',

            'doc_dni.required' => 'El documento de DNI es obligatorio.',
            'doc_dec_jur.required' => 'La declaración jurada es obligatoria.',
            'doc_dec_jur_modalidad.required' => 'La declaración jurada de modalidad es obligatoria.',     

            '*.file' => 'El archivo debe ser un archivo válido.',
            '*.mimes' => 'El archivo debe ser de tipo: pdf, jpg, jpeg, png.',
            '*.max' => 'El archivo no debe exceder los 5MB.',

            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'El DNI ya ha sido registrado.',

            'nombres.required' => 'Los nombres son obligatorios.',
            'nombres.string' => 'Los nombres deben ser válidos.',
            'nombres.max' => 'Los nombres no deben exceder los 100 caracteres.',
            'nombres.regex' => 'Los nombres solo deben contener letras y espacios.',

            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.string' => 'Los apellidos deben ser válidos.',
            'apellidos.max' => 'Los apellidos no deben exceder los 100 caracteres.',
            'apellidos.regex' => 'Los apellidos solo deben contener letras y espacios.',

            'ubigeo.required' => 'El código UBIGEO es obligatorio.',
            'ubigeo.string' => 'El código UBIGEO debe ser una cadena válida.',
            'ubigeo.size' => 'El código UBIGEO debe tener exactamente 6 caracteres.',

            'ln_pais.required' => 'El país de nacimiento es obligatorio.',
            'ln_pais.string' => 'El país de nacimiento debe ser una cadena válida.',
            'ln_pais.max' => 'El país de nacimiento no debe exceder los 100 caracteres.',

            'ln_departamento.required' => 'El departamento de nacimiento es obligatorio.',
            'ln_departamento.string' => 'El departamento de nacimiento debe ser una cadena válida.',
            'ln_departamento.max' => 'El departamento de nacimiento no debe exceder los 100 caracteres.',

            'ln_provincia.required' => 'La provincia de nacimiento es obligatoria.',
            'ln_provincia.string' => 'La provincia de nacimiento debe ser una cadena válida.',
            'ln_provincia.max' => 'La provincia de nacimiento no debe exceder los 100 caracteres.',

            'ln_distrito.required' => 'El distrito de nacimiento es obligatorio.',
            'ln_distrito.string' => 'El distrito de nacimiento debe ser una cadena válida.',
            'ln_distrito.max' => 'El distrito de nacimiento no debe exceder los 100 caracteres.',


            'sexo.required' => 'El sexo es obligatorio.',

            'fecha.required' => 'La fecha de inscripcion es obligatoria.',
            'fecha.date' => 'La fecha de inscripcion debe ser una fecha válida.',

            'fecha_nac.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nac.date' => 'La fecha de nacimiento debe ser una fecha válida.',

            'estado_civil.required' => 'El estado civil es obligatorio.',
            'estado_civil.string' => 'El estado civil debe ser una cadena válida.',
            'estado_civil.max' => 'El estado civil no debe exceder los 50 caracteres.',

            'celular.required' => 'El número de celular es obligatorio.',
            'celular.string' => 'El número de celular debe ser una cadena válida.',
            'celular.max' => 'El número de celular no debe exceder los 15 caracteres.',

            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'El correo debe tener un formato válido.',
            'correo.max' => 'El correo no debe exceder los 100 caracteres.',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }


    private function guardarArchivos()
    {
        $periodo = Periodo::findOrFail($this->periodo_id);
        $programa = Programa::findOrFail($this->programas_id);

        $this->apellidos = Str::upper(Str::slug($this->apellidos, '_'));
        $this->dni = Str::upper($this->dni);
        $this->institucionNombre = Str::upper($this->institucionNombre);
        $nombrePeriodo = $periodo ? Str::upper(Str::slug($periodo->periodo, '_')) : 'sin_periodo';
        $nombrePrograma = $programa->nombre ? Str::upper(Str::slug($programa->nombre, '_')) : 'sin_programa';
        
        $carpetaBase = "seguimiento/{$this->institucionNombre}/inscritos/DOCS_{$this->dni}_{$this->apellidos}_{$nombrePeriodo}_{$nombrePrograma}";

        $documentos = [

            'doc_dni',
            'doc_foto',
            'doc_dec_jur',
            'doc_dec_jur_modalidad',
            'doc_certificado',
            'doc_bachiller',
            'doc_sunedu_bachiller',
            'doc_titulo',
            'doc_sunedu_titulo',
            'doc_dec_jur_compromiso',
            'constancia_ingreso',
            'credenciales'
        ];

        foreach ($documentos as $campo) {
            // Solo si el campo es un archivo nuevo
            if ($this->$campo instanceof UploadedFile) {

                // Si está en edición y el campo anterior es una ruta, lo eliminamos
                if ($this->modo === 'edicion' && is_string($this->$campo) && Storage::disk('public')->exists($this->$campo)) {
                    Storage::disk('public')->delete($this->$campo);
                }

                $nombreArchivo = $this->$campo->getClientOriginalName();
                $path = $this->$campo->storeAs($carpetaBase, $nombreArchivo, 'public');
                $this->$campo = $path;
            }
        }
    }
}
