
<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-white">
                        Gestión de reservaciones
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">
                        Consulta y administra las reservaciones de Hotel Cielo.
                    </p>
                </div>

                <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                    ? route('admin.reservaciones.create')
                    : route('recepcion.reservaciones.create') }}"
                    class="inline-flex items-center justify-center px-5 py-3 rounded-lg text-sm font-semibold"
                    style="background:#B99A64; color:#171020;">
                    + Nueva reservación
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 p-4 rounded-lg text-sm"
                     style="background:#173d30; color:#a7f3d0;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-lg text-sm"
                     style="background:#492126; color:#fecaca;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="rounded-xl overflow-hidden border border-purple-900/40"
                 style="background:#21182c;">

                <div class="px-6 py-5 border-b border-purple-900/40">
                    <h2 class="text-lg font-semibold text-white">
                        Reservaciones registradas
                    </h2>
                    <p class="text-sm text-gray-400 mt-1">
                        Total: {{ $reservaciones->total() }} reservaciones
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead style="background:#30233d; color:#D5B77D;">
                            <tr>
                                <th class="px-5 py-4">Código</th>
                                <th class="px-5 py-4">Huésped</th>
                                <th class="px-5 py-4">Habitación</th>
                                <th class="px-5 py-4">Entrada</th>
                                <th class="px-5 py-4">Salida</th>
                                <th class="px-5 py-4">Total</th>
                                <th class="px-5 py-4">Estado</th>
                                <th class="px-5 py-4 text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-purple-900/30 text-gray-200">
                            @forelse($reservaciones as $reservacion)
                                <tr class="hover:bg-purple-950/30">
                                    <td class="px-5 py-4 font-semibold"
                                        style="color:#D5B77D;">
                                        {{ $reservacion->codigo }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $reservacion->huesped->nombres ?? '' }}
                                        {{ $reservacion->huesped->apellidos ?? '' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $reservacion->habitacion->numero ?? '—' }}
                                        <div class="text-xs text-gray-400">
                                            {{ $reservacion->habitacion->tipoHabitacion->nombre ?? '—' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $reservacion->fecha_entrada->format('d/m/Y') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $reservacion->fecha_salida->format('d/m/Y') }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold">
                                        S/ {{ number_format($reservacion->total, 2) }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @php
                                            $colores = [
                                                'pendiente' => ['#49391c', '#fcd34d'],
                                                'confirmada' => ['#173d30', '#86efac'],
                                                'cancelada' => ['#492126', '#fecaca'],
                                                'en_curso' => ['#243b63', '#bfdbfe'],
                                                'finalizada' => ['#343044', '#ddd6fe'],
                                                'no_show' => ['#493020', '#fdba74'],
                                            ];

                                            $color = $colores[$reservacion->estado] ?? ['#30233d', '#fff'];
                                        @endphp

                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold"
                                              style="background:{{ $color[0] }}; color:{{ $color[1] }};">
                                            {{ ucfirst(str_replace('_', ' ', $reservacion->estado)) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <a href="{{ auth()->user()->role?->nombre === 'Administrador'
                                            ? route('admin.reservaciones.edit', $reservacion)
                                            : route('recepcion.reservaciones.edit', $reservacion) }}"
                                            class="font-semibold mr-3"
                                            style="color:#D5B77D;">
                                            Editar
                                        </a>
                                        @if(in_array($reservacion->estado, ['pendiente', 'confirmada']))
                                            <form action="{{ auth()->user()->role?->nombre === 'Administrador'
                                                ? route('admin.reservaciones.destroy', $reservacion)
                                                : route('recepcion.reservaciones.destroy', $reservacion) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="
                                                    const motivo = prompt('Escribe el motivo de la cancelación:');
                                                    if (!motivo || !motivo.trim()) return false;
                                                    this.querySelector('[name=motivo_cancelacion]').value = motivo.trim();
                                                    return confirm('¿Estás seguro de que deseas cancelar esta reservación?');
                                                ">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="motivo_cancelacion">
                                                <button type="submit"
                                                        class="font-semibold text-red-400">
                                                    Cancelar
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                                        Todavía no hay reservaciones registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-5 border-t border-purple-900/40">
                    {{ $reservaciones->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
