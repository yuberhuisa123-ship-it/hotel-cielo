<x-app-layout>
    <div class="hc-huespedes">
        <style>
            .hc-huespedes {
                padding: 35px;
                color: #eee7f5;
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

            .hc-huespedes .hc-panel {
                background: #211a2b;
                border: 1px solid #3b3047;
                border-radius: 10px;
                padding: 28px;
                margin-top: 25px;
                max-width: 850px;
            }

            .hc-huespedes .hc-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
            }

            .hc-huespedes label {
                display: block;
                color: #d5b77d;
                font-size: 12px;
                margin-bottom: 8px;
            }

            .hc-huespedes input {
                width: 100%;
                background: #171020;
                border: 1px solid #493b53;
                color: #f5eee6;
                border-radius: 6px;
                padding: 12px;
                font-size: 13px;
            }

            .hc-huespedes input:focus {
                outline: none;
                border-color: #b99a64;
            }

            .hc-huespedes .hc-error {
                color: #ff9ca8;
                font-size: 11px;
                margin-top: 5px;
            }

            .hc-huespedes .hc-acciones {
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                margin-top: 28px;
                flex-wrap: wrap;
            }

            .hc-huespedes .hc-boton {
                padding: 12px 20px;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none;
                border: none;
                cursor: pointer;
            }

            .hc-huespedes .hc-guardar {
                background: #b99a64;
                color: #21182b;
            }

            .hc-huespedes .hc-volver {
                background: #382e43;
                color: #eee7f5;
            }

            @media(max-width: 650px) {
                .hc-huespedes .hc-grid {
                    grid-template-columns: 1fr;
                }

                .hc-huespedes {
                    padding: 20px;
                }
            }
        </style>

        <div>
            <div class="hc-etiqueta">Hotel Cielo · Huéspedes</div>
            <h1>Registrar huésped</h1>
            <p class="hc-descripcion">
                Ingresa los datos personales del nuevo huésped.
            </p>
        </div>

        <div class="hc-panel">
            <form method="POST" action="{{ route(auth()->user()->role?->nombre === 'Administrador' ? 'admin.huespedes.store' : 'recepcion.huespedes.store') }}">
                @csrf

                <div class="hc-grid">

                    <div>
                        <label for="dni">DNI *</label>
                        <input type="text" id="dni" name="dni"
                            value="{{ old('dni') }}" maxlength="20"
                            placeholder="Ingrese el DNI" required>
                        @error('dni')
                            <p class="hc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nombres">Nombres *</label>
                        <input type="text" id="nombres" name="nombres"
                            value="{{ old('nombres') }}"
                            placeholder="Ingrese los nombres" required>
                        @error('nombres')
                            <p class="hc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="apellidos">Apellidos *</label>
                        <input type="text" id="apellidos" name="apellidos"
                            value="{{ old('apellidos') }}"
                            placeholder="Ingrese los apellidos" required>
                        @error('apellidos')
                            <p class="hc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono"
                            value="{{ old('telefono') }}"
                            placeholder="Ingrese el teléfono">
                        @error('telefono')
                            <p class="hc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="ejemplo@correo.com">
                        @error('email')
                            <p class="hc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion"
                            value="{{ old('direccion') }}"
                            placeholder="Ingrese la dirección">
                        @error('direccion')
                            <p class="hc-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="hc-acciones">
                    <a href="{{ route(auth()->user()->role?->nombre === 'Administrador' ? 'admin.huespedes.index' : 'recepcion.huespedes.index') }}"
                        class="hc-boton hc-volver">
                        Volver
                    </a>

                    <button type="submit" class="hc-boton hc-guardar">
                        Guardar huésped
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
