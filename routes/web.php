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

// MÓDULO DE RECLUTAMIENTO (Nuevos Livewire Components)
use App\Livewire\Reclutamiento\Infraestructura\CrudUsuario;
use App\Livewire\Reclutamiento\Catalogos\CrudEstadoPostulacion;
use App\Livewire\Reclutamiento\Catalogos\CrudTipoDocumento;
use App\Livewire\Reclutamiento\Catalogos\CrudFuenteReclutamiento;
use App\Livewire\Reclutamiento\Procesos\CrudVacante;
use App\Livewire\Reclutamiento\Procesos\CrudPostulante;
use App\Livewire\Reclutamiento\Procesos\CrudPostulacion;

// Los componentes de Detalle (FormEntrevista, etc.) se eliminan de los imports,
// ya que no tienen rutas propias y serán utilizados dentro de CrudPostulacion.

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
    Route::get('/reclutamiento/usuarios', CrudUsuario::class)->name('reclutamiento.usuarios');

    // CATÁLOGOS BASE
    Route::prefix('reclutamiento/catalogos')->name('reclutamiento.catalogos.')->group(function () {
        
        // Estados de Postulación
        Route::get('/estados', CrudEstadoPostulacion::class)->name('estados');
        
        // Tipos de Documento
        Route::get('/tipos-documento', CrudTipoDocumento::class)->name('tipos-documento');
        
        // Fuentes de Reclutamiento
        Route::get('/fuentes', CrudFuenteReclutamiento::class)->name('fuentes');
    });

    // ENTIDADES PRINCIPALES Y FLUJO DEL PROCESO
    Route::prefix('reclutamiento')->name('reclutamiento.')->group(function () {
        
        // Gestión de Vacantes (CRUD)
        Route::get('/vacantes', CrudVacante::class)->name('vacantes.index');
        
        // Gestión de Postulantes (CRUD)
        Route::get('/postulantes', CrudPostulante::class)->name('postulantes.index');

        // Gestión del Flujo de Postulaciones (Tabla principal)
        Route::get('/postulaciones', CrudPostulacion::class)->name('postulaciones.index');
        
        // Vista de DETALLE del proceso (Historial, Entrevistas, Evaluaciones, Documentos)
        // El componente CrudPostulacion gestionará la vista de detalle cuando se le pase el parámetro.
        Route::get('/postulaciones/{postulacion}', CrudPostulacion::class)->name('postulaciones.show');

    });

});

require __DIR__.'/auth.php';