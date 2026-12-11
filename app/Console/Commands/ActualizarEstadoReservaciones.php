<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservacion;
use Illuminate\Support\Facades\DB;

class ActualizarEstadoReservaciones extends Command
{
    protected $signature = 'hotel:actualizar-reservaciones';

    protected $description = 'Actualiza automáticamente los estados de reservaciones y habitaciones según sus fechas';

    public function handle()
    {
        $hoy = now()->toDateString();

        // 1. INICIO DE ESTADÍA
        // Si llega la fecha de entrada y todavía no llega
        // la fecha de salida, la reservación pasa a en_curso.

        $reservacionesEntrada = Reservacion::whereIn('estado', [
                'pendiente',
                'confirmada'
            ])
            ->whereDate('fecha_entrada', '<=', $hoy)
            ->whereDate('fecha_salida', '>', $hoy)
            ->get();

        foreach ($reservacionesEntrada as $reservacion) {
            DB::transaction(function () use ($reservacion) {

                $actual = Reservacion::lockForUpdate()
                    ->find($reservacion->id);

                if (!$actual || !in_array($actual->estado, [
                    'pendiente',
                    'confirmada'
                ])) {
                    return;
                }

                $habitacion = $actual->habitacion()
                    ->lockForUpdate()
                    ->first();

                if (!$habitacion) {
                    return;
                }

                $actual->update([
                    'estado' => 'en_curso'
                ]);

                $habitacion->update([
                    'estado' => 'ocupada'
                ]);
            });
        }

        // 2. FIN DE ESTADÍA
        // Al llegar la fecha de salida, finaliza la reservación
        // y la habitación pasa a limpieza.

        $reservacionesSalida = Reservacion::where('estado', 'en_curso')
            ->whereDate('fecha_salida', '<=', $hoy)
            ->get();

        foreach ($reservacionesSalida as $reservacion) {
            DB::transaction(function () use ($reservacion) {

                $actual = Reservacion::lockForUpdate()
                    ->find($reservacion->id);

                if (!$actual || $actual->estado !== 'en_curso') {
                    return;
                }

                $habitacion = $actual->habitacion()
                    ->lockForUpdate()
                    ->first();

                if (!$habitacion) {
                    return;
                }

                $actual->update([
                    'estado' => 'finalizada'
                ]);

                $habitacion->update([
                    'estado' => 'limpieza'
                ]);
            });
        }

        $this->info('Estados de reservaciones y habitaciones actualizados correctamente.');

        return Command::SUCCESS;
    }
}
