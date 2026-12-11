
@extends('layouts.app')

@section('content')
@php
    $rutaBase = 'admin.usuarios';
@endphp

<div style="padding: 30px; color: #F5EEE6;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; flex-wrap:wrap; gap:15px;">
        <div>
            <h1 style="font-family:Georgia,serif; color:#D5B77D; font-size:32px;">
                Usuarios y roles
            </h1>
            <p style="color:#BDB1C5;">
                Administración de las cuentas de acceso de Hotel Cielo.
            </p>
        </div>

        <a href="{{ route($rutaBase . '.create') }}"
           style="background:#D5B77D; color:#171020; padding:12px 20px; border-radius:6px; text-decoration:none; font-weight:bold;">
            + Nuevo usuario
        </a>
    </div>

    @if(session('success'))
        <div style="background:#24452F; color:#D8F5DF; padding:13px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#572C32; color:#FFE0E0; padding:13px; border-radius:6px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div style="background:#211A2B; border:1px solid #493B50; border-radius:10px; overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse; min-width:650px;">

            <thead>
                <tr style="background:#30253A; color:#D5B77D;">
                    <th style="padding:16px; text-align:left;">ID</th>
                    <th style="padding:16px; text-align:left;">Nombre</th>
                    <th style="padding:16px; text-align:left;">Correo electrónico</th>
                    <th style="padding:16px; text-align:left;">Rol</th>
                    <th style="padding:16px; text-align:center;">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($usuarios as $usuario)
                    <tr style="border-top:1px solid #493B50;">

                        <td style="padding:15px;">
                            {{ $usuario->id }}
                        </td>

                        <td style="padding:15px;">
                            {{ $usuario->name }}
                            @if($usuario->id === auth()->id())
                                <span style="color:#D5B77D; font-size:11px;">(Tú)</span>
                            @endif
                        </td>

                        <td style="padding:15px;">
                            {{ $usuario->email }}
                        </td>

                        <td style="padding:15px;">
                            <span style="background:#493B50; color:#D5B77D; padding:6px 10px; border-radius:20px; font-size:12px;">
                                {{ $usuario->role?->nombre ?? 'Sin rol' }}
                            </span>
                        </td>

                        <td style="padding:15px; text-align:center; white-space:nowrap;">

                            <a href="{{ route($rutaBase . '.edit', $usuario) }}"
                               style="color:#D5B77D; text-decoration:none; margin-right:12px;">
                                Editar
                            </a>

                            @if($usuario->id !== auth()->id())
                                <form action="{{ route($rutaBase . '.destroy', $usuario) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background:none; border:none; color:#E58A8A; cursor:pointer;">
                                        Eliminar
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:25px; text-align:center; color:#BDB1C5;">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $usuarios->links() }}
    </div>

</div>
@endsection
