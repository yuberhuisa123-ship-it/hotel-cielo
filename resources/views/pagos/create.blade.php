
<x-app-layout>
    <div style="min-height: 100vh; background: #171020; padding: 35px 25px; color: #F5EEE6;">
        <div style="max-width: 1000px; margin: auto;">

            {{-- ENCABEZADO --}}
            <div style="margin-bottom: 30px;">
                <p style="color: #D5B77D; font-size: 12px; letter-spacing: 4px; margin-bottom: 12px;">
                    HOTEL CIELO · ESPINAR, CUSCO
                </p>

                <h1 style="font-family: Georgia, serif; font-size: 34px; color: #F5EEE6; margin: 0;">
                    Registrar pago
                </h1>

                <p style="color: #D0C5D5; margin-top: 10px;">
                    Registra los pagos recibidos por las reservaciones del hotel.
                </p>
            </div>

            {{-- ERRORES --}}
            @if($errors->any())
                <div style="background: #4B171D; border: 1px solid #9F343E; color: #FECACA; padding: 18px; border-radius: 8px; margin-bottom: 22px;">
                    <strong>Revisa los siguientes datos:</strong>
                    <ul style="margin: 10px 0 0 20px; list-style: disc;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORMULARIO --}}
            <div style="background: #21192B; border: 1px solid #493951; border-radius: 12px; padding: 30px; box-shadow: 0 12px 30px rgba(0,0,0,.3);">

                <h2 style="font-size: 21px; color: #D5B77D; margin-bottom: 8px;">
                    Información del pago
                </h2>

                <p style="font-size: 13px; color: #BDB1C5; margin-bottom: 28px;">
                    Completa los campos para registrar el pago en el sistema.
                </p>

                <form method="POST" action="{{ auth()->user()->role?->nombre === 'Administrador'
                    ? route('admin.pagos.store')
                    : route('recepcion.pagos.store') }}">
                    @csrf

                    {{-- RESERVACIÓN --}}
                    <div style="margin-bottom: 24px;">
                        <label for="reservacion_id" style="display: block; color: #D5B77D; font-weight: bold; margin-bottom: 10px;">
                            Reservación
                        </label>

                        <select id="reservacion_id" name="reservacion_id" required
                            style="width: 100%; padding: 14px; border: 1px solid #695576; border-radius: 7px; background: #171020; color: #F5EEE6;">
                            <option value="" style="color: #F5EEE6;">Selecciona una reservación</option>

                            @foreach($reservaciones as $reservacion)
                                <option value="{{ $reservacion->id }}" @selected(old('reservacion_id') == $reservacion->id)>
                                    {{ $reservacion->codigo }}
                                    — {{ $reservacion->huesped?->nombres }} {{ $reservacion->huesped?->apellidos }}
                                    — Habitación {{ $reservacion->habitacion?->numero }}
                                    — Total: S/ {{ number_format($reservacion->total, 2) }}
                                </option>
                            @endforeach
                        </select>

                        @if($reservaciones->isEmpty())
                            <p style="color: #E8B66D; font-size: 13px; margin-top: 10px;">
                                No hay reservaciones disponibles para registrar pagos.
                            </p>
                        @endif
                    </div>

                    {{-- MONTO Y MÉTODO --}}
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px; margin-bottom: 24px;">

                        <div>
                            <label for="monto" style="display: block; color: #D5B77D; font-weight: bold; margin-bottom: 10px;">
                                Monto (S/)
                            </label>

                            <input id="monto" type="number" name="monto"
                                value="{{ old('monto') }}" min="0.01" step="0.01"
                                placeholder="Ejemplo: 60.00" required
                                style="width: 100%; padding: 14px; border: 1px solid #695576; border-radius: 7px; background: #171020; color: #F5EEE6;">
                        </div>

                        <div>
                            <label for="metodo_pago" style="display: block; color: #D5B77D; font-weight: bold; margin-bottom: 10px;">
                                Método de pago
                            </label>

                            <select id="metodo_pago" name="metodo_pago" required
                                style="width: 100%; padding: 14px; border: 1px solid #695576; border-radius: 7px; background: #171020; color: #F5EEE6;">
                                <option value="">Selecciona un método</option>
                                <option value="efectivo" @selected(old('metodo_pago') == 'efectivo')>Efectivo</option>
                                <option value="tarjeta" @selected(old('metodo_pago') == 'tarjeta')>Tarjeta</option>
                                <option value="transferencia" @selected(old('metodo_pago') == 'transferencia')>Transferencia</option>
                                <option value="yape" @selected(old('metodo_pago') == 'yape')>Yape</option>
                                <option value="plin" @selected(old('metodo_pago') == 'plin')>Plin</option>
                            </select>
                        </div>
                    </div>

                    {{-- REFERENCIA --}}
                    <div style="margin-bottom: 24px;">
                        <label for="referencia" style="display: block; color: #D5B77D; font-weight: bold; margin-bottom: 10px;">
                            Referencia del pago (opcional)
                        </label>

                        <input id="referencia" type="text" name="referencia"
                            value="{{ old('referencia') }}"
                            placeholder="Número de operación o comprobante"
                            style="width: 100%; padding: 14px; border: 1px solid #695576; border-radius: 7px; background: #171020; color: #F5EEE6;">
                    </div>

                    {{-- OBSERVACIONES --}}
                    <div style="margin-bottom: 30px;">
                        <label for="observaciones" style="display: block; color: #D5B77D; font-weight: bold; margin-bottom: 10px;">
                            Observaciones (opcional)
                        </label>

                        <textarea id="observaciones" name="observaciones" rows="4"
                            placeholder="Escribe alguna observación sobre el pago..."
                            style="width: 100%; padding: 14px; border: 1px solid #695576; border-radius: 7px; background: #171020; color: #F5EEE6; resize: vertical;">{{ old('observaciones') }}</textarea>
                    </div>

                    {{-- BOTONES --}}
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 14px; border-top: 1px solid #493951; padding-top: 24px;">

                        <button type="submit"
                            style="background: #D5B77D; color: #171020; border: none; padding: 14px 25px; border-radius: 7px; font-weight: bold; cursor: pointer;">
                            Registrar pago
                        </button>

                        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                            ? route('admin.pagos.index')
                            : route('recepcion.pagos.index') }}"
                            style="color: #D0C5D5; padding: 12px 18px; text-decoration: none;">
                            Volver al historial
                        </a>
                    </div>
                </form>
            </div>

            {{-- NOTA --}}
            <p style="color: #BDB1C5; font-size: 12px; margin-top: 20px;">
                Nota: registra únicamente pagos que hayan sido recibidos y verificados. No introduzcas números completos de tarjetas ni códigos CVV.
            </p>

        </div>
    </div>
</x-app-layout>
