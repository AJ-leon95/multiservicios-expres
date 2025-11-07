<!DOCTYPE html>
<html lang="en">

<head>


    @include('admin.header') {{-- Incluir el header --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles

</head>

<body>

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
                    messageColor: '#fff', // El texto será blanco
                    backgroundColor: '#d9534f', // Fondo rojo más suave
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
                messageColor: '#fff', // El texto será blanco
                backgroundColor: '#d9534f', // Fondo rojo más suave
                icon: 'fa fa-exclamation-circle', // Ícono de advertencia
            });
        @endif
    </script>
    @if (session('success'))
        <script>
            iziToast.success({
                title: 'Correcto!',
                message: "{{ session('success') }}",
                position: 'topRight',
                transitionIn: 'fadeIn',
                transitionOut: 'fadeOut',
                messageColor: '#fff', // Texto blanco
                backgroundColor: '#28a745', // Fondo verde (personaliza si lo deseas)
                icon: 'fa fa-check-circle', // Icono de éxito
            });
        </script>
    @endif

    <div class="main-content">
        <div class="container">
            @yield('content')
        </div> {{-- Aquí se cargará el contenido dinámico --}}
    </div>
    @include('admin.footer') {{-- Incluir el footer --}}
    {{-- <script>
        @if (session('success'))
            iziToast.success({
                title: 'Éxito',
                message: "{{ session('success') }}",
                color: 'green',
                position: 'topRight',
                transitionIn: 'fadeIn',
                transitionOut: 'fadeOut',
            });
        @endif

        @if (session('error'))
            iziToast.error({
                title: 'Error',
                message: "{{ session('error') }}",
                color: 'red',
                position: 'topRight',
                transitionIn: 'fadeIn',
                transitionOut: 'fadeOut',
            });
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                iziToast.error({
                    title: 'Error',
                    message: "{{ $error }}",
                    color: 'red',
                    position: 'topRight',
                    transitionIn: 'fadeIn',
                    transitionOut: 'fadeOut',
                });
            @endforeach
        @endif
    </script> --}}
    
</body>

</html>
