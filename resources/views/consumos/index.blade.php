
@extends('layouts.app')

@section('content')
<div style="padding:30px; background:#171020; min-height:85vh; color:#F5EEE6;">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
        <div>
            <h1 style="font-family:Georgia,serif; font-size:32px; color:#D5B77D; margin:0;">
                Consumos de servicios
            </h1>
            <p style="color:#BDB1C5; margin-top:8px;">
                Historial de servicios adicionales utilizados por los huéspedes.
            </p>
        </div>

        @php
            $esAdministrador = auth()->user()->role?->nombre === 'Administrador';
            $rutaBase = $esAdministrador ? 'admin' : 'recepcion';
        @endphp

        <a href="{{ route($rutaBase . '.consumos.create') }}"
           style="background:#D5B77D; color:#171020; padding:12px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">
            + Registrar consumo
        </a>
    </div>

    @if(session('success'))
        <div style="background:#203B2D; color:#B8E6C5; padding:13px; border-radius:7px; margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#48252B; color:#FFD4D4; padding:13px; border-radius:7px; margin-bottom:18px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div style="background:#21182B; border:1px solid #493B55; border-radius:10px; overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse; min-width:950px;">

            <thead>
                <tr style="background:#30233B; color:#D5B77D;">
                    <th style="padding:15px; text-align:left;">Reservación</th>
                    <th style="padding:15px; text-align:left;">Huésped</th>
                    <th style="padding:15px; text-align:left;">Servicio</th>
                    <th style="padding:15px; text-align:center;">Cantidad</th>
                    <th style="padding:15px; text-align:right;">Precio</th>
                    <th style="padding:15px; text-align:right;">Subtotal</th>
                    <th style="padding:15px; text-align:center;">Estado</th>
                    <th style="padding:15px; text-align:center;">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($consumos as $consumo)
                    <tr style="border-top:1px solid #493B55;">

                        <td style="padding:15px;">
                            {{ $consumo->reservacion->codigo }}
                        </td>

                        <td style="padding:15px;">
                            {{ $consumo->reservacion->huesped->nombres }}
                            {{ $consumo->reservacion->huesped->apellidos }}
                        </td>

                        <td style="padding:15px;">
                            {{ $consumo->servicio->nombre }}
                        </td>

                        <td style="padding:15px; text-align:center;">
                            {{ $consumo->cantidad }}
                        </td>

                        <td style="padding:15px; text-align:right;">
                            S/ {{ number_format((float)$consumo->precio_unitario, 2) }}
                        </td>

                        <td style="padding:15px; text-align:right; color:#D5B77D; font-weight:bold;">
                            S/ {{ number_format((float)$consumo->subtotal, 2) }}
                        </td>

                        <td style="padding:15px; text-align:center;">
                            @if($consumo->estado === 'pendiente')
                                <span style="background:#59451E; color:#F5D58A; padding:6px 10px; border-radius:20px;">
                                    Pendiente
                                </span>
                            @elseif($consumo->estado === 'cobrado')
                                <span style="background:#203B2D; color:#B8E6C5; padding:6px 10px; border-radius:20px;">
                                    Cobrado
                                </span>
                            @else
                                <span style="background:#48252B; color:#FFD4D4; padding:6px 10px; border-radius:20px;">
                                    Cancelado
                                </span>
                            @endif
                        </td>

                        <td style="padding:15px; text-align:center;">
                            @if($consumo->estado === 'pendiente')
                                <form action="{{ route($rutaBase . '.consumos.cancelar', $consumo) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Deseas cancelar este consumo?');">
                                    @csrf
                                    <button type="submit"
                                            style="background:#7A3038; color:white; border:0; padding:8px 12px; border-radius:5px; cursor:pointer;">
                                        Cancelar
                                    </button>
                                </form>
                            @else
                                <span style="color:#8F8499;">Sin acciones</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding:35px; text-align:center; color:#BDB1C5;">
                            Todavía no hay consumos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $consumos->links() }}
    </div>

</div>
@endsection
