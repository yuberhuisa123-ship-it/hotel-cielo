<x-app-layout>
    <div class="hc-huespedes">
        <style>
            .hc-huespedes {
                padding: 35px;
                color: #eee7f5;
            }

            .hc-huespedes .hc-encabezado {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 20px;
                margin-bottom: 28px;
                flex-wrap: wrap;
            }

            .hc-huespedes .hc-etiqueta {
                color: #b99a64;
                font-size: 11px;
                letter-spacing: 3px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .hc-huespedes h1 {
                color: #f5eee6;
                font-family: Georgia, serif;
                font-size: 32px;
                margin-top: 8px;
            }

            .hc-huespedes .hc-descripcion {
                color: #bdb1c5;
                font-size: 13px;
                margin-top: 5px;
            }

            .hc-huespedes .hc-boton {
                background: #b99a64;
                color: #21182b;
                padding: 12px 20px;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none;
                transition: .2s;
            }

            .hc-huespedes .hc-boton:hover {
                background: #d5b77d;
            }

            .hc-huespedes .hc-panel {
                background: #211a2b;
                border: 1px solid #3b3047;
                border-radius: 10px;
                padding: 22px;
                overflow-x: auto;
            }

            .hc-huespedes table {
                width: 100%;
                border-collapse: collapse;
                min-width: 750px;
            }

            .hc-huespedes th {
                color: #b99a64;
                font-size: 11px;
                text-transform: uppercase;
                letter-spacing: 1px;
                text-align: left;
                padding: 15px 12px;
                border-bottom: 1px solid #493b53;
            }

            .hc-huespedes td {
                color: #e4dce9;
                font-size: 13px;
                padding: 16px 12px;
                border-bottom: 1px solid #382e43;
            }

            .hc-huespedes tr:last-child td {
                border-bottom: none;
            }

            .hc-huespedes .hc-vacio {
                text-align: center;
                color: #bdb1c5;
                padding: 35px;
            }

            .hc-huespedes .hc-alerta {
                padding: 13px 16px;
                border-radius: 6px;
                margin-bottom: 20px;
                font-size: 13px;
            }

            .hc-huespedes .hc-exito {
                background: #18382c;
                color: #a8e6c5;
                border: 1px solid #286348;
            }

            .hc-huespedes .hc-error {
                background: #42252c;
                color: #ffb5bd;
                border: 1px solid #713943;
            }

            .hc-huespedes .hc-paginacion {
                margin-top: 20px;
            }
        </style>

        <div class="hc-encabezado">
            <div>
                <div class="hc-etiqueta">Hotel Cielo · Administración</div>
                <h1>Gestión de huéspedes</h1>
                <p class="hc-descripcion">
                    Consulta y administra la información de los huéspedes del hotel.
                </p>
            </div>
            
            <a href="{{ route(auth()->user()->role?->nombre === 'Administrador'
                ? 'admin.huespedes.create'
                : 'recepcion.huespedes.create') }}" class="hc-boton">
                + Registrar huésped
            </a>
                + Registrar huésped
            </a>
        </div>

        @if(session('success'))
            <div class="hc-alerta hc-exito">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="hc-alerta hc-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="hc-panel">
            <table>       
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Teléfono</th>
                        <th>Correo electrónico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                
                <tbody>
                    @forelse($huespedes as $huesped)
                        <tr>
                            <td>{{ $huesped->dni }}</td>
                            <td>{{ $huesped->nombres }}</td>
                            <td>{{ $huesped->apellidos }}</td>
                            <td>{{ $huesped->telefono ?? 'No registrado' }}</td>
                            <td>{{ $huesped->email ?? 'No registrado' }}</td>

                            <td>
                                <div style="display: flex; gap: 8px; align-items: center;">

                                    <a href="{{ route(auth()->user()->role?->nombre === 'Administrador' ? 'admin.huespedes.edit' : 'recepcion.huespedes.edit', $huesped) }}"
                                    style="background: #493b53; color: #f5eee6; padding: 7px 12px; border-radius: 5px; text-decoration: none; font-size: 12px;">
                                        Editar
                                    </a>

                                    <form method="POST"
                                        action="{{ route(auth()->user()->role?->nombre === 'Administrador' ? 'admin.huespedes.destroy' : 'recepcion.huespedes.destroy', $huesped) }}"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este huésped?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            style="background: #713943; color: white; padding: 7px 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 12px;">
                                            Eliminar
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="hc-vacio">
                                Todavía no hay huéspedes registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="hc-paginacion">
                {{ $huespedes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
