<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ 'Información del perfil' }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ 'Actualiza la información de tu perfil y tu correo electrónico.' }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="'Nombre'" />
            <x-text-input id="name" name="nombre" type="text" class="mt-1 block w-full" :value="old('nombre', $user->nombre)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
        </div>

        <div>
            <x-input-label for="email" :value="'Correo electrónico'" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ 'Tu correo electrónico no está verificado.' }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ 'Haz clic aquí para reenviar el correo de verificación.' }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ 'Se ha enviado un nuevo enlace de verificación a tu correo electrónico.' }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="current_password" :value="'Contraseña actual (solo para cambiar tu correo)'" />
            <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error class="mt-2" :messages="$errors->get('current_password')" />
        </div>

        <div class="border-t border-gray-200 pt-4">
            <h3 class="text-sm font-semibold text-gray-800">{{ 'Pregunta de seguridad' }}</h3>
            <p class="text-xs text-gray-500 mt-1">{{ 'Se usa para recuperar tu contraseña sin depender del correo.' }}</p>

            <div class="mt-3">
                <x-input-label for="pregunta_seguridad" :value="'Pregunta'" />
                <x-text-input id="pregunta_seguridad" name="pregunta_seguridad" type="text" class="mt-1 block w-full"
                    :value="old('pregunta_seguridad', $user->pregunta_seguridad)"
                    placeholder="{{ 'Ej: ¿Cuál es el nombre de tu primera mascota?' }}" />
                <x-input-error class="mt-2" :messages="$errors->get('pregunta_seguridad')" />
            </div>

            <div class="mt-3">
                <x-input-label for="respuesta_seguridad" :value="'Respuesta'" />
                <x-text-input id="respuesta_seguridad" name="respuesta_seguridad" type="password" class="mt-1 block w-full" autocomplete="off" />
                <x-input-error class="mt-2" :messages="$errors->get('respuesta_seguridad')" />
                @if ($user->respuesta_seguridad)
                    <p class="text-xs text-green-600 mt-1">{{ 'Ya tienes una respuesta configurada. Déjala en blanco para conservarla.' }}</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ 'Guardar' }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ 'Guardado.' }}</p>
            @endif
        </div>
    </form>
</section>
