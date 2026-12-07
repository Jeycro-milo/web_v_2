<x-guest-layout>
    <div class="text-center">
        <!-- Logo/Encabezado -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Cabildo Yascual
            </h1>
            <h2 class="text-xl text-gray-700 mb-4">
                ¡Bienvenido a nuestra plataforma!
            </h2>
            <p class="text-gray-600 text-base leading-relaxed">
                Somos una comunidad dedicada a preservar, compartir y celebrar nuestro patrimonio cultural. 
                Aquí encontrarás información sobre nuestros eventos, documentos históricos, galerías de imágenes 
                y mucho más. Tu participación es fundamental para mantener viva nuestra identidad cultural.
            </p>
        </div>

        <!-- Línea divisoria -->
        <div class="border-t-2 border-gray-300 my-8"></div>

        <!-- Verificación -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                Activar tu cuenta
            </h3>
            <p class="text-gray-600 mb-6">
                Tu cuenta ha sido registrada pero necesita ser activada. 
                El administrador te ha proporcionado un código de activación.
                Ingresa el código para acceder a la plataforma.
            </p>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-700 font-semibold mb-2">Error al activar la cuenta:</p>
                    <ul class="text-red-600 text-sm list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('verify.store') }}">
                @csrf

                <!-- Email -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <x-text-input 
                        id="email" 
                        class="w-full px-4 py-2" 
                        type="email" 
                        name="email" 
                        placeholder="tu@email.com"
                        value="{{ old('email') }}"
                        required 
                    />
                </div>

                <!-- Activation Code -->
                <div class="mb-6">
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Código de activación</label>
                    <x-text-input 
                        id="code" 
                        class="text-center text-2xl tracking-widest w-full py-3" 
                        type="text" 
                        name="code" 
                        placeholder="Ingresa el código"
                        required 
                        autofocus
                    />
                </div>

                <!-- Submit Button -->
                <div class="flex flex-col gap-4">
                    <x-primary-button class="w-full justify-center py-3">
                        {{ __('Activar cuenta') }}
                    </x-primary-button>

                    <p class="text-sm text-gray-600">
                        ¿No tienes código? Contacta al administrador del sistema.
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
