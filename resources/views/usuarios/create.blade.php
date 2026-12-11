
@extends('layouts.app')

@section('content')
<div style="padding:30px; color:#F5EEE6; max-width:850px; margin:auto;">

    <div style="margin-bottom:25px;">
        <h1 style="font-family:Georgia,serif; color:#D5B77D; font-size:32px;">
            Registrar usuario
        </h1>
        <p style="color:#BDB1C5;">
            Crea una nueva cuenta para el personal de Hotel Cielo.
        </p>
    </div>

    @if($errors->any())
        <div style="background:#572C32; color:#FFE0E0; padding:13px; border-radius:6px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.usuarios.store') }}" method="POST"
          style="background:#211A2B; border:1px solid #493B50; border-radius:10px; padding:25px;">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Nombre completo</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Contraseña</label>
            <input type="password" name="password" required minlength="8"
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
            <small style="color:#BDB1C5;">Mínimo 8 caracteres.</small>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" required minlength="8"
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
        </div>

        <div style="margin-bottom:25px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Rol del usuario</label>
            <select name="role_id" required
                    style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
                <option value="">Seleccionar rol</option>

                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}" {{ old('role_id') == $rol->id ? 'selected' : '' }}>
                        {{ $rol->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button type="submit"
                    style="background:#D5B77D; color:#171020; border:none; padding:12px 22px; border-radius:6px; font-weight:bold; cursor:pointer;">
                Registrar usuario
            </button>

            <a href="{{ route('admin.usuarios.index') }}"
               style="background:#493B50; color:#F5EEE6; padding:12px 22px; border-radius:6px; text-decoration:none;">
                Cancelar
            </a>
        </div>

    </form>
</div>
@endsection
