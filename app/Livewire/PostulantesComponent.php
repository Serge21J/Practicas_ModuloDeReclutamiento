<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Postulante;
use App\Exports\PostulantesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PostulantesComponent extends Component
{
    use WithPagination;

    public $search = '';

    protected $paginationTheme = 'tailwind';

    /**
     * Renderiza la vista con la búsqueda aplicada.
     */
    public function render()
    {
        $postulantes = Postulante::query()
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('apellido', 'like', '%' . $this->search . '%')
            ->orWhere('dni', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.postulantes', [
            'postulantes' => $postulantes,
        ]);
    }

    /**
     * Exporta los postulantes a Excel.
     */
    public function exportExcel()
    {
        return Excel::download(new PostulantesExport, 'postulantes.xlsx');
    }

    /**
     * Exporta los postulantes a PDF.
     */
    public function exportPDF()
    {
        $postulantes = Postulante::all();

        $pdf = Pdf::loadView('reclutamiento.reportes.postulantes', ['postulantes' => $postulantes])
                    ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'postulantes.pdf'
        );
    }
}
