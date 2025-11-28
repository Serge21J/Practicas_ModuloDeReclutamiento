<?php

namespace App\Livewire\Reclutamiento\Detalle;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;
use App\Models\Postulacion;
use App\Models\DocumentoPostulante;
use App\Models\TipoDocumentoPostulante;

class FormDocumento extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $postulacion;
    public $postulante;
    public $tiposDocumento;

    public $tipo_documento_postulante_id;
    public $archivo;
    public $descripcion;
    public $documento_id = null;

    public $isModalOpen = false;
    public $editMode = false;

    protected $rules = [
        'tipo_documento_postulante_id' => 'required|exists:tipo_documento_postulantes,id',
        'archivo' => 'nullable|file|max:10240|mimes:pdf,jpg,jpeg,png',
        'descripcion' => 'nullable|string|max:255',
    ];

    protected $messages = [
        'tipo_documento_postulante_id.required' => 'El tipo de documento es obligatorio.',
        'tipo_documento_postulante_id.exists' => 'El tipo de documento seleccionado no es válido.',
        'archivo.required' => 'El archivo es obligatorio.',
        'archivo.file' => 'El archivo debe ser un archivo válido.',
        'archivo.max' => 'El archivo no debe superar los 10 MB.',
        'archivo.mimes' => 'El archivo debe ser un PDF, JPG, JPEG o PNG.',
        'descripcion.string' => 'La descripción debe ser una cadena de texto.',
        'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
    ];

    protected $paginationTheme = 'tailwind';

    public function mount($postulacion)
    {
        $this->postulacion = Postulacion::with('postulante')->findOrFail($postulacion);
        $this->postulante = $this->postulacion->postulante ?? null;
        $this->tiposDocumento = TipoDocumentoPostulante::activos()->orderBy('nombre')->get();
    }

    public function openModal()
    {
        $this->reset(['tipo_documento_postulante_id', 'archivo', 'descripcion', 'documento_id', 'editMode']);
        $this->isModalOpen = true;
        $this->editMode = false;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->editMode = false;
    }

    private function getCarpetaPostulante()
    {
        $nombre   = $this->postulante->nombre ?? '';
        $apellido = $this->postulante->apellido ?? '';

        $carpeta = trim($nombre . ' ' . $apellido);

        if ($carpeta === '') {
            $carpeta = 'postulante_' . $this->postulante->id;
        }

        $carpeta = preg_replace('/[^A-Za-z0-9\- ]/', '', $carpeta);
        $carpeta = str_replace(' ', '_', $carpeta);

        return $carpeta;
    }

    public function editar($id)
    {
        $documento = DocumentoPostulante::findOrFail($id);

        $this->documento_id = $documento->id;
        $this->tipo_documento_postulante_id = $documento->tipo_documento_postulante_id;
        $this->descripcion = $documento->descripcion;
        $this->archivo = null;

        $this->editMode = true;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $nombreCarpeta = $this->getCarpetaPostulante();
        $rutaBase = "documentos_postulantes/$nombreCarpeta";

        if (!Storage::disk('public')->exists($rutaBase)) {
            Storage::disk('public')->makeDirectory($rutaBase);
        }

        // EDITAR
        if ($this->editMode && $this->documento_id) {

            $documento = DocumentoPostulante::findOrFail($this->documento_id);

            if ($this->archivo) {
                if (Storage::disk('public')->exists($documento->archivo)) {
                    Storage::disk('public')->delete($documento->archivo);
                }

                $nombreArchivo = $this->archivo->getClientOriginalName();
                $path = $this->archivo->storeAs($rutaBase, $nombreArchivo, 'public');

                $documento->archivo = $path;
            }

            $documento->update([
                'tipo_documento_postulante_id' => $this->tipo_documento_postulante_id,
                'descripcion' => $this->descripcion,
                'fecha_subida' => now(),
            ]);

            session()->flash('success', 'Documento actualizado correctamente.');

        } 
        // CREAR
        else {

            $this->validate([
                'archivo' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png',
            ]);

            $nombreArchivo = $this->archivo->getClientOriginalName();
            $path = $this->archivo->storeAs($rutaBase, $nombreArchivo, 'public');

            DocumentoPostulante::create([
                'postulante_id' => $this->postulante->id,
                'tipo_documento_postulante_id' => $this->tipo_documento_postulante_id,
                'archivo' => $path,
                'descripcion' => $this->descripcion,
                'fecha_subida' => now(),
            ]);

            session()->flash('success', 'Documento subido correctamente.');
        }

        $this->closeModal();
    }

    public function eliminar($id)
    {
        $documento = DocumentoPostulante::findOrFail($id);

        if (Storage::disk('public')->exists($documento->archivo)) {
            Storage::disk('public')->delete($documento->archivo);
        }

        $documento->delete();
        session()->flash('success', 'Documento eliminado correctamente.');
    }

    public function descargar($id)
    {
        return redirect()->route('reclutamiento.documentos.descargar', $id);
    }

    public function volver()
    {
        return redirect()->route('reclutamiento.postulaciones.index');
    }

    public function render()
    {
        $documentos = $this->postulante
            ? DocumentoPostulante::with('tipoDocumento')
                ->where('postulante_id', $this->postulante->id)
                ->latest()
                ->paginate(5)
            : collect();

        $tiposDocumento = TipoDocumentoPostulante::activos()
            ->orderBy('nombre')
            ->get();

        return view('livewire.reclutamiento.detalle.form-documento', [
            'documentos' => $documentos,
            'tiposDocumento' => $tiposDocumento,
            'isModalOpen' => $this->isModalOpen,
            'editMode' => $this->editMode,
        ]);
    }
}
