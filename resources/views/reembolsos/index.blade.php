
<x-app-layout>
    <div style="min-height:100vh;background:#171020;padding:35px 25px;color:#F5EEE6;">
        <div style="max-width:1400px;margin:auto;">

            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px;margin-bottom:35px;">
                <div>
                    <p style="color:#D5B77D;font-size:12px;letter-spacing:4px;">
                        HOTEL CIELO · ESPINAR, CUSCO
                    </p>
                    <h1 style="font-family:Georgia,serif;font-size:34px;margin:12px 0;">
                        Gestión de reembolsos
                    </h1>
                    <p style="color:#D0C5D5;">
                        Historial y seguimiento de devoluciones de dinero.
                    </p>
                </div>

                <a href="{{ route('admin.reembolsos.create') }}"
                   style="background:#D5B77D;color:#171020;padding:14px 22px;border-radius:7px;text-decoration:none;font-weight:bold;">
                    + Registrar reembolso
                </a>
            </div>

            @if(session('success'))
                <div style="background:#123D2B;color:#A7F3C0;padding:15px;border-radius:8px;margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background:#4A2020;color:#FCA5A5;padding:15px;border-radius:8px;margin-bottom:20px;">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background:#4A2020;color:#FCA5A5;padding:15px;border-radius:8px;margin-bottom:20px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <div style="background:#21192B;border:1px solid #493951;border-radius:12px;overflow:hidden;">

                <div style="padding:22px;border-bottom:1px solid #493951;">
                    <h2 style="color:#D5B77D;font-size:21px;font-weight:bold;">
                        Historial de reembolsos
                    </h2>
                </div>

                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;text-align:left;font-size:14px;">
                        <thead style="background:#352640;color:#D5B77D;">
                            <tr>
                                <th style="padding:16px;">Código</th>
                                <th style="padding:16px;">Pago original</th>
                                <th style="padding:16px;">Huésped</th>
                                <th style="padding:16px;">Habitación</th>
                                <th style="padding:16px;">Monto</th>
                                <th style="padding:16px;">Motivo</th>
                                <th style="padding:16px;">Estado</th>
                                <th style="padding:16px;">Administrador</th>
                                <th style="padding:16px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($reembolsos as $reembolso)
                                <tr style="border-top:1px solid #493951;">

                                    <td style="padding:16px;color:#D5B77D;font-weight:bold;">
                                        {{ $reembolso->codigo }}
                                    </td>

                                    <td style="padding:16px;">
                                        {{ $reembolso->pago?->codigo ?? 'No disponible' }}
                                    </td>

                                    <td style="padding:16px;">
                                        {{ $reembolso->pago?->reservacion?->huesped
                                            ? $reembolso->pago->reservacion->huesped->nombres . ' ' .
                                              $reembolso->pago->reservacion->huesped->apellidos
                                            : 'No disponible' }}
                                    </td>

                                    <td style="padding:16px;">
                                        {{ $reembolso->pago?->reservacion?->habitacion?->numero ?? 'No disponible' }}
                                    </td>

                                    <td style="padding:16px;">
                                        S/ {{ number_format($reembolso->monto,2) }}
                                    </td>

                                    <td style="padding:16px;">
                                        {{ $reembolso->motivo }}
                                    </td>

                                    <td style="padding:16px;">
                                        @if($reembolso->estado === 'completado')
                                            <span style="color:#86EFAC;">Completado</span>
                                        @elseif($reembolso->estado === 'pendiente')
                                            <span style="color:#FCD34D;">Pendiente</span>
                                        @else
                                            <span style="color:#FCA5A5;">Fallido</span>
                                        @endif
                                    </td>

                                    <td style="padding:16px;">
                                        {{ $reembolso->administrador?->name ?? 'No disponible' }}
                                    </td>

                                    <td style="padding:16px;min-width:190px;">
                                        @if($reembolso->estado === 'pendiente')

                                            <form method="POST"
                                                  action="{{ route('admin.reembolsos.completar', $reembolso) }}"
                                                  onsubmit="return confirm('¿Confirmas que el dinero ya fue devuelto al huésped?');"
                                                  style="margin-bottom:10px;">
                                                @csrf

                                                <button type="submit"
                                                    style="background:#166534;color:white;padding:9px 12px;border:0;border-radius:6px;cursor:pointer;width:100%;font-weight:bold;">
                                                    ✓ Confirmar devolución
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.reembolsos.fallido', $reembolso) }}"
                                                  onsubmit="return confirm('¿Estás seguro de marcar este reembolso como fallido?');">
                                                @csrf

                                                <button type="submit"
                                                    style="background:#7F1D1D;color:white;padding:9px 12px;border:0;border-radius:6px;cursor:pointer;width:100%;font-weight:bold;">
                                                    ✕ Marcar como fallido
                                                </button>
                                            </form>

                                        @else
                                            <span style="color:#A99BAD;">
                                                Sin acciones disponibles
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" style="padding:50px;text-align:center;">
                                        <p style="color:#D5B77D;font-size:20px;">
                                            No hay reembolsos registrados.
                                        </p>
                                        <p style="color:#D0C5D5;margin-top:10px;">
                                            Las devoluciones aparecerán aquí.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="padding:20px;border-top:1px solid #493951;">
                    {{ $reembolsos->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
