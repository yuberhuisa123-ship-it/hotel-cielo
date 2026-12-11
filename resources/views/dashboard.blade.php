<x-app-layout>

<style>
    .hc-dashboard {
        background: #171020;
        color: #f5eee6;
        min-height: calc(100vh - 76px);
        padding: 35px;
        font-family: 'Montserrat', sans-serif;
    }

    .hc-contenedor {
        max-width: 1450px;
        margin: auto;
    }

    .hc-etiqueta {
        color: #d5b77d;
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .hc-titulo {
        color: #f5eee6;
        font-family: 'Cormorant Garamond', serif;
        font-size: 38px;
        font-weight: 500;
    }

    .hc-descripcion {
        color: #bdb1c5;
        font-size: 12px;
        line-height: 1.8;
    }

    .hc-tarjeta {
        background: #241a2e;
        border: 1px solid rgba(213,183,125,.2);
        padding: 23px;
        border-radius: 5px;
        transition: .3s;
    }

    .hc-tarjeta:hover {
        border-color: #d5b77d;
        transform: translateY(-4px);
    }

    .hc-numero {
        font-family: 'Cormorant Garamond', serif;
        font-size: 42px;
        color: #d5b77d;
        line-height: 1.2;
    }

    .hc-tarjeta-titulo {
        color: #f5eee6;
        font-size: 12px;
        font-weight: 500;
    }

    .hc-panel {
        background: #241a2e;
        border: 1px solid rgba(213,183,125,.2);
        padding: 25px;
        border-radius: 5px;
    }

    .hc-panel-titulo {
        font-family: 'Cormorant Garamond', serif;
        color: #d5b77d;
        font-size: 26px;
    }

    .hc-modulo {
        display: block;
        padding: 20px;
        background: #171020;
        border: 1px solid rgba(213,183,125,.18);
        text-decoration: none;
        transition: .3s;
    }

    .hc-modulo:hover {
        border-color: #d5b77d;
        background: #30223a;
        transform: translateY(-3px);
    }

    .hc-modulo-icono {
        color: #d5b77d;
        font-size: 23px;
    }

    .hc-modulo h3 {
        color: #f5eee6;
        font-family: 'Cormorant Garamond', serif;
        font-size: 22px;
        margin-top: 12px;
    }

    .hc-modulo p {
        color: #bdb1c5;
        font-size: 10px;
        line-height: 1.8;
        margin-top: 5px;
    }

    .hc-linea {
        border-color: rgba(213,183,125,.2);
    }

    .hc-estado {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #bdb1c5;
        font-size: 11px;
        padding: 9px 0;
    }

    .hc-punto {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    @media(max-width: 650px) {
        .hc-dashboard {
            padding: 22px 15px;
        }

        .hc-titulo {
            font-size: 31px;
        }
    }
</style>

<div class="hc-dashboard">

    <div class="hc-contenedor">

        <!-- BIENVENIDA -->
        <section class="mb-9">
            <div class="hc-etiqueta mb-3">
                HOTEL CIELO · ESPINAR, CUSCO
            </div>

            <h1 class="hc-titulo">
                Bienvenido, {{ Auth::user()->name }}
            </h1>

            <p class="hc-descripcion mt-2">
                Desde aquí puedes supervisar y gestionar
                las operaciones de tu establecimiento.
            </p>
        </section>

        <!-- INDICADORES -->
        <section class="mb-10">

            <div class="mb-5">
                <h2 class="hc-panel-titulo">Resumen general</h2>
                <p class="hc-descripcion">
                    Información principal del hotel.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5">

                <div class="hc-tarjeta">
                    <div class="hc-etiqueta">ALOJAMIENTO</div>
                    <div class="hc-numero mt-3">{{ $totalHabitaciones }}</div>
                    <div class="hc-tarjeta-titulo mt-2">Habitaciones registradas</div>
                    <p class="hc-descripcion mt-2">Capacidad total del hotel.</p>
                </div>

                <div class="hc-tarjeta">
                    <div class="hc-etiqueta">CATEGORÍAS</div>
                    <div class="hc-numero mt-3">{{ str_pad($totalCategorias, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="hc-tarjeta-titulo mt-2">Tipos de habitación</div>
                    <p class="hc-descripcion mt-2">Individual, doble, matrimonial y familiar.</p>
                </div>

                <div class="hc-tarjeta">
                    <div class="hc-etiqueta">ACCESOS</div>
                    <div class="hc-numero mt-3">02</div>
                    <div class="hc-tarjeta-titulo mt-2">Roles del sistema</div>
                    <p class="hc-descripcion mt-2">Administrador y recepcionista.</p>
                </div>


                <div class="hc-tarjeta">
                    <div class="hc-etiqueta">HUÉSPEDES</div>
                    <div class="hc-numero mt-3">{{ $totalHuespedes }}</div>
                    <div class="hc-tarjeta-titulo mt-2">Huéspedes registrados</div>
                    <p class="hc-descripcion mt-2">Personas registradas en el sistema.</p>
                </div>

                
                <div class="hc-tarjeta">
                    <div class="hc-etiqueta">RESERVACIONES</div>
                    <div class="hc-numero mt-3">{{ $totalReservaciones }}</div>
                    <div class="hc-tarjeta-titulo mt-2">Control de reservas</div>
                    <p class="hc-descripcion mt-2">Reservaciones registradas en el sistema.</p>
                </div>


            </div>
        </section>

        <!-- CONTENIDO -->
        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- MODULOS -->
            <div class="xl:col-span-2 hc-panel">

                <div class="mb-6">
                    <div class="hc-etiqueta">OPERACIONES</div>
                    <h2 class="hc-panel-titulo mt-2">
                        Gestión del hotel
                    </h2>
                    <p class="hc-descripcion mt-1">
                        Accede a las principales áreas del establecimiento.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                        ? route('admin.habitaciones.index')
                        : route('recepcion.habitaciones.index') }}" class="hc-modulo">
                        <div class="hc-modulo-icono">▣</div>
                        <h3>Habitaciones</h3>
                        <p>Administración de habitaciones y estados.</p>
                    </a>

                    <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                        ? route('admin.huespedes.index')
                        : route('recepcion.huespedes.index') }}" class="hc-modulo">
                        <div class="hc-modulo-icono">♙</div>
                        <h3>Huéspedes</h3>
                        <p>Registro y consulta de huéspedes.</p>
                    </a>

                    <a href="#reservaciones" class="hc-modulo">
                        <div class="hc-modulo-icono">▤</div>
                        <h3>Reservaciones</h3>
                        <p>Control y seguimiento de reservas.</p>
                    </a>

                    <a href="#pagos" class="hc-modulo">
                        <div class="hc-modulo-icono">◇</div>
                        <h3>Pagos y garantías</h3>
                        <p>Control de pagos y garantías.</p>
                    </a>

                    <a href="#servicios" class="hc-modulo">
                        <div class="hc-modulo-icono">✧</div>
                        <h3>Servicios</h3>
                        <p>Gestión de servicios del hotel.</p>
                    </a>

                    @if(auth()->user()->role?->nombre === 'Administrador')
                        <a href="#usuarios" class="hc-modulo">
                            <div class="hc-modulo-icono">⚙</div>
                            <h3>Usuarios y roles</h3>
                            <p>Administración de accesos al sistema.</p>
                        </a>
                    @endif

                </div>
            </div>

            <!-- INFORMACION LATERAL -->
            <div class="space-y-6">

                <div class="hc-panel">
                    <div class="hc-etiqueta">NUESTRA IDENTIDAD</div>

                    <h2 class="hc-titulo mt-4" style="font-size:31px;">
                        Un lugar para encontrar tu cielo.
                    </h2>

                    <p class="hc-descripcion mt-4">
                        Sistema de gestión hotelera.
                        Espinar, Cusco, Perú.
                    </p>

                    <hr class="hc-linea my-5">

                    <div class="hc-etiqueta">CAPACIDAD</div>
                    <div class="hc-numero mt-2">30 habitaciones</div>
                </div>

                <div class="hc-panel">
                    <div class="hc-etiqueta">OPERACIONES</div>

                    <h2 class="hc-panel-titulo mt-2">
                        Estados de habitaciones
                    </h2>

                    <div class="mt-4">
                        <div class="hc-estado">
                            <span class="hc-punto" style="background:#55b889;"></span>
                            Disponible
                            <strong class="ml-auto">{{ $habitacionesDisponibles }}</strong>
                        </div>

                        <div class="hc-estado">
                            <span class="hc-punto" style="background:#d96b6b;"></span>
                            Ocupada
                            <strong class="ml-auto">{{ $habitacionesOcupadas }}</strong>
                        </div>

                        <div class="hc-estado">
                            <span class="hc-punto" style="background:#d5b77d;"></span>
                            Limpieza
                            <strong class="ml-auto">{{ $habitacionesLimpieza }}</strong>
                        </div>

                        <div class="hc-estado">
                            <span class="hc-punto" style="background:#999;"></span>
                            Mantenimiento
                            <strong class="ml-auto">{{ $habitacionesMantenimiento }}</strong>
                        </div>
                    </div>

                </div>

                <div class="hc-panel">
                    <div class="hc-etiqueta">CUENTA ACTIVA</div>

                    <h2 class="hc-panel-titulo mt-2">
                        {{ Auth::user()->name }}
                    </h2>

                    <p class="hc-descripcion mt-2">
                        {{ Auth::user()->role?->nombre }}
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="inline-block mt-5 text-xs"
                       style="color:#d5b77d;">
                        Configurar perfil →
                    </a>
                </div>

            </div>
        </section>

        <!-- PIE -->
        <footer class="text-center mt-10 pt-6 border-t hc-linea">
            <p class="hc-descripcion">
                © {{ date('Y') }} Hotel Cielo · Sistema de Gestión Hotelera
            </p>
        </footer>

    </div>
</div>

</x-app-layout>
