
@extends('layouts.app')

@section('content')
<div style="padding: 30px; color: #F5EEE6; background: #171020; min-height: 85vh;">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:30px;">
        <div>
            <h1 style="font-family:Georgia,serif; color:#D5B77D; font-size:32px; margin:0;">
                Servicios del Hotel
            </h1>
            <p style="color:#BDB1C5; margin-top:8px;">
                Administra los servicios que ofrece Hotel Cielo.
            </p>
        </div>

        <a href="{{ route('admin.servicios.create') }}"
           style="background:#D5B77D; color:#171020; padding:12px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">
            + Nuevo servicio
        </a>
    </div>

    @if(session('success'))
        <div style="background:#20382B; color:#B8E0C2; padding:14px; border-radius:7px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#48252B; color:#FFD5D5; padding:14px; border-radius:7px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div style="background:#21192B; border:1px solid #493B50; border-radius:10px; overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:750px;">
            <thead>
                <tr style="background:#30243A; color:#D5B77D;">
                    <th style="padding:16px; text-align:left;">SERVICIO</th>
                    <th style="padding:16px; text-align:left;">DESCRIPCIÓN</th>
                    <th style="padding:16px; text-align:center;">PRECIO</th>
                    <th style="padding:16px; text-align:center;">TIPO DE COBRO</th>
                    <th style="padding:16px; text-align:center;">ESTADO</th>
                    <th style="padding:16px; text-align:center;">ACCIONES</th>
                </tr>
            </thead>

            <tbody>
                @forelse($servicios as $servicio)
                    <tr style="border-top:1px solid #493B50;">
                        <td style="padding:16px; font-weight:bold;">
                            {{ $servicio->nombre }}
                        </td>

                        <td style="padding:16px; color:#BDB1C5;">
                            {{ $servicio->descripcion ?: 'Sin descripción' }}
                        </td>

                        <td style="padding:16px; text-align:center; color:#D5B77D;">
                            S/ {{ number_format((float)$servicio->precio, 2) }}
                        </td>

                        <td style="padding:16px; text-align:center;">
                            {{ ucfirst(str_replace('_', ' ', $servicio->tipo_cobro)) }}
                        </td>

                        <td style="padding:16px; text-align:center;">
                            @if($servicio->estado)
                                <span style="color:#9DDBAC;">Activo</span>
                            @else
                                <span style="color:#F0A0A0;">Inactivo</span>
                            @endif
                        </td>

                        <td style="padding:16px; text-align:center; white-space:nowrap;">
                            <a href="{{ route('admin.servicios.edit', $servicio) }}"
                               style="color:#D5B77D; text-decoration:none; margin-right:10px;">
                                Editar
                            </a>

                            <form action="{{ route('admin.servicios.estado', $servicio) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                <button type="submit"
                                    onclick="return confirm('¿Deseas cambiar el estado de este servicio?')"
                                    style="background:transparent; border:0; color:#BDB1C5; cursor:pointer;">
                                    {{ $servicio->estado ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:30px; text-align:center; color:#BDB1C5;">
                            No hay servicios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $servicios->links() }}
    </div>

</div>
@endsection
