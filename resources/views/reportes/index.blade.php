
@extends('layouts.app')

@section('content')
<style>
    .hc-reportes {
        background: #171020 !important;
        color: #F5EEE6 !important;
        min-height: 100vh;
        padding: 32px;
        font-family: Montserrat, sans-serif;
    }

    .hc-reportes * {
        box-sizing: border-box;
    }

    .hc-reportes h1,
    .hc-reportes h2 {
        color: #D5B77D !important;
        font-family: 'Cormorant Garamond', serif;
    }

    .hc-reportes p,
    .hc-reportes label,
    .hc-reportes td,
    .hc-reportes th {
        color: #F5EEE6 !important;
    }

    .hc-reportes .subtitulo {
        color: #BDB1C5 !important;
        margin-top: 8px;
    }

    .hc-panel {
        background: #241B2D !important;
        border: 1px solid #51405A;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 28px;
    }

    .hc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 30px;
    }

    .hc-tarjeta {
        background: #241B2D !important;
        border: 1px solid #51405A;
        border-radius: 12px;
        padding: 22px;
    }

    .hc-tarjeta p {
        color: #BDB1C5 !important;
        font-size: 14px;
    }

    .hc-tarjeta strong {
        display: block;
        color: #D5B77D !important;
        font-size: 28px;
        margin-top: 12px;
    }

    .hc-filtros {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 16px;
    }

    .hc-filtros label {
        display: block;
        margin-bottom: 8px;
    }

    .hc-filtros input {
        background: #171020 !important;
        color: #FFFFFF !important;
        border: 1px solid #806C8C;
        border-radius: 7px;
        padding: 11px;
    }

    .hc-btn {
        background: #B99A64 !important;
        color: #171020 !important;
        border: 0;
        border-radius: 7px;
        padding: 12px 22px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .hc-btn-secundario {
        background: transparent !important;
        color: #D5B77D !important;
        border: 1px solid #B99A64;
    }

    .hc-reportes table {
        width: 100%;
        border-collapse: collapse;
    }

    .hc-reportes th,
    .hc-reportes td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #51405A;
    }

    .hc-reportes th {
        color: #D5B77D !important;
    }

    @media (max-width: 600px) {
        .hc-reportes {
            padding: 18px;
        }
    }
</style>

<div class="hc-reportes">

    <h1 style="font-size: 32px;">Reportes del Hotel</h1>
    <p class="subtitulo">
        Resumen de reservaciones, ingresos, reembolsos y habitaciones.
    </p>

    {{-- FILTRO --}}
    <div class="hc-panel">
        <h2 style="font-size: 23px;">Filtrar por período</h2>

        <form method="GET" action="{{ route('admin.reportes.index') }}"
              class="hc-filtros">

            <div>
                <label>Fecha inicial</label>
                <input type="date" name="fecha_inicio"
                       value="{{ $fechaInicio }}">
            </div>

            <div>
                <label>Fecha final</label>
                <input type="date" name="fecha_fin"
                       value="{{ $fechaFin }}">
            </div>

            <button type="submit" class="hc-btn">Consultar</button>

            <a href="{{ route('admin.reportes.index') }}"
               class="hc-btn hc-btn-secundario">Restablecer</a>
        </form>
    </div>

    {{-- RESERVACIONES --}}
    <h2 style="font-size: 25px; margin-bottom: 16px;">Reservaciones</h2>

    <div class="hc-grid">
        @php
            $tarjetasReservas = [
                ['Total', $totalReservaciones],
                ['Pendientes', $reservacionesPendientes],
                ['Confirmadas', $reservacionesConfirmadas],
                ['En curso', $reservacionesEnCurso],
                ['Finalizadas', $reservacionesFinalizadas],
                ['Canceladas', $reservacionesCanceladas],
                ['No se presentaron', $reservacionesNoShow],
            ];
        @endphp

        @foreach($tarjetasReservas as $tarjeta)
            <div class="hc-tarjeta">
                <p>{{ $tarjeta[0] }}</p>
                <strong>{{ $tarjeta[1] }}</strong>
            </div>
        @endforeach
    </div>

    {{-- FINANZAS --}}
    <h2 style="font-size: 25px; margin-bottom: 16px;">Resumen financiero</h2>

    <div class="hc-grid">
        <div class="hc-tarjeta">
            <p>Ingresos registrados</p>
            <strong>S/ {{ number_format($totalIngresos, 2) }}</strong>
            <p>{{ $cantidadPagos }} pagos completados</p>
        </div>

        <div class="hc-tarjeta">
            <p>Reembolsos realizados</p>
            <strong>S/ {{ number_format($totalReembolsos, 2) }}</strong>
            <p>{{ $cantidadReembolsos }} reembolsos completados</p>
        </div>

        <div class="hc-tarjeta" style="border-color: #B99A64;">
            <p>Dinero recibido después de devoluciones</p>
            <strong>S/ {{ number_format($ingresoNeto, 2) }}</strong>
            <p>Saldo de los pagos después de devolver dinero a los huéspedes.</p>
        </div>
    </div>

    {{-- MÉTODOS DE PAGO --}}
    <div class="hc-panel">
        <h2 style="font-size: 23px; margin-bottom: 16px;">
            Ingresos por método de pago
        </h2>

        @if($ingresosPorMetodo->isEmpty())
            <p>No hay pagos completados en este período.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Método de pago</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ingresosPorMetodo as $ingreso)
                        <tr>
                            <td>{{ ucfirst($ingreso->metodo_pago) }}</td>
                            <td>S/ {{ number_format($ingreso->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- HABITACIONES --}}
    <h2 style="font-size: 25px; margin-bottom: 16px;">
        Estado actual de habitaciones
    </h2>

    <div class="hc-grid">
        @php
            $tarjetasHabitaciones = [
                ['Total de habitaciones', $totalHabitaciones],
                ['Disponibles', $habitacionesDisponibles],
                ['Ocupadas', $habitacionesOcupadas],
                ['En limpieza', $habitacionesLimpieza],
                ['En mantenimiento', $habitacionesMantenimiento],
            ];
        @endphp

        @foreach($tarjetasHabitaciones as $tarjeta)
            <div class="hc-tarjeta">
                <p>{{ $tarjeta[0] }}</p>
                <strong>{{ $tarjeta[1] }}</strong>
            </div>
        @endforeach
    </div>

    <p class="subtitulo" style="font-size: 12px; margin-top: 25px;">
        Período consultado: {{ $fechaInicio }} al {{ $fechaFin }}.
        Los estados de habitaciones corresponden a su situación actual.
    </p>

</div>
@endsection
