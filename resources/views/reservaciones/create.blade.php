
<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-white">
                    Nueva reservación
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    Registra una reservación para un huésped de Hotel Cielo.
                </p>
            </div>

            <div class="rounded-xl border border-purple-900/40 p-6 md:p-8"
                 style="background:#21182c;">

                <form action="{{ auth()->user()->role?->nombre === 'Administrador'
                    ? route('admin.reservaciones.store')
                    : route('recepcion.reservaciones.store') }}"
                    method="POST">

                    @csrf

                    <h2 class="text-lg font-semibold mb-5"
                        style="color:#D5B77D;">
                        Información del huésped
                    </h2>

                    <div class="mb-7">
                        <label class="block text-sm text-gray-300 mb-2">
                            Seleccionar huésped
                        </label>

                        <select name="huesped_id" required
                                class="w-full rounded-lg border-purple-900/50 text-white"
                                style="background:#30233d;">
                            <option value="">Seleccione un huésped</option>

                            @foreach($huespedes as $huesped)
                                <option value="{{ $huesped->id }}"
                                    {{ old('huesped_id') == $huesped->id ? 'selected' : '' }}>
                                    {{ $huesped->dni }} -
                                    {{ $huesped->nombres }} {{ $huesped->apellidos }}
                                </option>
                            @endforeach
                        </select>

                        @error('huesped_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror

                        @if($huespedes->isEmpty())
                            <p class="text-yellow-400 text-sm mt-2">
                                Primero debes registrar un huésped.
                            </p>
                        @endif
                    </div>

                    <h2 class="text-lg font-semibold mb-5"
                        style="color:#D5B77D;">
                        Información del alojamiento
                    </h2>

                    <div class="mb-6">
                        <label class="block text-sm text-gray-300 mb-2">
                            Habitación
                        </label>

                        <select name="habitacion_id" required
                                class="w-full rounded-lg border-purple-900/50 text-white"
                                style="background:#30233d;">
                            <option value="">Seleccione una habitación</option>

                            @foreach($habitaciones as $habitacion)
                                <option value="{{ $habitacion->id }}"
                                    {{ old('habitacion_id') == $habitacion->id ? 'selected' : '' }}>
                                    Habitación {{ $habitacion->numero }}
                                    | {{ $habitacion->tipoHabitacion->nombre }}
                                    | Capacidad: {{ $habitacion->tipoHabitacion->capacidad }}
                                    | S/ {{ number_format($habitacion->tipoHabitacion->precio_noche, 2) }} por noche
                                </option>
                            @endforeach
                        </select>

                        @error('habitacion_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror

                        @if($habitaciones->isEmpty())
                            <p class="text-yellow-400 text-sm mt-2">
                                No hay habitaciones disponibles para seleccionar.
                            </p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">
                                Fecha de entrada
                            </label>

                            <input type="date"
                                   name="fecha_entrada"
                                   value="{{ old('fecha_entrada') }}"
                                   required
                                   min="{{ now()->toDateString() }}"
                                   class="w-full rounded-lg border-purple-900/50 text-white"
                                   style="background:#30233d;">

                            @error('fecha_entrada')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">
                                Fecha de salida
                            </label>

                            <input type="date"
                                   name="fecha_salida"
                                   value="{{ old('fecha_salida') }}"
                                   required
                                   min="{{ now()->toDateString() }}"
                                   class="w-full rounded-lg border-purple-900/50 text-white"
                                   style="background:#30233d;">

                            @error('fecha_salida')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="mb-6">
                        <label class="block text-sm text-gray-300 mb-2">
                            Cantidad de huéspedes
                        </label>

                        <input type="number"
                               name="cantidad_huespedes"
                               value="{{ old('cantidad_huespedes', 1) }}"
                               min="1"
                               max="4"
                               required
                               class="w-full rounded-lg border-purple-900/50 text-white"
                               style="background:#30233d;">

                        @error('cantidad_huespedes')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <h2 class="text-lg font-semibold mb-5"
                        style="color:#D5B77D;">
                        Información del pago
                    </h2>

                    <div class="mb-6">
                        <label class="block text-sm text-gray-300 mb-2">
                            Método de pago
                        </label>

                        <select name="metodo_pago" required
                                class="w-full rounded-lg border-purple-900/50 text-white"
                                style="background:#30233d;">
                            <option value="">Seleccione un método</option>
                            <option value="en_hotel"
                                {{ old('metodo_pago') === 'en_hotel' ? 'selected' : '' }}>
                                Pago en el hotel
                            </option>
                            <option value="en_linea"
                                {{ old('metodo_pago') === 'en_linea' ? 'selected' : '' }}>
                                Pago en línea
                            </option>
                        </select>

                        @error('metodo_pago')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm text-gray-300 mb-2">
                            Observaciones (opcional)
                        </label>

                        <textarea name="observaciones"
                                  rows="3"
                                  class="w-full rounded-lg border-purple-900/50 text-white"
                                  style="background:#30233d;"
                                  placeholder="Indicaciones adicionales de la reservación...">{{ old('observaciones') }}</textarea>

                        @error('observaciones')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 justify-end">

                        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                            ? route('admin.reservaciones.index')
                            : route('recepcion.reservaciones.index') }}"
                            class="px-5 py-3 rounded-lg text-center text-sm font-semibold text-gray-300"
                            style="background:#30233d;">
                            Volver
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-lg text-sm font-semibold"
                                style="background:#B99A64; color:#171020;">
                            Registrar reservación
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
