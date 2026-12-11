
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibilidad | Hotel Cielo</title>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f6f2;
            color: #211a27;
            font-family: 'Montserrat', sans-serif;
        }

        header {
            background: #171020;
            padding: 22px 8%;
            color: #d5b77d;
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
        }

        main {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
        }

        .resumen {
            background: white;
            padding: 22px;
            border-left: 4px solid #b99a64;
            margin-bottom: 30px;
            line-height: 2;
        }

        .habitacion {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 15px #0000000d;
        }

        .habitacion h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px;
            color: #39264c;
        }

        .precio {
            color: #96733d;
            font-weight: 600;
            font-size: 20px;
        }

        .volver {
            display: inline-block;
            margin-top: 25px;
            color: #72518b;
            text-decoration: none;
            font-weight: 600;
        }

        .vacio {
            background: white;
            padding: 30px;
            border-radius: 5px;
            line-height: 1.8;
        }
    </style>
</head>

<body>

<header>
    HOTEL CIELO
</header>

<main>

    <h1>Habitaciones disponibles</h1>

    <div class="resumen">
        <strong>Entrada:</strong> {{ $fechaEntrada }}<br>
        <strong>Salida:</strong> {{ $fechaSalida }}<br>
        <strong>Huéspedes:</strong> {{ $cantidadHuespedes }}
    </div>

    @forelse ($habitaciones as $habitacion)

        <div class="habitacion">

            <h2>{{ $habitacion->tipoHabitacion->nombre }}</h2>

            <p>
                Habitación: {{ $habitacion->numero }}
            </p>

            <p>
                Capacidad:
                {{ $habitacion->tipoHabitacion->capacidad }} personas
            </p>

            <p>
                Piso: {{ $habitacion->piso }}
            </p>

            <p class="precio">
            S/ {{ number_format((float) $habitacion->tipoHabitacion->precio_noche, 2) }}
            por noche
            </p>
            <p>
                <strong>Noches:</strong> {{ $noches }}
            </p>
            <p>
                <strong>Total de estadía:</strong>
                S/ {{ number_format((float) $habitacion->tipoHabitacion->precio_noche * $noches, 2) }}
            </p>
            <form action="{{ route('reserva.iniciar') }}" method="POST">
            @csrf

            <input
                type="hidden"
                name="habitacion_id"
                value="{{ $habitacion->id }}">

            <input
                type="hidden"
                name="fecha_entrada"
                value="{{ $fechaEntrada }}">

            <input
                type="hidden"
                name="fecha_salida"
                value="{{ $fechaSalida }}">

            <input
                type="hidden"
                name="huespedes"
                value="{{ $cantidadHuespedes }}">

            <button type="submit">
                SELECCIONAR HABITACIÓN
            </button>
        </form>

        </div>

    @empty

        <div class="vacio">
            <h2>No encontramos habitaciones disponibles.</h2>

            <p>
                Puede que no existan habitaciones para las fechas y
                cantidad de huéspedes seleccionados, o que todavía
                no se hayan configurado los precios.
            </p>
        </div>

    @endforelse

    <a href="{{ route('inicio') }}" class="volver">
        ← Volver al inicio
    </a>

</main>

</body>
</html>
