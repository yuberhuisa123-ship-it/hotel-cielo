
@extends('layouts.app')

@section('content')
<div style="padding:30px; color:#F5EEE6; max-width:850px; margin:auto;">

    <div style="margin-bottom:25px;">
        <h1 style="font-family:Georgia,serif; color:#D5B77D; font-size:32px;">
            Editar usuario
        </h1>
        <p style="color:#BDB1C5;">
            Actualiza los datos y permisos de acceso del usuario.
        </p>
    </div>

    @if($errors->any())
        <div style="background:#572C32; color:#FFE0E0; padding:13px; border-radius:6px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST"
          style="background:#211A2B; border:1px solid #493B50; border-radius:10px; padding:25px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Nombre completo</label>
            <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Nueva contraseña</label>
            <input type="password" name="password" minlength="8"
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
            <small style="color:#BDB1C5;">Déjala vacía si deseas conservar la contraseña actual.</small>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Confirmar nueva contraseña</label>
            <input type="password" name="password_confirmation" minlength="8"
                   style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
        </div>

        <div style="margin-bottom:25px;">
            <label style="display:block; color:#D5B77D; margin-bottom:8px;">Rol del usuario</label>
            <select name="role_id" required
                    style="width:100%; padding:12px; background:#171020; color:#F5EEE6; border:1px solid #594966; border-radius:6px;">
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}"
                        {{ old('role_id', $usuario->role_id) == $rol->id ? 'selected' : '' }}>
                        {{ $rol->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button type="submit"
                    style="background:#D5B77D; color:#171020; border:none; padding:12px 22px; border-radius:6px; font-weight:bold; cursor:pointer;">
                Guardar cambios
            </button>

            <a href="{{ route('admin.usuarios.index') }}"
               style="background:#493B50; color:#F5EEE6; padding:12px 22px; border-radius:6px; text-decoration:none;">
                Cancelar
            </a>
        </div>

    </form>
</div>
@endsection
