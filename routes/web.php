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


use App\Livewire\Usuarios\FormularioPermisos;
use App\Livewire\Usuarios\FormularioRoles;
use App\Livewire\Usuarios\FormularioUsers;
use App\Models\Periodo;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/crear-storage-link', function () {
    Artisan::call('storage:link');
    return 'Enlace simb贸lico creado con 茅xito.';
});

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::view('dashboard', 'dashboard')->middleware(['verified'])->name('dashboard');

    Route::view('profile', 'profile')->name('profile');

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

    Route::get('/inventario', ListadoInventario::class)
        ->name('inventario.listado');

    Route::get('/users/gestion',FormularioUsers::class)->name('users.gestion');
    Route::get('/users/permisos',FormularioPermisos::class)->name('users.permisos');
    Route::get('/users/roles',FormularioRoles::class)->name('users.roles');


});




require __DIR__.'/auth.php';
