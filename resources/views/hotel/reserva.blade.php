
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Datos del huésped | Hotel Cielo</title>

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
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        h1, h2 {
            font-family: 'Cormorant Garamond', serif;
        }

        h1 {
            font-size: 40px;
        }

        .resumen, .formulario {
            background: white;
            padding: 28px;
            margin-bottom: 25px;
            border-radius: 5px;
            box-shadow: 0 4px 15px #0000000d;
        }

        .resumen {
            border-left: 4px solid #b99a64;
            line-height: 2;
        }

        .campo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-family: inherit;
        }

        button {
            width: 100%;
            padding: 16px;
            background: #171020;
            color: #d5b77d;
            border: none;
            cursor: pointer;
            font-weight: 600;
            letter-spacing: 1px;
        }

        button:hover {
            background: #39264c;
        }

        .total {
            color: #96733d;
            font-size: 22px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<header>
    HOTEL CIELO
</header>

<main>

    <h1>Completa tus datos</h1>

    <div class="resumen">

        <h2>Resumen de tu estadía</h2>

        <p>
            <strong>Habitación:</strong>
            {{ $habitacion->numero }}
        </p>

        <p>
            <strong>Tipo:</strong>
            {{ $habitacion->tipoHabitacion->nombre }}
        </p>

        <p>
            <strong>Entrada:</strong>
            {{ $datos['fecha_entrada'] }}
        </p>

        <p>
            <strong>Salida:</strong>
            {{ $datos['fecha_salida'] }}
        </p>

        <p>
            <strong>Huéspedes:</strong>
            {{ $datos['huespedes'] }}
        </p>

        <p>
            <strong>Noches:</strong>
            {{ $noches }}
        </p>

        <p class="total">
            Total: S/ {{ number_format((float) $total, 2) }}
        </p>

    </div>

    <div class="formulario">

        <h2>Datos personales</h2>

        <p>Introduce tus datos para continuar con la reservación.</p>

        @if ($errors->any())
            <div style="color: #b42318; margin-bottom: 15px;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('reserva.guardar') }}" method="POST">

            @csrf
            <input type="hidden" name="habitacion_id" value="{{ $habitacion->id }}">
            <input type="hidden" name="fecha_entrada" value="{{ $datos['fecha_entrada'] }}">
            <input type="hidden" name="fecha_salida" value="{{ $datos['fecha_salida'] }}">
            <input type="hidden" name="huespedes" value="{{ $datos['huespedes'] }}">
            <div class="campo">
                <label for="dni">DNI</label>
                <input type="text" id="dni" name="dni"
                       maxlength="20" required>
            </div>

            <div class="campo">
                <label for="nombres">NOMBRES</label>
                <input type="text" id="nombres" name="nombres" required>
            </div>

            <div class="campo">
                <label for="apellidos">APELLIDOS</label>
                <input type="text" id="apellidos" name="apellidos" required>
            </div>

            <div class="campo">
                <label for="telefono">TELÉFONO</label>
                <input type="tel" id="telefono" name="telefono">
            </div>

            <div class="campo">
                <label for="email">CORREO ELECTRÓNICO</label>
                <input type="email" id="email" name="email">
            </div>

            <div class="campo">
                <label for="direccion">DIRECCIÓN</label>
                <input type="text" id="direccion" name="direccion">
            </div>
<div class="campo">
    <label for="metodo_pago">MÉTODO DE PAGO</label>

    <select id="metodo_pago" name="metodo_pago" required
            style="width: 100%; padding: 13px; border: 1px solid #ddd;
                   border-radius: 3px; font-family: inherit;">

                <option value="">Selecciona una opción</option>

                <option value="en_linea">
                    Pago en línea
                </option>

                <option value="en_hotel">
                    Pago en el hotel (con tarjeta de garantía)
                </option>

            </select>
            <p style="font-size: 12px; color: #777; line-height: 1.7;">
                Si eliges pagar en el hotel, se solicitará una garantía
                mediante un proveedor de pagos seguro. Hotel Cielo no
                almacenará los datos completos de tu tarjeta.
            </p>
        </div>
            <button type="submit">
                CONTINUAR CON LA RESERVACIÓN
            </button>

        </form>

    </div>

</main>

</body>
</html>
