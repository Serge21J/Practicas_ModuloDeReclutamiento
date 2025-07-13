<?php

namespace App\Livewire\Partials;

use App\Models\Llamada;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;


class LlamadasRegistro extends Component
{
    use WithFileUploads;

    public $registroId, $registroType;

    public array $llamadas = [];

    public bool $cargado = false;

    protected $listeners = ['cargarLlamadas'];


    public array $rules = [
        'llamadas.*.fecha_contacto' => 'required|date',
        'llamadas.*.estado' => 'required|string',
        'llamadas.*.fase' => 'required|string',
        'llamadas.*.audio' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
    ];
    
    protected array $messages = [
        'llamadas.*.fecha_contacto.required' => 'La fecha de contacto es obligatoria.',
        'llamadas.*.fecha_contacto.date' => 'La fecha de contacto no es válida.',
    
        'llamadas.*.estado.required' => 'El estado de la llamada es obligatorio.',
        'llamadas.*.estado.string' => 'El estado debe ser un texto.',
    
        'llamadas.*.fase.required' => 'La fase de la llamada es obligatoria.',
        'llamadas.*.fase.string' => 'La fase debe ser un texto.',
    
        'llamadas.*.audio.file' => 'El archivo debe ser válido.',
        'llamadas.*.audio.mimes' => 'El audio debe estar en formato MP3, WAV u OGG.',
        'llamadas.*.audio.max' => 'El archivo de audio no debe superar los 5MB.',
    ];

    public function cargarLlamadas()
    {
        $this->llamadas = Llamada::where('registro_id', $this->registroId)
            ->where('registro_type', $this->registroType)
            ->orderBy('fecha_contacto', 'desc')  // Orden descendente por fecha_contacto
            ->get()
            ->map(function ($llamada) {
                return [
                    'id' => $llamada->id,
                    'fase' => $llamada->fase,
                    'estado' => $llamada->estado,
                    'fecha_contacto' => $llamada->fecha_contacto->format('Y-m-d\TH:i'),
                    'audio' => null,
                    'audio_url' => $llamada->audio_path ? asset('storage/' . $llamada->audio_path) : null,
                    'observaciones' => $llamada->observaciones,
                    'readonly' => true,
                ];
            })
            ->toArray();
        
        $this->cargado = true;
    }


    public function mount(int $registroId, string $registroType)
    {
        $this->registroId = $registroId;
        $this->registroType = $registroType;
        
        
    }

    public function render()
    {
        return view('livewire.partials.llamadas-registro');
    }



    public function agregarFilaLlamada()
    {
        $fase = match ($this->registroType) {
            \App\Models\DataInternaRegistro::class => 'DINTERNA',
            \App\Models\Interesado::class => 'INTERESADO',
            \App\Models\Inscrito::class => 'INSCRITO',
            default => '',
        };

         $nuevaFila = [
            'fecha_contacto' => now()->format('Y-m-d\TH:i'),
            'estado' => '',
            'fase' => $fase,
            'audio' => null,
            'observaciones' => '',
        ];

        // Inserta la fila al inicio
        array_unshift($this->llamadas, $nuevaFila);

    }

    public function updatedLlamadas($value, $key)
    {
        [$index, $campo] = explode('.', $key);
    
        // Si el campo modificado es el archivo de audio
        if ($campo === 'audio' && isset($this->llamadas[$index]['audio'])) {
            $file = $this->llamadas[$index]['audio'];
            // Verifica que sea archivo temporal
            if ($file instanceof TemporaryUploadedFile) {
                // Guarda la URL temporal para previsualizar el audio
                $this->llamadas[$index]['audio_url'] = $file->temporaryUrl();
                
            }

        }
    }
    
    // Método único para validar cualquier campo actualizado
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }


    public function guardarFilaLlamada($index): void
    {
        $llamada = $this->llamadas[$index];

        $rules = [
            "llamadas.$index.fecha_contacto" => $this->rules['llamadas.*.fecha_contacto'],
            "llamadas.$index.estado" => $this->rules['llamadas.*.estado'],
            "llamadas.$index.fase" => $this->rules['llamadas.*.fase'],
            "llamadas.$index.audio" => $this->rules['llamadas.*.audio'],
        ];
    
        $messages = [
            "llamadas.$index.fecha_contacto.required" => $this->messages['llamadas.*.fecha_contacto.required'],
            "llamadas.$index.fecha_contacto.date" => $this->messages['llamadas.*.fecha_contacto.date'],
    
            "llamadas.$index.estado.required" => $this->messages['llamadas.*.estado.required'],
            "llamadas.$index.estado.string" => $this->messages['llamadas.*.estado.string'],
    
            "llamadas.$index.fase.required" => $this->messages['llamadas.*.fase.required'],
            "llamadas.$index.fase.string" => $this->messages['llamadas.*.fase.string'],
    
            "llamadas.$index.audio.file" => $this->messages['llamadas.*.audio.file'],
            "llamadas.$index.audio.mimes" => $this->messages['llamadas.*.audio.mimes'],
            "llamadas.$index.audio.max" => $this->messages['llamadas.*.audio.max'],
        ];
    
        $this->validate($rules, $messages);

        // Validación básica
        

        // Guardar audio si se ha subido
        $filePath = null;
        if (isset($llamada['audio']) && is_object($llamada['audio'])) {
            $timestamp = now()->format('YmdHis'); // Ejemplo: 20250611_153045
            $registroId = $this->registroId;
            $originalName = $llamada['audio']->getClientOriginalName();
            $fileName = "{$timestamp}_{$registroId}_{$originalName}";

            $filePath = $llamada['audio']->storeAs('llamadas', $fileName, 'public');
        }


        // Crear registro en la base de datos
        Llamada::create([
            'registro_id' => $this->registroId,
            'registro_type' => $this->registroType,
            'fase' => $llamada['fase'],
            'estado' => $llamada['estado'],
            'fecha_contacto' => $llamada['fecha_contacto'],
            'audio_path' => $filePath,
            'observaciones' => $llamada['observaciones'],
        ]);

        // Quitar la fila de la interfaz y reindexar
        unset($this->llamadas[$index]);

        $this->cargarLlamadas();

        $this->llamadas = array_values($this->llamadas);
    }



    public function quitarFilaLlamada($index)
    {
        unset($this->llamadas[$index]);
        $this->llamadas = array_values($this->llamadas);
    }


    
}