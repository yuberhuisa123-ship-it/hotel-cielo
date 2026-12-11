
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Cielo | Espinar, Cusco</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #171020;
            color: #f5eee6;
            font-family: 'Montserrat', sans-serif;
        }

        header {
            height: 85px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,.10);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 10;
        }

        .logo {
            color: #d5b77d;
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            letter-spacing: 4px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        nav a {
            color: #eee5da;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
            transition: .3s;
        }

        nav a:hover {
            color: #d5b77d;
        }

        .btn-reserva {
            border: 1px solid #d5b77d;
            padding: 13px 21px;
            color: #d5b77d;
        }

        .hero {
            min-height: 720px;
            height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 8% 60px;
            position: relative;
            background:
                linear-gradient(90deg, rgba(23,16,32,.95) 0%, rgba(23,16,32,.72) 48%, rgba(23,16,32,.15) 100%),
                linear-gradient(0deg, #171020 0%, transparent 35%),
                url('https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=2000&q=85') center/cover;
        }

        .hero-content {
            max-width: 650px;
        }

        .subtitulo {
            color: #d5b77d;
            font-size: 12px;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(55px, 7vw, 92px);
            font-weight: 400;
            line-height: .98;
            margin-bottom: 25px;
        }

        h1 span {
            color: #d5b77d;
            font-style: italic;
        }

        .descripcion {
            color: #ddd3e1;
            font-size: 14px;
            line-height: 2;
            max-width: 490px;
            margin-bottom: 38px;
        }

        .botones {
            display: flex;
            gap: 18px;
            align-items: center;
            flex-wrap: wrap;
        }

        .boton-principal {
            background: #b99a64;
            color: #171020;
            text-decoration: none;
            padding: 17px 28px;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 600;
            transition: .3s;
        }

        .boton-principal:hover {
            background: #e0c28b;
        }

        .boton-secundario {
            color: #f5eee6;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 2px;
            border-bottom: 1px solid #b99a64;
            padding-bottom: 8px;
        }

        .ubicacion {
            position: absolute;
            bottom: 45px;
            right: 8%;
            color: #e8dccb;
            font-size: 11px;
            letter-spacing: 3px;
        }

        .presentacion {
            padding: 100px 8%;
            text-align: center;
            background: #171020;
        }

        .presentacion .subtitulo {
            margin-bottom: 15px;
        }

        .presentacion h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 48px;
            font-weight: 400;
            margin-bottom: 20px;
        }

        .presentacion p {
            color: #bdb1c5;
            max-width: 650px;
            margin: auto;
            font-size: 13px;
            line-height: 2;
        }

        footer {
            padding: 30px 8%;
            border-top: 1px solid rgba(255,255,255,.1);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            color: #a99eaf;
            font-size: 11px;
        }

        .habitaciones {
            padding: 100px 8%;
            background: #20172a;
        }

        .habitaciones-encabezado {
            text-align: center;
            margin-bottom: 55px;
        }

        .habitaciones-encabezado .subtitulo {
            margin-bottom: 15px;
        }

        .habitaciones-encabezado h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 52px;
            font-weight: 400;
            margin-bottom: 18px;
        }

        .habitaciones-encabezado p {
            color: #bdb1c5;
            font-size: 13px;
            line-height: 1.8;
        }

        .habitaciones-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .habitacion-card {
            background: #171020;
            border: 1px solid rgba(213, 183, 125, .18);
            transition: .35s;
            overflow: hidden;
        }

        .habitacion-card:hover {
            transform: translateY(-8px);
            border-color: #b99a64;
        }

        .habitacion-card img {
            width: 100%;
            height: 235px;
            object-fit: cover;
            display: block;
        }

        .habitacion-info {
            padding: 25px 20px;
        }

        .habitacion-info .tipo {
            color: #d5b77d;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .habitacion-info h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 29px;
            font-weight: 500;
            margin: 12px 0;
        }

        .habitacion-info p {
            color: #bdb1c5;
            font-size: 12px;
            line-height: 1.8;
            min-height: 44px;
        }

        .habitacion-detalles {
            border-top: 1px solid rgba(255,255,255,.12);
            margin-top: 20px;
            padding-top: 17px;
            display: flex;
            justify-content: space-between;
            color: #d5b77d;
            font-size: 11px;
        }

        @media(max-width: 1100px) {
            .habitaciones-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .habitaciones {
                padding: 75px 6%;
            }

            .habitaciones-grid {
                grid-template-columns: 1fr;
            }

            .habitaciones-encabezado h2 {
                font-size: 40px;
            }
        }

        /* SECCIÓN DE SERVICIOS */

        .servicios {
            padding: 100px 8%;
            background: #171020;
        }

        .servicios-encabezado {
            text-align: center;
            margin-bottom: 55px;
        }

        .servicios-encabezado h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 52px;
            font-weight: 400;
            margin: 15px 0;
        }

        .servicios-encabezado p {
            color: #bdb1c5;
            font-size: 13px;
            line-height: 2;
        }

        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .servicio-card {
            padding: 38px 25px;
            text-align: center;
            background: #241a2e;
            border: 1px solid rgba(213, 183, 125, .18);
            transition: .35s;
        }

        .servicio-card:hover {
            transform: translateY(-7px);
            border-color: #b99a64;
            background: #2d2038;
        }

        .servicio-icono {
            width: 65px;
            height: 65px;
            margin: 0 auto 23px;
            border: 1px solid #b99a64;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #d5b77d;
            font-size: 27px;
        }

        .servicio-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 27px;
            color: #e5cc9e;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .servicio-card p {
            color: #bdb1c5;
            font-size: 11px;
            line-height: 1.9;
        }

        @media(max-width: 1000px) {
            .servicios-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 550px) {
            .servicios-grid {
                grid-template-columns: 1fr;
            }

            .servicios-encabezado h2 {
                font-size: 40px;
            }
        }

        @media(max-width: 800px) {
            header {
                padding: 0 5%;
            }

            nav {
                gap: 12px;
            }

            nav a {
                font-size: 10px;
            }

            nav a:not(.btn-reserva) {
                display: none;
            }

            .hero {
                padding-left: 7%;
                padding-right: 7%;
            }

            .ubicacion {
                right: 7%;
            }
        }

        .reservar {
            padding: 100px 8%;
            background: #241a2e;
        }

        .reservar-encabezado {
            text-align: center;
            margin-bottom: 45px;
        }

        .reservar-encabezado h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 52px;
            font-weight: 400;
            margin: 15px 0;
        }

        .reservar-encabezado p {
            color: #bdb1c5;
            font-size: 13px;
        }

        .reserva-formulario {
            max-width: 1050px;
            margin: auto;
            padding: 35px;
            background: #171020;
            border: 1px solid rgba(213, 183, 125, .3);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .reserva-campo {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .reserva-campo label {
            color: #d5b77d;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .reserva-campo input,
        .reserva-campo select {
            width: 100%;
            height: 50px;
            padding: 0 14px;
            color: #f5eee6;
            background: #2a2033;
            border: 1px solid rgba(255,255,255,.15);
            outline: none;
            font-family: 'Montserrat', sans-serif;
            color-scheme: dark;
        }

        .reserva-campo input:focus,
        .reserva-campo select:focus {
            border-color: #d5b77d;
        }

        .reserva-boton {
            grid-column: 1 / -1;
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }

        .reserva-boton button {
            padding: 17px 40px;
            background: #b99a64;
            border: none;
            color: #171020;
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            cursor: pointer;
            transition: .3s;
        }

        .reserva-boton button:hover {
            background: #e0c28b;
        }

        @media(max-width: 750px) {
            .reserva-formulario {
                grid-template-columns: 1fr;
                padding: 25px;
            }

            .reservar-encabezado h2 {
                font-size: 40px;
            }

            .reserva-boton {
                grid-column: auto;
            }
        }

    </style>
</head>

<body>

    <header>
        <div class="logo">HOTEL CIELO</div>

        <nav>
            <a href="#inicio">INICIO</a>
            <a href="#nosotros">NOSOTROS</a>
            <a href="#habitaciones">HABITACIONES</a>
            <a href="#contacto">CONTACTO</a>
            <a href="{{ route('login') }}" class="btn-reserva">ADMINISTRACIÓN</a>
        </nav>
    </header>

    <section class="hero" id="inicio">
        <div class="hero-content">

            <div class="subtitulo">
                ESPINAR · CUSCO · PERÚ
            </div>

            <h1>
                Un lugar para<br>
                encontrar tu <span>cielo.</span>
            </h1>

            <p class="descripcion">
                Descubre una experiencia de descanso y comodidad
                en Hotel Cielo. Un espacio creado para que cada
                estancia se convierta en un recuerdo especial.
            </p>

            <a href="#reservar" class="boton-principal">
                RESERVAR HABITACIÓN
            </a>

                <a href="#nosotros" class="boton-secundario">
                    CONOCER EL HOTEL →
                </a>
            </div>

        </div>

        <div class="ubicacion">
            HOTEL CIELO — ESPINAR
        </div>
    </section>

    <section class="presentacion" id="nosotros">
        <div class="subtitulo">BIENVENIDO A HOTEL CIELO</div>

        <h2>Tu descanso comienza aquí</h2>

        <p>
            En Hotel Cielo queremos ofrecerte comodidad,
            tranquilidad y una atención especial.
            Estamos ubicados en Espinar, Cusco, y estamos
            preparando espacios para recibirte.
        </p>
    </section>
        
<section class="habitaciones" id="habitaciones">

    <div class="habitaciones-encabezado">

        <div class="subtitulo">NUESTROS ESPACIOS</div>

        <h2>Encuentra tu lugar ideal</h2>

        <p>
            Diseñamos cada habitación pensando en tu comodidad,
            tranquilidad y descanso.
        </p>

    </div>

    <div class="habitaciones-grid">

        <!-- HABITACIÓN INDIVIDUAL -->
        <article class="habitacion-card">

            <div class="habitacion-imagen">
                <img
                    src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1000&q=85"
                    alt="Habitación individual de Hotel Cielo">
            </div>

            <div class="habitacion-info">

                <h3>Habitación Individual</h3>

                <p>
                    Un espacio acogedor y privado, ideal para
                    quienes buscan tranquilidad y comodidad
                    durante su estancia.
                </p>

                <div class="habitacion-detalles">
                    <span>1 PERSONA</span>
                    <span class="habitacion-cantidad">08 HABITACIONES</span>
                </div>

            </div>
        </article>

        <!-- HABITACIÓN DOBLE -->
        <article class="habitacion-card">

            <div class="habitacion-imagen">
                <img
                    src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1000&q=85"
                    alt="Habitación doble de Hotel Cielo">
            </div>

            <div class="habitacion-info">

                <h3>Habitación Doble</h3>

                <p>
                    Perfecta para compartir una estancia.
                    Cuenta con dos camas individuales y un
                    ambiente cómodo para dos huéspedes.
                </p>

                <div class="habitacion-detalles">
                    <span>2 PERSONAS</span>
                    <span class="habitacion-cantidad">10 HABITACIONES</span>
                </div>

            </div>
        </article>

        <!-- HABITACIÓN MATRIMONIAL -->
        <article class="habitacion-card">

            <div class="habitacion-imagen">
                <img
                    src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1000&q=85"
                    alt="Habitación matrimonial de Hotel Cielo">
            </div>

            <div class="habitacion-info">

                <h3>Habitación Matrimonial</h3>

                <p>
                    Un ambiente íntimo y confortable con una
                    cama grande, pensado para disfrutar
                    de una estancia especial.
                </p>

                <div class="habitacion-detalles">
                    <span>2 PERSONAS</span>
                    <span class="habitacion-cantidad">08 HABITACIONES</span>
                </div>

                </div>
            </article>

            <!-- HABITACIÓN FAMILIAR -->
            <article class="habitacion-card">

                <div class="habitacion-imagen">
                    <img
                        src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1000&q=85"
                        alt="Habitación familiar de Hotel Cielo">
                </div>

                <div class="habitacion-info">

                    <h3>Habitación Familiar</h3>

                    <p>
                        Amplia y confortable, diseñada para
                        familias o grupos que desean compartir
                        una experiencia de descanso.
                    </p>

                    <div class="habitacion-detalles">
                        <span>4 PERSONAS</span>
                        <span class="habitacion-cantidad">04 HABITACIONES</span>
                    </div>

                </div>
            </article>

        </div>

    </section>

    <!-- SECCIÓN DE SERVICIOS -->

    <section class="servicios" id="servicios">

        <div class="servicios-encabezado">

            <div class="subtitulo">NUESTRA HOSPITALIDAD</div>

            <h2>Todo lo que necesitas</h2>

            <p>
                Queremos ofrecerte una experiencia completa,
                con servicios pensados para tu comodidad.
            </p>

        </div>

        <div class="servicios-grid">

            <!-- ALOJAMIENTO -->
            <article class="servicio-card">

                <div class="servicio-icono">⌂</div>

                <h3>Alojamiento</h3>

                <p>
                    Habitaciones cómodas y acogedoras
                    para disfrutar de un descanso tranquilo.
                </p>

            </article>

            <!-- RESERVACIONES -->
            <article class="servicio-card">

                <div class="servicio-icono">▣</div>

                <h3>Reservaciones</h3>

                <p>
                    Reserva tu habitación de manera sencilla
                    desde nuestra página web.
                </p>

            </article>

            <!-- ESTACIONAMIENTO -->
            <article class="servicio-card">

                <div class="servicio-icono">♧</div>

                <h3>Estacionamiento</h3>

                <p>
                    Espacio para estacionar tu vehículo
                    durante tu estancia en el hotel.
                </p>

            </article>

            <!-- SERVICIO A LA HABITACIÓN -->
            <article class="servicio-card">

                <div class="servicio-icono">♨</div>

                <h3>Servicio a la habitación</h3>

                <p>
                    Solicita atención y servicios adicionales
                    sin salir de tu habitación.
                </p>

            </article>

        </div>

    </section>

    <!-- BUSCADOR DE RESERVACIONES -->

    <section class="reservar" id="reservar">

        <div class="reservar-encabezado">

            <div class="subtitulo">PLANIFICA TU ESTANCIA</div>

            <h2>Encuentra tu habitación</h2>

            <p>
                Selecciona tus fechas y la cantidad de huéspedes
                para comenzar tu experiencia en Hotel Cielo.
            </p>

        </div>

        
        <form class="reserva-formulario"
            action="{{ route('disponibilidad.buscar') }}"
            method="POST">

            @csrf

            <div class="reserva-campo">
                <label for="fecha_entrada">FECHA DE ENTRADA</label>
                <input
                    type="date"
                    id="fecha_entrada"
                    name="fecha_entrada"
                    min="{{ date('Y-m-d') }}"
                    required>
            </div>

            <div class="reserva-campo">
                <label for="fecha_salida">FECHA DE SALIDA</label>
                <input
                    type="date"
                    id="fecha_salida"
                    name="fecha_salida"
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    required>
            </div>

            <div class="reserva-campo">
                <label for="huespedes">CANTIDAD DE HUÉSPEDES</label>
                <select id="huespedes" name="huespedes" required>
                    <option value="">Seleccionar huéspedes</option>
                    <option value="1">1 huésped</option>
                    <option value="2">2 huéspedes</option>
                    <option value="3">3 huéspedes</option>
                    <option value="4">4 huéspedes</option>
                </select>
            </div>

            <div class="reserva-boton">
                <button type="submit">
                    CONSULTAR DISPONIBILIDAD
                </button>
            </div>

        </form>

    </section>

    <footer id="contacto">
        <span>© 2026 HOTEL CIELO</span>
        <span>ESPINAR · CUSCO · PERÚ</span>
        <span>HOSPITALIDAD Y DESCANSO</span>
    </footer>

</body>
</html>
