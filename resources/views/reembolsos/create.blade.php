
<x-app-layout>
    <div style="min-height:100vh;background:#171020;padding:35px 25px;color:#F5EEE6;">
        <div style="max-width:1000px;margin:auto;">

            <div style="margin-bottom:30px;">
                <p style="color:#D5B77D;font-size:12px;letter-spacing:4px;">
                    HOTEL CIELO · ESPINAR, CUSCO
                </p>
                <h1 style="font-family:Georgia,serif;font-size:34px;margin:12px 0;">
                    Registrar reembolso
                </h1>
                <p style="color:#D0C5D5;">
                    Registra una devolución total o parcial de un pago.
                </p>
            </div>

            @if($errors->any())
                <div style="background:#4B171D;color:#FECACA;padding:18px;border-radius:8px;margin-bottom:22px;">
                    <strong>Revisa los siguientes datos:</strong>
                    <ul style="margin:10px 0 0 20px;list-style:disc;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="background:#21192B;border:1px solid #493951;border-radius:12px;padding:30px;">

                <h2 style="color:#D5B77D;font-size:21px;margin-bottom:25px;">
                    Información de la devolución
                </h2>

                <form method="POST" action="{{ route('admin.reembolsos.store') }}">
                    @csrf

                    <div style="margin-bottom:24px;">
                        <label for="pago_id" style="display:block;color:#D5B77D;font-weight:bold;margin-bottom:10px;">
                            Pago original
                        </label>

                        <select name="pago_id" id="pago_id" required
                            style="width:100%;padding:14px;border:1px solid #695576;border-radius:7px;background:#171020;color:#F5EEE6;">
                            <option value="">Selecciona un pago</option>

                            @foreach($pagos as $pago)
                                @php
                                    $devuelto = $pago->reembolsos
                                        ->where('estado', 'completado')
                                        ->sum('monto');

                                    $saldo = (float) $pago->monto - (float) $devuelto;
                                @endphp

                                <option value="{{ $pago->id }}" @selected(old('pago_id') == $pago->id)>
                                    {{ $pago->codigo }}
                                    — {{ $pago->reservacion?->huesped?->nombres }}
                                    {{ $pago->reservacion?->huesped?->apellidos }}
                                    — Habitación {{ $pago->reservacion?->habitacion?->numero }}
                                    — Disponible: S/ {{ number_format($saldo, 2) }}
                                </option>
                            @endforeach
                        </select>

                        @if($pagos->isEmpty())
                            <p style="color:#FCD34D;font-size:13px;margin-top:10px;">
                                No hay pagos completados con saldo disponible para reembolsar.
                            </p>
                        @endif
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:22px;margin-bottom:24px;">
                        <div>
                            <label for="monto" style="display:block;color:#D5B77D;font-weight:bold;margin-bottom:10px;">
                                Monto a devolver (S/)
                            </label>
                            <input type="number" name="monto" id="monto"
                                value="{{ old('monto') }}" min="0.01" step="0.01"
                                placeholder="Ejemplo: 60.00" required
                                style="width:100%;padding:14px;border:1px solid #695576;border-radius:7px;background:#171020;color:#F5EEE6;">
                        </div>

                        <div>
                            <label for="metodo_reembolso" style="display:block;color:#D5B77D;font-weight:bold;margin-bottom:10px;">
                                Método de devolución
                            </label>
                            <select name="metodo_reembolso" id="metodo_reembolso" required
                                style="width:100%;padding:14px;border:1px solid #695576;border-radius:7px;background:#171020;color:#F5EEE6;">
                                <option value="">Selecciona un método</option>
                                @foreach(['efectivo'=>'Efectivo','transferencia'=>'Transferencia','tarjeta'=>'Tarjeta','yape'=>'Yape','plin'=>'Plin'] as $valor => $etiqueta)
                                    <option value="{{ $valor }}" @selected(old('metodo_reembolso') == $valor)>
                                        {{ $etiqueta }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom:24px;">
                        <label for="motivo" style="display:block;color:#D5B77D;font-weight:bold;margin-bottom:10px;">
                            Motivo del reembolso
                        </label>
                        <textarea name="motivo" id="motivo" rows="3" maxlength="500" required
                            placeholder="Explica por qué se realizará la devolución."
                            style="width:100%;padding:14px;border:1px solid #695576;border-radius:7px;background:#171020;color:#F5EEE6;resize:vertical;">{{ old('motivo') }}</textarea>
                    </div>

                    <div style="margin-bottom:24px;">
                        <label for="referencia" style="display:block;color:#D5B77D;font-weight:bold;margin-bottom:10px;">
                            Referencia de devolución (opcional)
                        </label>
                        <input type="text" name="referencia" id="referencia"
                            value="{{ old('referencia') }}"
                            placeholder="Número de operación o comprobante"
                            style="width:100%;padding:14px;border:1px solid #695576;border-radius:7px;background:#171020;color:#F5EEE6;">
                    </div>

                    <div style="margin-bottom:30px;">
                        <label for="observaciones" style="display:block;color:#D5B77D;font-weight:bold;margin-bottom:10px;">
                            Observaciones (opcional)
                        </label>
                        <textarea name="observaciones" id="observaciones" rows="3"
                            placeholder="Información adicional..."
                            style="width:100%;padding:14px;border:1px solid #695576;border-radius:7px;background:#171020;color:#F5EEE6;resize:vertical;">{{ old('observaciones') }}</textarea>
                    </div>

                    <div style="border-top:1px solid #493951;padding-top:24px;display:flex;flex-wrap:wrap;gap:14px;">
                        <button type="submit" @disabled($pagos->isEmpty())
                            style="background:#D5B77D;color:#171020;padding:14px 25px;border:0;border-radius:7px;font-weight:bold;cursor:pointer;">
                            Registrar solicitud de reembolso
                        </button>

                        <a href="{{ route('admin.reembolsos.index') }}"
                            style="color:#D0C5D5;padding:12px 18px;text-decoration:none;">
                            Volver al historial
                        </a>
                    </div>
                </form>
            </div>

            <p style="color:#BDB1C5;font-size:12px;margin-top:20px;">
                La solicitud quedará pendiente hasta que el administrador confirme que el dinero fue devuelto.
            </p>
        </div>
    </div>
</x-app-layout>
