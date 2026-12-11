
<x-app-layout>

    <style>
        .hc-habitaciones {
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
        }

        .hc-panel {
            background: #241a2e;
            border: 1px solid rgba(213,183,125,.2);
            padding: 25px;
            border-radius: 5px;
        }

        .hc-tabla {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .hc-tabla th {
            color: #d5b77d;
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid rgba(213,183,125,.25);
            font-size: 10px;
            letter-spacing: 1px;
        }

        .hc-tabla td {
            color: #f5eee6;
            padding: 16px 12px;
            border-bottom: 1px solid rgba(213,183,125,.12);
        }

        .hc-estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 3px;
            font-size: 10px;
            text-transform: capitalize;
        }

        .disponible {
            background: rgba(85,184,137,.15);
            color: #55b889;
        }

        .ocupada {
            background: rgba(217,107,107,.15);
            color: #e58b8b;
        }

        .limpieza {
            background: rgba(213,183,125,.15);
            color: #d5b77d;
        }

        .mantenimiento {
            background: rgba(153,153,153,.15);
            color: #bbb;
        }

        .hc-paginacion {
            margin-top: 25px;
            color: #d5b77d;
        }

        @media(max-width: 750px) {
            .hc-habitaciones {
                padding: 22px 15px;
            }

            .hc-tabla {
                min-width: 750px;
            }

            .hc-tabla-contenedor {
                overflow-x: auto;
            }
        }
    </style>

    <div class="hc-habitaciones">
        <div class="hc-contenedor">

            <div class="mb-8">
                <div class="hc-etiqueta mb-3">
                    HOTEL CIELO · ESPINAR, CUSCO
                </div>

                <h1 class="hc-titulo">
                    Gestión de habitaciones
                </h1>

                <p class="hc-descripcion mt-2">
                    Consulta y supervisa las habitaciones del establecimiento.
                </p>
            </div>

            <div class="hc-panel">

                <div class="flex justify-between items-center flex-wrap gap-3 mb-6">
                    <div>
                        <h2 class="hc-titulo" style="font-size:27px;">
                            Habitaciones registradas
                        </h2>

                        <p class="hc-descripcion mt-1">
                            Total: {{ $habitaciones->total() }} habitaciones
                        </p>
                    </div>
                </div>

                <div class="hc-tabla-contenedor">
                    <table class="hc-tabla">
                        <thead>
                            <tr>
                                <th>NÚMERO</th>
                                <th>CATEGORÍA</th>
                                <th>PISO</th>
                                <th>CAPACIDAD</th>
                                <th>PRECIO POR NOCHE</th>
                                <th>ESTADO</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($habitaciones as $habitacion)
                                <tr>
                                    <td>{{ $habitacion->numero }}</td>

                                    <td>
                                        {{ $habitacion->tipoHabitacion->nombre }}
                                    </td>

                                    <td>{{ $habitacion->piso }}</td>

                                    <td>
                                        {{ $habitacion->tipoHabitacion->capacidad }}
                                        personas
                                    </td>

                                    <td>
                                        S/ {{ number_format($habitacion->tipoHabitacion->precio_noche, 2) }}
                                    </td>

                                    <td>
                                        <span class="hc-estado {{ $habitacion->estado }}">
                                            {{ $habitacion->estado }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-8">
                                        No hay habitaciones registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="hc-paginacion">
                    {{ $habitaciones->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
