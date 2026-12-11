
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservación registrada | Hotel Cielo</title>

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
            color: #d5b77d;
            padding: 22px 8%;
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
        }

        main {
            max-width: 750px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .tarjeta {
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 4px 20px #0000000d;
        }

        h1, h2 {
            font-family: 'Cormorant Garamond', serif;
        }

        h1 {
            font-size: 38px;
            color: #39264c;
        }

        .codigo {
            background: #f8f6f2;
            border-left: 4px solid #b99a64;
            padding: 20px;
            margin: 25px 0;
        }

        .codigo strong {
            display: block;
            color: #96733d;
            font-size: 23px;
            margin-top: 10px;
        }

        .detalle {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #eee;
        }

        .total {
            color: #96733d;
            font-size: 24px;
            font-weight: 600;
        }

        .estado {
            display: inline-block;
            background: #fff3d9;
            color: #896322;
            padding: 9px 15px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }

        .nota {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 25px;
        }

        .boton {
            display: block;
            text-align: center;
            background: #171020;
            color: #d5b77d;
            padding: 16px;
            text-decoration: none;
            margin-top: 30px;
        }

        .boton:hover {
            background: #39264c;
        }

        @media (max-width: 500px) {
            .tarjeta {
                padding: 23px;
            }

            .detalle {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<header>
    HOTEL CIELO
</header>

<main>

    <div class="tarjeta">

        <h1>¡Gracias por elegirnos!</h1>

        <p>
            Hemos recibido tu solicitud de reservación.
            Guarda tu código para futuras consultas.
        </p>

        <div class="codigo">
            Código de reservación:
            <strong>{{ $reservacion->codigo }}</strong>
        </div>

        <h2>Detalles de tu estadía</h2>

        <div class="detalle">
            <span>Huésped</span>
            <strong>
                {{ $reservacion->huesped->nombres }}
                {{ $reservacion->huesped->apellidos }}
            </strong>
        </div>

        <div class="detalle">
            <span>Habitación</span>
            <strong>{{ $reservacion->habitacion->numero }}</strong>
        </div>

        <div class="detalle">
            <span>Tipo</span>
            <strong>{{ $reservacion->habitacion->tipoHabitacion->nombre }}</strong>
        </div>

        <div class="detalle">
            <span>Entrada</span>
            <strong>{{ $reservacion->fecha_entrada->format('d/m/Y') }}</strong>
        </div>

        <div class="detalle">
            <span>Salida</span>
            <strong>{{ $reservacion->fecha_salida->format('d/m/Y') }}</strong>
        </div>

        <div class="detalle">
            <span>Huéspedes</span>
            <strong>{{ $reservacion->cantidad_huespedes }}</strong>
        </div>

        <div class="detalle">
            <span>Noches</span>
            <strong>
                {{ $reservacion->fecha_entrada->diffInDays($reservacion->fecha_salida) }}
            </strong>
        </div>

        <div class="detalle">
            <span>Método de pago</span>
            <strong>
                {{ $reservacion->metodo_pago === 'en_hotel'
                    ? 'Pago en el hotel'
                    : 'Pago en línea' }}
            </strong>
        </div>

        <p class="total">
            Total: S/ {{ number_format((float) $reservacion->total, 2) }}
        </p>

        <span class="estado">
            ESTADO: {{ strtoupper($reservacion->estado) }}
        </span>

        <p class="nota">
            Tu reservación está registrada, pero todavía está pendiente
            de completar el proceso de pago o garantía correspondiente.
        </p>

        <a href="{{ route('inicio') }}" class="boton">
            VOLVER AL INICIO
        </a>

    </div>

</main>

</body>
</html>
