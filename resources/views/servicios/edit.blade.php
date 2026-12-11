
@extends('layouts.app')

@section('content')
<div style="padding:30px; background:#171020; min-height:85vh; color:#F5EEE6;">

    <div style="margin-bottom:25px;">
        <h1 style="font-family:Georgia,serif; color:#D5B77D; font-size:32px;">
            Editar servicio
        </h1>
        <p style="color:#BDB1C5;">
            Modifica la información de {{ $servicio->nombre }}.
        </p>
    </div>

    <div style="max-width:750px; background:#21192B; border:1px solid #493B50; border-radius:10px; padding:28px;">

        @if($errors->any())
            <div style="background:#48252B; color:#FFD5D5; padding:14px; border-radius:7px; margin-bottom:20px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.servicios.update', $servicio) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:20px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Nombre del servicio
                </label>
                <input type="text" name="nombre"
                    value="{{ old('nombre', $servicio->nombre) }}"
                    required maxlength="100"
                    style="width:100%; padding:12px; box-sizing:border-box; background:#171020; border:1px solid #594B60; border-radius:6px; color:white;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Descripción
                </label>
                <textarea name="descripcion" rows="4" maxlength="500"
                    style="width:100%; padding:12px; box-sizing:border-box; background:#171020; border:1px solid #594B60; border-radius:6px; color:white;">{{ old('descripcion', $servicio->descripcion) }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Precio (S/)
                </label>
                <input type="number" name="precio"
                    value="{{ old('precio', $servicio->precio) }}"
                    min="0" step="0.01" required
                    style="width:100%; padding:12px; box-sizing:border-box; background:#171020; border:1px solid #594B60; border-radius:6px; color:white;">
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; color:#D5B77D; margin-bottom:8px;">
                    Tipo de cobro
                </label>
                <select name="tipo_cobro" required
                    style="width:100%; padding:12px; background:#171020; border:1px solid #594B60; border-radius:6px; color:white;">
                    <option value="gratuito" {{ old('tipo_cobro', $servicio->tipo_cobro) == 'gratuito' ? 'selected' : '' }}>Gratuito</option>
                    <option value="por_uso" {{ old('tipo_cobro', $servicio->tipo_cobro) == 'por_uso' ? 'selected' : '' }}>Por uso</option>
                    <option value="por_noche" {{ old('tipo_cobro', $servicio->tipo_cobro) == 'por_noche' ? 'selected' : '' }}>Por noche</option>
                    <option value="por_reservacion" {{ old('tipo_cobro', $servicio->tipo_cobro) == 'por_reservacion' ? 'selected' : '' }}>Por reservación</option>
                </select>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="submit"
                    style="background:#D5B77D; color:#171020; border:0; padding:12px 22px; border-radius:6px; font-weight:bold; cursor:pointer;">
                    Guardar cambios
                </button>

                <a href="{{ route('admin.servicios.index') }}"
                    style="background:#493B50; color:#F5EEE6; padding:12px 22px; border-radius:6px; text-decoration:none;">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
