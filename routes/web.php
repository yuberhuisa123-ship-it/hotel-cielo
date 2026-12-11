<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\ReservaPublicaController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HuespedController;
use App\Http\Controllers\ReservacionController;
use App\Models\Reservacion;
use App\Models\Huesped;
use App\Models\Habitacion;
use App\Models\TipoHabitacion;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ReembolsoController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ConsumoServicioController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReporteController;

// ==========================================
// PÁGINA PÚBLICA
// ==========================================

Route::get('/', function () {
    return view('hotel.inicio');
})->name('inicio');

// ==========================================
// RESERVACIONES PÚBLICAS
// ==========================================

Route::post('/disponibilidad', [DisponibilidadController::class, 'buscar'])
    ->name('disponibilidad.buscar');

Route::post('/reservar', [ReservaPublicaController::class, 'iniciar'])
    ->name('reserva.iniciar');

Route::post('/reservar/guardar', [ReservaPublicaController::class, 'guardar'])
    ->name('reserva.guardar');

Route::get('/reservacion/confirmacion/{codigo}', function ($codigo) {
    $reservacion = Reservacion::with([
        'huesped',
        'habitacion.tipoHabitacion'
    ])->where('codigo', $codigo)->firstOrFail();

    return view('hotel.confirmacion', compact('reservacion'));
})->name('reserva.confirmacion');

// ==========================================
// PERFIL DE USUARIO
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// ==========================================
// PANEL DEL ADMINISTRADOR
// ==========================================

Route::middleware(['auth', 'rol:Administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {

            $totalReservaciones = Reservacion::count();
            $totalHuespedes = Huesped::count();
            $totalHabitaciones = Habitacion::count();
            $totalCategorias = TipoHabitacion::count();

            $habitacionesDisponibles = Habitacion::where('estado', 'disponible')->count();
            $habitacionesOcupadas = Habitacion::where('estado', 'ocupada')->count();
            $habitacionesLimpieza = Habitacion::where('estado', 'limpieza')->count();
            $habitacionesMantenimiento = Habitacion::where('estado', 'mantenimiento')->count();

            return view('dashboard', compact(
                'totalReservaciones',
                'totalHuespedes',
                'totalHabitaciones',
                'totalCategorias',
                'habitacionesDisponibles',
                'habitacionesOcupadas',
                'habitacionesLimpieza',
                'habitacionesMantenimiento'
            ));

        })->name('dashboard');

        // HABITACIONES
        Route::get('/habitaciones', [HabitacionController::class, 'index'])
            ->name('habitaciones.index');

        // HUÉSPEDES
        Route::resource('/huespedes', HuespedController::class)
            ->parameters(['huespedes' => 'huesped']);
        // RESERVACIONES
        Route::resource('/reservaciones', ReservacionController::class)
            ->except(['show'])
            ->parameters(['reservaciones' => 'reservacion']);
        Route::resource('/pagos', PagoController::class)
            ->only(['index', 'create', 'store']);
        Route::resource('/reembolsos', ReembolsoController::class)
            ->only(['index', 'create', 'store']);
        Route::post('/reembolsos/{reembolso}/completar', [ReembolsoController::class, 'completar'])
            ->name('reembolsos.completar');
        Route::post('/reembolsos/{reembolso}/fallido', [ReembolsoController::class, 'fallido'])
            ->name('reembolsos.fallido');
        Route::resource('/servicios', ServicioController::class)
            ->except(['show', 'destroy']);
        Route::post('/servicios/{servicio}/estado', [ServicioController::class, 'cambiarEstado'])
            ->name('servicios.estado');
        Route::resource('/consumos', ConsumoServicioController::class)
            ->only(['index', 'create', 'store']);
        Route::post('/consumos/{consumo}/cancelar', [ConsumoServicioController::class, 'cancelar'])
            ->name('consumos.cancelar');
        // USUARIOS
        Route::resource('/usuarios', UsuarioController::class)
            ->except(['show'])
            ->parameters(['usuarios' => 'usuario']);
        // REPORTES
        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');

    });

// ==========================================
// PANEL DEL RECEPCIONISTA
// ==========================================

Route::middleware(['auth', 'rol:Recepcionista'])
    ->prefix('recepcion')
    ->name('recepcion.')
    ->group(function () {

        Route::get('/dashboard', function () {

            $totalReservaciones = Reservacion::count();
            $totalHuespedes = Huesped::count();
            $totalHabitaciones = Habitacion::count();
            $totalCategorias = TipoHabitacion::count();

            $habitacionesDisponibles = Habitacion::where('estado', 'disponible')->count();
            $habitacionesOcupadas = Habitacion::where('estado', 'ocupada')->count();
            $habitacionesLimpieza = Habitacion::where('estado', 'limpieza')->count();
            $habitacionesMantenimiento = Habitacion::where('estado', 'mantenimiento')->count();

            return view('dashboard', compact(
                'totalReservaciones',
                'totalHuespedes',
                'totalHabitaciones',
                'totalCategorias',
                'habitacionesDisponibles',
                'habitacionesOcupadas',
                'habitacionesLimpieza',
                'habitacionesMantenimiento'
            ));

        })->name('dashboard');

        // HABITACIONES
        Route::get('/habitaciones', [HabitacionController::class, 'index'])
            ->name('habitaciones.index');

        // HUÉSPEDES
        Route::resource('/huespedes', HuespedController::class)
            ->parameters(['huespedes' => 'huesped']);
        // RESERVACIONES
        Route::resource('/reservaciones', ReservacionController::class)
            ->except(['show'])
            ->parameters(['reservaciones' => 'reservacion']);
        Route::resource('/pagos', PagoController::class)
            ->only(['index', 'create', 'store']);
        Route::resource('/consumos', ConsumoServicioController::class)
            ->only(['index', 'create', 'store']);
        Route::post('/consumos/{consumo}/cancelar', [ConsumoServicioController::class, 'cancelar'])
            ->name('consumos.cancelar');
    });

require __DIR__.'/auth.php';
