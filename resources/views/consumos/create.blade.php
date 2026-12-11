
@extends('layouts.app')

@section('content')
<div style="padding:30px; background:#171020; min-height:85vh; color:#F5EEE6;">

    <div style="margin-bottom:25px;">
        <h1 style="font-family:Georgia,serif; font-size:32px; color:#D5B77D; margin:0;">
            Registrar consumo
        </h1>
        <p style="color:#BDB1C5; margin-top:8px;">
            Registra un servicio adicional solicitado por un huésped.
        </p>
    </div>

    @php
        $esAdministrador = auth()->user()->role?->nombre === 'Administrador';
        $rutaBase = $esAdministrador ? 'admin' : 'recepcion';
    @endphp

    <div style="max-width:750px; background:#21182B; border:1px solid #493B55; border-radius:10px; padding:25px;">

        @if($errors->any())
            <div style="background:#48252B; color:#FFD4D4; padding:13px; border-radius:7px; margin-bottom:20px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route($rutaBase . '.consumos.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:20px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Reservación
                </label>

                <select name="reservacion_id" required
                        style="width:100%; padding:12px; border-radius:6px; background:#171020; color:#F5EEE6; border:1px solid #665473;">
                    <option value="">Selecciona una reservación</option>

                    @foreach($reservaciones as $reservacion)
                        <option value="{{ $reservacion->id }}"
                            {{ old('reservacion_id') == $reservacion->id ? 'selected' : '' }}>
                            {{ $reservacion->codigo }}
                            — {{ $reservacion->huesped->nombres }} {{ $reservacion->huesped->apellidos }}
                            — Habitación {{ $reservacion->habitacion->numero }}
                        </option>
                    @endforeach
                </select>

                @if($reservaciones->isEmpty())
                    <p style="color:#E7B6B6; margin-top:8px;">
                        No hay reservaciones confirmadas o en curso disponibles.
                    </p>
                @endif
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Servicio
                </label>

                <select name="servicio_id" required
                        style="width:100%; padding:12px; border-radius:6px; background:#171020; color:#F5EEE6; border:1px solid #665473;">
                    <option value="">Selecciona un servicio</option>

                    @foreach($servicios as $servicio)
                        <option value="{{ $servicio->id }}"
                            {{ old('servicio_id') == $servicio->id ? 'selected' : '' }}>
                            {{ $servicio->nombre }}
                            — S/ {{ number_format((float)$servicio->precio, 2) }}
                            ({{ str_replace('_', ' ', $servicio->tipo_cobro) }})
                        </option>
                    @endforeach
                </select>

                @if($servicios->isEmpty())
                    <p style="color:#E7B6B6; margin-top:8px;">
                        No hay servicios activos disponibles.
                    </p>
                @endif
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Cantidad
                </label>

                <input type="number" name="cantidad" min="1" max="100"
                       value="{{ old('cantidad', 1) }}" required
                       style="width:100%; padding:12px; border-radius:6px; background:#171020; color:#F5EEE6; border:1px solid #665473;">
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Observaciones
                </label>

                <textarea name="observaciones" rows="3"
                          style="width:100%; padding:12px; border-radius:6px; background:#171020; color:#F5EEE6; border:1px solid #665473; resize:vertical;">{{ old('observaciones') }}</textarea>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="submit"
                        {{ $reservaciones->isEmpty() || $servicios->isEmpty() ? 'disabled' : '' }}
                        style="background:#D5B77D; color:#171020; border:0; padding:12px 22px; border-radius:6px; font-weight:bold; cursor:pointer;">
                    Guardar consumo
                </button>

                <a href="{{ route($rutaBase . '.consumos.index') }}"
                   style="background:#493B55; color:#F5EEE6; padding:12px 22px; border-radius:6px; text-decoration:none;">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
