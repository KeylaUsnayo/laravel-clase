@extends('plantilla.master')

@section('contenido')
<script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Configuración opcional para extender los colores de Tailwind si lo deseas
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6', // Azul por defecto
                    }
                }
            }
        }
    </script>
    <!-- Fondo gris claro y centrado absoluto -->
<div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto w-full sm:max-w-md">

        <!-- Tarjeta Principal -->
        <div class="bg-white py-8 px-4 shadow-xl rounded-2xl sm:px-10 border border-slate-100">

            <!-- Encabezado / Branding -->
            <div class="text-center mb-8">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600 mb-4">
                    <!-- Icono SVG de un candado (No requiere librerías externas de iconos) -->
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Bienvenido de nuevo</h2>
                <p class="mt-2 text-sm text-slate-500">Ingresa tus credenciales para acceder</p>
            </div>

            <!-- Alertas de Error de Laravel -->
            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <ul class="list-disc space-y-1 text-sm text-red-700 pl-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Formulario -->
            <form action="/login" method="POST" class="space-y-6">
                @csrf

                <!-- Campo: Nombre de Usuario -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-slate-700">Nombre de Usuario</label>
                    <div class="mt-1">
                        <input type="text"
                               id="nombre"
                               name="nombre"
                               value="{{ old('nombre') }}"
                               required
                               autofocus
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:text-sm transition duration-150 @error('nombre') border-red-500 ring-2 ring-red-500/20 @enderror"
                               placeholder="tu_usuario">
                    </div>
                </div>

                <!-- Campo: Contraseña -->
                <div>
                    <label for="clave" class="block text-sm font-medium text-slate-700">Contraseña</label>
                    <div class="mt-1">
                        <input type="password"
                               id="clave"
                               name="clave"
                               required
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:text-sm transition duration-150 @error('clave') border-red-500 ring-2 ring-red-500/20 @enderror"
                               placeholder="••••••••">
                    </div>
                </div>

                <!-- Recordarme y Olvido de contraseña -->
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <label for="remember" class="ml-2 block text-slate-600">Recordarme</label>
                    </div>
                    <div>
                        <a href="#" class="font-medium text-blue-600 hover:text-blue-500 transition duration-150">¿Olviste tu clave?</a>
                    </div>
                </div>

                <!-- Botón de Envío -->
                <div>
                    <button type="submit" class="flex w-full justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:bg-blue-700 transition duration-150">
                        Iniciar Sesión
                    </button>
                </div>
            </form>

        </div>

        <!-- Enlace inferior -->
        <p class="mt-6 text-center text-sm text-slate-500">
            ¿No tienes una cuenta?
            <a href="#" class="font-semibold text-blue-600 hover:text-blue-500 transition duration-150">Regístrate</a>
        </p>
    </div>
</div>
@endsection
