<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Siska') }} - Inicio de Sesión</title>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Estilo de iziToast -->
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">
 
 <!-- Script de iziToast -->
 <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
 
 

    <!-- Estilos de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Estilo personalizado para iziToast */
        .iziToast {
            font-family: 'Arial', sans-serif;
            border-radius: 8px; /* Bordes redondeados */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra suave */
        }
    </style>
    
    <style>
        body {
            background: linear-gradient(135deg, #6f42c1, #ff79c6);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Arial', sans-serif;
        }
        .login-container {
            background: #ffffff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1.5rem;
            color: #6f42c1;
        }
        .btn-primary {
            background-color: #6f42c1;
            border: none;
        }
        .btn-primary:hover {
            background-color: #5b33a8;
        }
        .form-control:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
        }
        .forgot-password {
            font-size: 0.9rem;
            color: #6f42c1;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
    </style>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <script>
        if ('serviceWorker' in navigator) {
window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js')
        .then((registration) => {
            console.log('Service Worker registrado con éxito:', registration);
        })
        .catch((error) => {
            console.error('Error al registrar el Service Worker:', error);
        });
});
}

    </script>
</head>
<body>  
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="login-container">
        <div class="login-header">
            <img src="{{ asset(path: 'img/logo.jpg') }}" alt="Logo de Multiservicios Express" style="width: 120px;height: 120px;">
        </div>


        <form method="POST" action="{{ route('inicioSession') }}">
            @csrf

            <!-- correo_usu -->
            <div class="mb-3">
                <label for="correo_usu" class="form-label">{{ __('Correo Electrónico') }}</label>
                <input id="correo_usu" type="correo_usu" name="correo_usu" class="form-control" placeholder="Introduce tu correo" value="{{ old('correo_usu') }}" required autofocus>
                @error('correo_usu')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="mb-3">
                <label for="contrasenia" class="form-label">{{ __('Contraseña') }}</label>
                <input id="contrasenia" type="password" name="contrasenia" class="form-control" placeholder="Introduce tu contraseña" required>
                @error('contrasenia')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Recuérdame -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">
                    {{ __('Recuérdame') }}
                </label>
            </div>

            <!-- Botón de Inicio de Sesión -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    {{ __('Iniciar Sesión') }}
                </button>
            </div>

            <!-- Olvidaste tu contraseña -->
            <div class="text-center mt-3">
                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Scripts de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripts de iziToast -->
    <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>

    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                iziToast.error({
                    title: 'Error',
                    message: "{{ $error }}",
                    color: 'red', // El fondo será rojo
                    position: 'topRight',
                    transitionIn: 'fadeIn',
                    transitionOut: 'fadeOut',
                    messageColor: '#fff',  // El texto será blanco
                    backgroundColor: '#d9534f',  // Fondo rojo más suave
                    icon: 'fa fa-exclamation-circle', // Ícono de advertencia
                });
            @endforeach
        @endif
    
        @if (session('error'))
            iziToast.error({
                title: 'Error',
                message: "{{ session('error') }}",
                color: 'red', // El fondo será rojo
                position: 'topRight',
                transitionIn: 'fadeIn',
                transitionOut: 'fadeOut',
                messageColor: '#fff',  // El texto será blanco
                backgroundColor: '#d9534f',  // Fondo rojo más suave
                icon: 'fa fa-exclamation-circle', // Ícono de advertencia
            });
        @endif
    </script>
</body>
</html>
