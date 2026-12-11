
@php
    $esAdministrador = auth()->user()?->role?->nombre === 'Administrador';

    $rutaPanel = $esAdministrador
        ? 'admin.dashboard'
        : 'recepcion.dashboard';

    $nombrePanel = $esAdministrador
        ? 'Administración'
        : 'Recepción';
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap');

    :root {
        --hc-fondo: #171020;
        --hc-secundario: #241a2e;
        --hc-terciario: #30223a;
        --hc-dorado: #d5b77d;
        --hc-dorado-oscuro: #b99a64;
        --hc-texto: #f5eee6;
        --hc-texto-suave: #bdb1c5;
    }

    body {
        background: var(--hc-fondo) !important;
        color: var(--hc-texto) !important;
        font-family: 'Montserrat', sans-serif !important;
        padding-left: 265px !important;
    }

    .hc-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 265px;
        height: 100vh;
        background: var(--hc-fondo);
        border-right: 1px solid rgba(213,183,125,.22);
        padding: 30px 20px;
        z-index: 1000;
        overflow-y: auto;
    }

    .hc-logo {
        font-family: 'Cormorant Garamond', serif;
        font-size: 30px;
        letter-spacing: 3px;
        color: var(--hc-dorado);
        text-align: center;
        margin-bottom: 5px;
    }

    .hc-sublogo {
        color: var(--hc-texto-suave);
        font-size: 9px;
        letter-spacing: 3px;
        text-align: center;
        margin-bottom: 35px;
    }

    .hc-seccion {
        color: var(--hc-dorado);
        font-size: 10px;
        letter-spacing: 2px;
        margin: 25px 10px 12px;
        font-weight: 600;
    }

    .hc-menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .hc-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        color: var(--hc-texto-suave);
        text-decoration: none;
        font-size: 12px;
        border: 1px solid transparent;
        transition: .3s;
    }

    .hc-menu a:hover,
    .hc-menu a.activo {
        color: var(--hc-dorado);
        background: var(--hc-secundario);
        border-color: rgba(213,183,125,.25);
    }

    .hc-icono {
        color: var(--hc-dorado);
        width: 20px;
        text-align: center;
        font-size: 16px;
    }

    .hc-sidebar-pie {
        margin-top: 40px;
        padding: 18px 12px;
        border-top: 1px solid rgba(213,183,125,.2);
        color: var(--hc-texto-suave);
        font-size: 10px;
        line-height: 1.8;
        text-align: center;
    }

    .hc-topbar {
        height: 76px;
        position: fixed;
        top: 0;
        right: 0;
        left: 265px;
        z-index: 900;
        background: rgba(23,16,32,.96);
        border-bottom: 1px solid rgba(213,183,125,.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 35px;
        backdrop-filter: blur(10px);
    }

    .hc-topbar-titulo {
        font-family: 'Cormorant Garamond', serif;
        font-size: 25px;
        color: var(--hc-texto);
    }

    .hc-usuario {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--hc-texto);
        font-size: 11px;
    }

    .hc-usuario-icono {
        width: 36px;
        height: 36px;
        border: 1px solid var(--hc-dorado);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--hc-dorado);
        font-size: 16px;
    }

    .hc-cerrar {
        background: transparent;
        border: 1px solid rgba(213,183,125,.5);
        color: var(--hc-dorado);
        padding: 9px 14px;
        font-size: 10px;
        letter-spacing: 1px;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        transition: .3s;
    }

    .hc-cerrar:hover {
        background: var(--hc-dorado);
        color: var(--hc-fondo);
    }

    .hc-espacio {
        height: 76px;
    }

    .hc-menu-movil {
        display: none;
    }

    @media(max-width: 800px) {
        body {
            padding-left: 0 !important;
        }

        .hc-sidebar {
            transform: translateX(-100%);
            transition: .3s;
        }

        #hc-toggle:checked ~ .hc-sidebar {
            transform: translateX(0);
        }

        .hc-menu-movil {
            display: block;
            position: fixed;
            top: 19px;
            left: 17px;
            z-index: 1100;
            color: var(--hc-dorado);
            font-size: 25px;
            cursor: pointer;
        }

        .hc-topbar {
            left: 0;
            padding: 0 18px 0 58px;
        }

        .hc-topbar-titulo {
            font-size: 20px;
        }

        .hc-usuario-nombre {
            display: none;
        }
    }
</style>

<input type="checkbox" id="hc-toggle" hidden>

<label for="hc-toggle" class="hc-menu-movil">☰</label>

<aside class="hc-sidebar">

    <div class="hc-logo">HOTEL CIELO</div>
    <div class="hc-sublogo">ESPINAR · CUSCO · PERÚ</div>

    <div class="hc-seccion">MENÚ PRINCIPAL</div>

    <nav class="hc-menu">

        <a href="{{ route($rutaPanel) }}"
           class="{{ request()->routeIs('admin.dashboard', 'recepcion.dashboard') ? 'activo' : '' }}">
            <span class="hc-icono">⌂</span>
            Inicio
        </a>

    </nav>

    <div class="hc-seccion">GESTIÓN DEL HOTEL</div>

    <nav class="hc-menu">

        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
            ? route('admin.habitaciones.index')
            : route('recepcion.habitaciones.index') }}">
            <span class="hc-icono">▣</span>
            Habitaciones
        </a>

        
        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
            ? route('admin.huespedes.index')
            : route('recepcion.huespedes.index') }}">
            <span class="hc-icono">♙</span>
            Huéspedes
        </a>

        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
            ? route('admin.reservaciones.index')
            : route('recepcion.reservaciones.index') }}"
            class="{{ request()->routeIs('admin.reservaciones.*', 'recepcion.reservaciones.*') ? 'activo' : '' }}">
            <span class="hc-icono">▤</span>
            Reservaciones
        </a>

        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
            ? route('admin.pagos.index')
            : route('recepcion.pagos.index') }}">
            <span class="hc-icono">◇</span>
            Pagos y garantías
        </a>

                @if (auth()->user()->role?->nombre === 'Administrador')
            <a href="{{ route('admin.reembolsos.index') }}"
                class="{{ request()->routeIs('admin.reembolsos.*') ? 'activo' : '' }}">
                <span class="hc-icono">↩</span>
                Reembolsos
            </a>
        @endif

        <a href="{{ route('admin.servicios.index') }}">
            <span class="hc-icono">✧</span>
            Servicios
        </a>

    </nav>

    @if($esAdministrador)
        <div class="hc-seccion">CONFIGURACIÓN</div>

        <nav class="hc-menu">

            <a href="{{ route('admin.usuarios.index') }}">
                <span class="hc-icono">♧</span>
                Usuarios y roles
            </a>

            <a href="{{ route('admin.reportes.index') }}">
                <span class="hc-icono">▥</span>
                Reportes
            </a>

        </nav>
    @endif

    <div class="hc-sidebar-pie">
        HOTEL CIELO<br>
        Hospitalidad y descanso<br>
        <span style="color:#d5b77d;">© 2026</span>
    </div>

</aside>

<header class="hc-topbar">

    <div class="hc-topbar-titulo">
        {{ $nombrePanel }}
    </div>

    <div class="hc-usuario">

        <div class="hc-usuario-icono">♙</div>

        <div class="hc-usuario-nombre">
            <div>{{ auth()->user()->name }}</div>
            <small style="color:#d5b77d;">
                {{ auth()->user()->role?->nombre ?? 'Usuario' }}
            </small>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="hc-cerrar">
                CERRAR SESIÓN
            </button>
        </form>

    </div>

</header>

<div class="hc-espacio"></div>
