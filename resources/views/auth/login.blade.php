
<x-guest-layout>

    <!-- Estado de sesión -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Encabezado -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold" style="color: #6b21a8;">
            Bienvenido a Hotel Cielo
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            Ingresa tus credenciales para acceder al sistema
        </p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Correo electrónico -->
        <div>
            <x-input-label for="email" value="Correo electrónico" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="ejemplo@hotelcielo.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Contraseña -->
        <div class="mt-5">
            <x-input-label for="password" value="Contraseña" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Ingresa tu contraseña"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Recordar sesión -->
        <div class="block mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 shadow-sm focus:ring-purple-500"
                    style="color: #7e22ce;"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Recordar mi sesión
                </span>
            </label>
        </div>

        <!-- Acciones -->
        <div class="mt-7 flex flex-col gap-4">

            @if (Route::has('password.request'))
                <a
                    class="text-sm text-center hover:underline"
                    style="color: #7e22ce;"
                    href="{{ route('password.request') }}"
                >
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <x-primary-button
                class="w-full justify-center py-3"
                style="background-color: #7e22ce;"
            >
                Iniciar sesión
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>
