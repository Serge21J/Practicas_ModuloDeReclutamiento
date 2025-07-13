<?php

namespace App\Livewire\Inventario;

use App\Exports\InventarioExport;
use App\Models\ImagenInventario;
use App\Models\Inventario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\DNS1D;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ListadoInventario extends Component
{

    use WithFileUploads;

    public $search = '';
    public $modoEdicion = false;
    public $modalInventario = false;
    public $codigo, $cantidad, $clasificacion, $descripcion, $marca, $modelo,
       $serie, $color, $estado, $area, $piso, $vida_util, $inventarioId, $codigo_barras;
    public $imagenes = [];
    public $imagenesExistentes = [];
    public $infoEscaneada = null;

    protected $listeners = ['codigoEscaneado' => 'buscarPorCodigo'];

    protected function rules()
    {
        $rules = [
            'codigo' => 'required|string|unique:inventarios,codigo',
            'cantidad' => 'required|integer|min:1',
            'clasificacion' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'marca' => 'nullable|string',
            'modelo' => 'nullable|string',
            'serie' => 'nullable|string',
            'color' => 'nullable|string',
            'estado' => 'nullable|string',
            'area' => 'nullable|string',
            'piso' => 'nullable|string',
            'vida_util' => 'nullable|integer|min:0',
            'imagenes.*' => 'nullable|image|max:2048',
        ];

        // Si está en modo edición, el código puede ser el mismo del actual
        if ($this->modoEdicion && $this->inventarioId) {
            $rules['codigo'] = 'required|string|unique:inventarios,codigo,' . $this->inventarioId;
        }

        return $rules;
    }

    protected function messages()
    {
        return [
            'codigo.required' => 'El campo código es obligatorio.',
            'codigo.string' => 'El código debe ser una cadena de texto.',
            'codigo.unique' => 'Este código ya está registrado.',

            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',

            'clasificacion.string' => 'La clasificación debe ser una cadena de texto.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'marca.string' => 'La marca debe ser una cadena de texto.',
            'modelo.string' => 'El modelo debe ser una cadena de texto.',
            'serie.string' => 'La serie debe ser una cadena de texto.',
            'color.string' => 'El color debe ser una cadena de texto.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'area.string' => 'El área debe ser una cadena de texto.',
            'piso.string' => 'El piso debe ser una cadena de texto.',

            'vida_util.integer' => 'La vida útil debe ser un número entero.',
            'vida_util.min' => 'La vida útil no puede ser negativa.',

            'imagenes.*.image' => 'Cada archivo debe ser una imagen válida (jpg, png, etc).',
            'imagenes.*.max' => 'Cada imagen no debe superar los 2MB.',
        ];
    }

    public function abrirModalInventario()
    {
        $this->resetErrorBag();
        $this->limpiar();
        $this->modoEdicion = false;
        $this->modalInventario = true; // si estás usando una propiedad para el modal
    }

    public function eliminarImagenExistente($id)
    {
        $img = ImagenInventario::find($id);
        if ($img) {
            Storage::disk('public')->delete($img->ruta);
            $img->delete();
        }
        // remueve del array para que desaparezca en UI
        $this->imagenesExistentes = array_filter(
            $this->imagenesExistentes,
            fn($i) => $i['id'] !== $id
        );
    }

    public function quitarImagen($index)
    {
        unset($this->imagenes[$index]);
        $this->imagenes = array_values($this->imagenes);
    }

    public function limpiar()
    {
        $this->reset([
            'codigo',
            'cantidad',
            'clasificacion',
            'descripcion',
            'marca',
            'modelo',
            'serie',
            'color',
            'estado',
            'area',
            'piso',
            'vida_util',
            'imagenes',
            'codigo_barras'
        ]);
        
        $this->resetErrorBag();
        $this->resetValidation();
    }

    // Método único para validar cualquier campo actualizado
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }



    public function generarCodigoYBarras($codigo): array
{
    $nombreArchivo = "barcode_{$codigo}.png";
    $rutaRelativa = "inventario/codigos/{$nombreArchivo}";
    $contenidoCodigoBarras = "{$codigo}";

    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
    $barcode = $generator->getBarcode($contenidoCodigoBarras, $generator::TYPE_CODE_128);

    // Crear imagen desde el binario
    $originalImage = imagecreatefromstring($barcode);

    // Tamaño original
    $originalWidth = imagesx($originalImage);
    $originalHeight = imagesy($originalImage);

    // Factor de escala
    $scale = 3;
    $barcodeWidth = $originalWidth * $scale;
    $barcodeHeight = $originalHeight * $scale;

    // Altura extra para el texto (40px)
    $textHeight = 40;

    // Crear imagen final con espacio para el texto
    $finalImage = imagecreatetruecolor($barcodeWidth, $barcodeHeight + $textHeight);

    // Fondo blanco
    $white = imagecolorallocate($finalImage, 255, 255, 255);
    imagefill($finalImage, 0, 0, $white);

    // Copiar el código de barras escalado
    imagecopyresampled($finalImage, $originalImage, 0, 0, 0, 0, $barcodeWidth, $barcodeHeight, $originalWidth, $originalHeight);

    // Color negro para el texto
    $black = imagecolorallocate($finalImage, 0, 0, 0);

    // Agregar el texto centrado
    $fontSize = 5; // GD built-in font
    $textWidth = imagefontwidth($fontSize) * strlen($contenidoCodigoBarras);
    $textX = ($barcodeWidth - $textWidth) / 2;
    $textY = $barcodeHeight + 10; // 10px de margen arriba

    imagestring($finalImage, $fontSize, $textX, $textY, $contenidoCodigoBarras, $black);

    // Guardar en buffer
    ob_start();
    imagepng($finalImage);
    $output = ob_get_clean();

    // Guardar en disco
    Storage::disk('public')->put($rutaRelativa, $output);

    // Liberar memoria
    imagedestroy($originalImage);
    imagedestroy($finalImage);

    return [
        'codigo' => $codigo,
        'codigo_barras_path' => $rutaRelativa,
    ];
}



    public function guardar()
    {
        $this->validate($this->rules(), $this->messages());

        if ($this->modoEdicion && $this->inventarioId) {
            // Estamos editando
            $inventario = Inventario::findOrFail($this->inventarioId);

            $inventario->update([
                'codigo' => $this->codigo,
                'cantidad' => $this->cantidad,
                'clasificacion' => $this->clasificacion,
                'descripcion' => $this->descripcion,
                'marca' => $this->marca,
                'modelo' => $this->modelo,
                'serie' => $this->serie,
                'color' => $this->color,
                'estado' => $this->estado,
                'area' => $this->area,
                'piso' => $this->piso,
                'vida_util' => $this->vida_util,
            ]);
        } else {
            // Estamos creando
            $inventario = Inventario::create([
                'codigo' => $this->codigo,
                'cantidad' => $this->cantidad,
                'clasificacion' => $this->clasificacion,
                'descripcion' => $this->descripcion,
                'marca' => $this->marca,
                'modelo' => $this->modelo,
                'serie' => $this->serie,
                'color' => $this->color,
                'estado' => $this->estado,
                'area' => $this->area,
                'piso' => $this->piso,
                'vida_util' => $this->vida_util,
            ]);
        }

        // Subir nuevas imágenes si se agregaron
        if ($this->imagenes) {
            foreach ($this->imagenes as $imagen) {
                $path = $imagen->store('inventario', 'public');

                ImagenInventario::create([
                    'inventario_id' => $inventario->id,
                    'ruta' => $path,
                ]);
            }
        }

        // Siempre generar/actualizar el código de barras
        $inventario->codigo_barras = $this->generarCodigoYBarras($this->codigo)['codigo_barras_path'];
        $inventario->save();

        session()->flash('message', $this->modoEdicion ? 'Inventario actualizado correctamente.' : 'Inventario creado correctamente.');
        $this->limpiar();
        $this->modalInventario = false;
        $this->dispatch('data-changed', 'Registro guardado con éxito!');
    }

    


    public function editar($id)
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->modoEdicion = true;
        $this->modalInventario = true;
        $this->inventarioId = $id;

        $inventario = Inventario::with('imagenes')->findOrFail($id);

        // Carga los campos del inventario
        $this->codigo = $inventario->codigo;
        $this->cantidad = $inventario->cantidad;
        $this->clasificacion = $inventario->clasificacion;
        $this->descripcion = $inventario->descripcion;
        $this->marca = $inventario->marca;
        $this->modelo = $inventario->modelo;
        $this->serie = $inventario->serie;
        $this->color = $inventario->color;
        $this->estado = $inventario->estado;
        $this->area = $inventario->area;
        $this->piso = $inventario->piso;
        $this->vida_util = $inventario->vida_util;
        $this->codigo_barras = $inventario->codigo_barras;

        // Carga imágenes guardadas
        $this->imagenesExistentes = $inventario->imagenes->map(function ($img) {
            return [
                'id' => $img->id,
                'url' => asset('storage/' . $img->ruta),
            ];
        })->toArray();

        $this->imagenes = []; // Nuevas imágenes
    }

    public function buscarPorCodigo($codigo)
    {
        // Buscar en la base de datos
        $this->infoEscaneada= Inventario::where('codigo', $codigo)->first();
    }

    public function baseQuery()
    {
        return Inventario::with('imagenes')
            ->when($this->search, function ($query) {
                $query->where(function($q) {
                    $q->where('codigo', 'like', '%' . $this->search . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->search . '%')
                        ->orWhere('marca', 'like', '%' . $this->search . '%')
                        ->orWhere('modelo', 'like', '%' . $this->search . '%');
                });
            });
    }

    public function render()
    {
        $inventarios = $this->baseQuery()->paginate(15);

        
        return view('livewire.inventario.listado-inventario', [
            'inventarios' => $inventarios,
        ]);
    }

    public function exportarInventario()
    {
        $datos = $this->baseQuery()->get();

        return Excel::download(new InventarioExport($datos), 'inventario.xlsx');
    }

    
    public function exportarInventarioPDF()   
    {
        $inventarios = $this->baseQuery()->get(); // sin paginar

        $pdf = Pdf::loadView('pdf.inventario.inventario', compact('inventarios'))->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->stream()),
            'inventario.pdf'
        );
    }

    public function resetearInfoEscaneada()
    {
        $this->infoEscaneada = null;
    }
}
