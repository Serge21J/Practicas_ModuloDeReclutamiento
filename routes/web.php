<?php

use App\Livewire\Graficos\GraficosSeguimiento;
use App\Livewire\Inventario\ListadoInventario;

use App\Livewire\Seguimiento\DataInterna\FormularioDataInterna;
use App\Livewire\Seguimiento\Inscrito\FormularioInscrito;
use App\Livewire\Seguimiento\Inscrito\ListadoInscritos;
use App\Livewire\Seguimiento\Interesado\DataLiberada;
use App\Livewire\Seguimiento\Interesado\FormularioInteresado;
use App\Livewire\Seguimiento\Otros\Periodos;
use App\Livewire\Seguimiento\Otros\Eventos;

// MÓDULO DE RECLUTAMIENTO
use App\Livewire\Reclutamiento\Infraestructura\CrudUsuario;
use App\Livewire\Reclutamiento\Catalogos\CrudEstadoPostulacion;
use App\Livewire\Reclutamiento\Catalogos\CrudTipoDocumento;
use App\Livewire\Reclutamiento\Catalogos\CrudFuenteReclutamiento;
use App\Livewire\Reclutamiento\Catalogos\CrudTipoDocumentoPostulante;
use App\Livewire\Reclutamiento\Procesos\CrudVacante;
use App\Livewire\Reclutamiento\Procesos\CrudPostulante;
use App\Livewire\Reclutamiento\Procesos\CrudPostulacion;
use App\Livewire\Reclutamiento\Detalle\FormDocumento;
use App\Livewire\Reclutamiento\Detalle\FormEntrevista;
use App\Livewire\Reclutamiento\Detalle\FormEvaluacion;
use App\Livewire\Reclutamiento\Detalle\FormObservacion;

use App\Models\DocumentoPostulante;
use Illuminate\Support\Facades\Storage;


use App\Livewire\Usuarios\FormularioPermisos;
use App\Livewire\Usuarios\FormularioRoles;
use App\Livewire\Usuarios\FormularioUsers;

use App\Models\Periodo;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Ruta para crear el enlace simbólico (Storage Link)
Route::get('/crear-storage-link', function () {
    Artisan::call('storage:link');
    return 'Enlace simbólico creado con éxito.';
});

// Redirección de la raíz al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Todas las rutas que requieren autenticación
Route::middleware(['auth'])->group(function () {

    Route::view('dashboard', 'dashboard')->middleware(['verified'])->name('dashboard');

    Route::view('profile', 'profile')->name('profile');

    // --- MÓDULO DE SEGUIMIENTO ---
    
    Route::get('/seguimiento/{institucion}/data-interna', FormularioDataInterna::class)
        ->name('seguimiento.institucion.data-interna');

    Route::get('/seguimiento/{institucion}/interesados', FormularioInteresado::class)
        ->name('seguimiento.institucion.interesados');

    Route::get('/seguimiento/{institucion}/dataliberada', DataLiberada::class)
        ->name('seguimiento.institucion.dataliberada');

    Route::get('/seguimiento/{institucion}/inscribir/{interesado}', FormularioInscrito::class)
        ->name('inscrito.registro');

    Route::get('/seguimiento/{institucion}/inscritos', ListadoInscritos::class)
        ->name('seguimiento.institucion.inscritos');

    Route::get('/seguimiento/{institucion}/graficos', GraficosSeguimiento::class)
        ->name('seguimiento.institucion.graficos');

    Route::get('/seguimiento/otros/periodos', Periodos::class)
    ->name('seguimiento.otros.periodos');
    
    Route::get('/seguimiento/otros/eventos', Eventos::class)
    ->name('seguimiento.otros.eventos');

    // --- INVENTARIO ---

    Route::get('/inventario', ListadoInventario::class)
        ->name('inventario.listado');

    // --- GESTIÓN DE USUARIOS Y PERMISOS ---

    Route::get('/users/gestion',FormularioUsers::class)->name('users.gestion');
    Route::get('/users/permisos',FormularioPermisos::class)->name('users.permisos');
    Route::get('/users/roles',FormularioRoles::class)->name('users.roles');

// --- MÓDULO DE RECLUTAMIENTO ---

// GESTIÓN DE USUARIOS DEL SISTEMA
Route::get('/reclutamiento/usuarios', CrudUsuario::class)
    ->name('reclutamiento.usuarios')
    ->middleware(['auth']);

// ------------------------
// CATÁLOGOS BASE
// ------------------------
Route::prefix('reclutamiento/catalogos')->name('reclutamiento.catalogos.')->group(function () {

    Route::get('/estados', CrudEstadoPostulacion::class)
        ->name('estados')
        ->middleware(['auth']);

    Route::get('/tipos-documento', CrudTipoDocumento::class)
        ->name('tipos-documento')
        ->middleware(['auth']);

    Route::get('/fuentes', CrudFuenteReclutamiento::class)
        ->name('fuentes')
        ->middleware(['auth']);
});

// ------------------------
// PROCESOS PRINCIPALES
// ------------------------
Route::prefix('reclutamiento')->name('reclutamiento.')->group(function () {

    Route::get('/vacantes', CrudVacante::class)
        ->name('vacantes.index')
        ->middleware(['auth']);

    Route::get('/postulantes', CrudPostulante::class)
        ->name('postulantes.index')
        ->middleware(['auth']);

    Route::get('/postulaciones', CrudPostulacion::class)
        ->name('postulaciones.index')
        ->middleware(['auth']);

    Route::get('/postulaciones/{postulacion}', CrudPostulacion::class)
        ->name('postulaciones.show')
        ->can('reclutamiento.postulaciones.show');
});

// ------------------------
// DETALLES DE POSTULACIÓN (Submódulos)
// ------------------------
Route::prefix('reclutamiento/postulaciones')->name('reclutamiento.postulaciones.')->group(function () {

    Route::get('/{postulacion}/documentos', FormDocumento::class)
        ->name('documentos')
        ->middleware(['auth']);

    Route::get('/entrevistas', FormEntrevista::class)
        ->name('entrevistas')
        ->can('reclutamiento.postulaciones.entrevistas');

    Route::get('/evaluaciones', FormEvaluacion::class)
        ->name('evaluaciones')
        ->can('reclutamiento.postulaciones.evaluaciones');

    Route::get('/observaciones', FormObservacion::class)
        ->name('observaciones')
        ->can('reclutamiento.postulaciones.observaciones');
}); 
// ------------------------
// DESCARGA SEGURA DE DOCUMENTOS
// ------------------------
Route::get('/reclutamiento/documentos/{id}/descargar', function ($id) {
    $documento = DocumentoPostulante::findOrFail($id);

    if (Storage::disk('public')->exists($documento->archivo)) {
        return response()->download(storage_path('app/public/' . $documento->archivo));
    }

    abort(404, 'Archivo no encontrado.');
})->name('reclutamiento.documentos.descargar')->middleware(['auth']);
}); 

require __DIR__.'/auth.php';