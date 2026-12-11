<x-app-layout>
    <div style="min-height: 100vh; background: #171020; padding: 35px 25px; color: #F5EEE6;">
        <div style="max-width: 1400px; margin: auto;">

            {{-- ENCABEZADO --}}
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 35px;">
                <div>
                    <p style="color: #D5B77D; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; margin-bottom: 12px;">
                        HOTEL CIELO · ESPINAR, CUSCO
                    </p>

                    <h1 style="font-family: Georgia, serif; color: #F5EEE6; font-size: 34px; margin: 0;">
                        Pagos y garantías
                    </h1>

                    <p style="color: #D0C5D5; font-size: 14px; margin-top: 12px;">
                        Administración y seguimiento de los pagos de las reservaciones.
                    </p>
                </div>

                <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                    ? route('admin.pagos.create')
                    : route('recepcion.pagos.create') }}"
                    style="display: inline-block; background: #D5B77D; color: #171020; padding: 14px 22px; border-radius: 6px; text-decoration: none; font-weight: bold;">
                    + Registrar pago
                </a>
            </div>

            {{-- MENSAJES --}}
            @if(session('success'))
                <div style="background: #123D2B; color: #A7F3C0; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #4B171D; color: #FECACA; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('error') }}
                </div>
            @endif

            {{-- HISTORIAL --}}
            <div style="background: #21192B; border: 1px solid #493951; border-radius: 12px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,.3);">

                <div style="padding: 22px; border-bottom: 1px solid #493951;">
                    <h2 style="color: #D5B77D; font-size: 21px; font-weight: bold; margin: 0;">
                        Historial de pagos
                    </h2>
                    <p style="color: #D0C5D5; font-size: 14px; margin-top: 7px;">
                        Pagos registrados en el sistema.
                    </p>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; color: #F5EEE6; font-size: 14px;">
                        <thead style="background: #352640; color: #D5B77D;">
                            <tr>
                                <th style="padding: 18px;">Código</th>
                                <th style="padding: 18px;">Huésped</th>
                                <th style="padding: 18px;">Habitación</th>
                                <th style="padding: 18px;">Monto</th>
                                <th style="padding: 18px;">Método</th>
                                <th style="padding: 18px;">Estado</th>
                                <th style="padding: 18px;">Fecha de pago</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pagos as $pago)
                                <tr style="border-top: 1px solid #493951;">
                                    <td style="padding: 18px; color: #D5B77D; font-weight: bold;">
                                        {{ $pago->codigo }}
                                    </td>

                                    <td style="padding: 18px;">
                                        {{ $pago->reservacion?->huesped
                                            ? $pago->reservacion->huesped->nombres . ' ' . $pago->reservacion->huesped->apellidos
                                            : 'No disponible' }}
                                    </td>

                                    <td style="padding: 18px;">
                                        {{ $pago->reservacion?->habitacion?->numero ?? 'No disponible' }}
                                    </td>

                                    <td style="padding: 18px; font-weight: bold;">
                                        S/ {{ number_format($pago->monto, 2) }}
                                    </td>

                                    <td style="padding: 18px;">
                                        {{ [
                                            'efectivo' => 'Efectivo',
                                            'tarjeta' => 'Tarjeta',
                                            'transferencia' => 'Transferencia',
                                            'yape' => 'Yape',
                                            'plin' => 'Plin',
                                        ][$pago->metodo_pago] ?? $pago->metodo_pago }}
                                    </td>

                                    <td style="padding: 18px;">
                                        {{ [
                                            'completado' => 'Completado',
                                            'pendiente' => 'Pendiente',
                                            'fallido' => 'Fallido',
                                            'reembolsado' => 'Reembolsado',
                                        ][$pago->estado] ?? $pago->estado }}
                                    </td>

                                    <td style="padding: 18px; color: #D0C5D5;">
                                        {{ $pago->fecha_pago
                                            ? $pago->fecha_pago->format('d/m/Y H:i')
                                            : 'Sin fecha' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 55px 20px; text-align: center;">
                                        <p style="color: #D5B77D; font-size: 21px; margin: 0;">
                                            No hay pagos registrados.
                                        </p>
                                        <p style="color: #D0C5D5; font-size: 14px; margin-top: 12px;">
                                            Los pagos que registres aparecerán aquí.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="padding: 20px; border-top: 1px solid #493951;">
                    {{ $pagos->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
