<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Admin & Dashboard Template based on Bootstrap 5">
    <meta name="author" content="AdminKit">
    <meta name="keywords" content="adminkit, bootstrap, admin, dashboard, responsive, web, ui kit, front-end">

    <link rel="shortcut icon" href="{{ asset('plantilla/img/icons/icon-48x48.png') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com">

    <title>Multiservicios</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- iziToast -->
    <link href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    

    <!-- Custom App CSS -->
    <link href="{{ asset('plantilla/css/app.css') }}" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- iziToast -->
    <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>

   

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Styles -->
    <style>
        /* Table Header Styling */
        #sucursalesTable thead th {
            text-align: center;
            background-color: #222E3C !important;
            color: #ffffff;
        }

        /* Row Hover Effect */
        #sucursalesTable tbody tr:hover {
            background-color: #343a40 !important;
            color: #ffffff;
        }

        /* Alternating Row Colors */
        #sucursalesTable tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        #sucursalesTable tbody tr:nth-child(odd) {
            background-color: #e9ecef;
        }

        /* Action Buttons */
        .btn-info {
            background-color: #5bc0de;
            border-color: #46b8da;
        }

        .btn-danger {
            background-color: #d9534f;
            border-color: #d43f3a;
        }

        .btn-info:hover,
        .btn-danger:hover {
            opacity: 0.9;
        }
    </style>
    {{-- pwa --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#f3b302"> <!-- Color del navegador -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    {{-- sw --}}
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


<?php
// Establecer la zona horaria a Ecuador (Guayaquil)
date_default_timezone_set('America/Guayaquil');

// Ahora puedes usar funciones de fecha y hora, como date(), que se basarán en la zona horaria de Ecuador
// echo date('Y-m-d H:i:s');  // Imprime la fecha y hora actual en formato 'YYYY-MM-DD HH:MM:SS'

?>

<body>
    <div class="wrapper">
        <nav id="sidebar" class="sidebar js-sidebar">
            <div class="sidebar-content js-simplebar">
                <a class="sidebar-brand" href="{{ route('kpi.index') }}">
                    <img src="{{ asset(path: 'img/empresa_logo.jpg') }}" alt="Logo de Multiservicios Express"
                        style="width: 200px;height: 80px;">
                </a>

                <ul class="sidebar-nav">
                    <li class="sidebar-header">
                        PAGINAS
                    </li>

                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('empresa.index') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('empresa.index') }}">
                                    <i class="align-middle" data-feather="sliders"></i>
                                    <span class="align-middle">EMPRESA</span>
                                </a>
                            </li>
                        @endif
                    @endauth

                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('sucursal.index') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('sucursal.index') }}">
                                    <i class="fa-solid fa-sitemap"></i> <span class="align-middle">SUCURSALES</span>
                                </a>
                            </li>
                        @endif
                    @endauth
                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('servicios.index') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('servicios.index') }}">
                                    <i class="align-middle" data-feather="user"></i> <span
                                        class="align-middle">SERVICIOS</span>
                                </a>
                            </li>
                        @endif
                    @endauth
                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('usuarios.index') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('usuarios.index') }}">
                                    <i class="align-middle" data-feather="user"></i> <span
                                        class="align-middle">USUARIOS</span>
                                </a>
                            </li>
                        @endif
                    @endauth

                    <li class="sidebar-item {{ request()->routeIs('cliente.index') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('cliente.index') }}">
                            <i class="align-middle" data-feather="user"></i> <span class="align-middle">CLIENTES</span>
                        </a>
                    </li>

                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('cajas.index') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('cajas.index') }}">
                                    <i class="align-middle" data-feather="user"></i> <span class="align-middle">CAJAS</span>
                                </a>
                            </li>
                        @endif
                    @endauth
                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('cuentas.index') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('cuentas.index') }}">
                                    <i class="fa-solid fa-address-book"></i> <span class="align-middle">CUENTAS</span>
                                </a>
                            </li>
                        @endif
                    @endauth
                    @auth
                        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                            <li class="sidebar-item {{ request()->routeIs('ordenes.general') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('ordenes.general') }}">
                                    <i class="align-middle" data-feather="user"></i> <span class="align-middle">REPORTES
                                        GENERALES</span>
                                </a>
                            </li>
                        @endif
                        @if (auth()->user()->perfil_usu === 'EMPLEADO')
                            <li class="sidebar-item {{ request()->routeIs('detalles') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('detalles') }}">
                                    <i class="fa-solid fa-sitemap"></i> <span class="align-middle">EMPLEADOS</span>
                                </a>
                            </li>
                        @endif
                    @endauth
                    @auth

                    @endauth

                    <li class="sidebar-item {{ request()->routeIs('ordenes.index') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('ordenes.index') }}">
                            <i class="align-middle" data-feather="user"></i> <span class="align-middle">ÓRDENES GENERADAS</span>
                        </a>
                    </li>
                    @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                    <li class="sidebar-item {{ request()->routeIs('empleados') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('empleados') }}">
                            <i class="fa-solid fa-users-viewfinder"></i> <span class="align-middle">EMPLEADOS</span>
                        </a>
                    </li>
                    @endif


                    @auth
                        @if (auth()->user()->perfil_usu === 'EMPLEADO')
                            <div id="infoCard" class="sidebar-cta" style="display: none;">
                                <div class="sidebar-cta-content" style="padding: 20px;">
                                    <strong class="d-inline-block mb-2"
                                        style="font-size: 16px; font-weight: bold; color: #007bff;">
                                        Hola, <span id="userName">Usuario</span>
                                    </strong>
                                    <div class="mb-3 text-sm" style="font-size: 14px; color: #dce7f1;">
                                        Fue asignado a la sucursal: <span id="sucursalName">Nombre de la sucursal</span>
                                    </div>
                                    <div class="mb-3 text-sm" style="font-size: 14px; color: #dfe8f1;">
                                        Es responsable de la caja: <span id="boxName">Nombre de la caja</span>
                                    </div>
                                    <div class="mb-3 text-sm" style="font-size: 14px; color: #dfe8f1;">
                                        Saldo Actual de la caja: <span id="boxBalance">$0.00</span>
                                    </div>

                                    <!-- Nueva sección para los Bancos -->
                                    <div id="bankInfo"></div>
                                </div>
                            </div>
                        @endif
                    @endauth
                    <script>
                        $(document).ready(function() {
                            var usuario_id = {{ Auth::user()->id_usu }}; // Obtener el ID del usuario logueado

                            obtenerInformacionUsuario(usuario_id);

                            // Función AJAX para obtener la información del usuario
                            function obtenerInformacionUsuario(usuario_id) {
                                $.ajax({
                                    url: '{{ route('usuario.info', ['id_usu' => '__usuario_id__']) }}'.replace(
                                        "__usuario_id__", usuario_id), // Reemplazar con el ID del usuario
                                    method: 'GET',
                                    success: function(data) {
                                        console.log(data); // Verificar los datos que recibimos

                                        $('#userName').text(data.usuario);
                                        $('#sucursalName').text(data.sucursal);
                                        $('#boxName').text(data.caja);
                                        $('#boxBalance').text(data.saldo_actual ?
                                            `$${parseFloat(data.saldo_actual).toFixed(2)}` : 'No disponible');

                                        // Mostrar todos los bancos y sus saldos
                                        if (data.bancos.length > 0) {
                                            let bancosHtml = '';
                                            data.bancos.forEach(function(banco) {
                                                bancosHtml += `
                                                <div class="mb-3 text-sm" style="font-size: 14px; color: #dfe8f1;">
                                                    Banco: ${banco.banco_cuenta} - Saldo: $${parseFloat(banco.saldo).toFixed(2)}
                                                </div>
                                            `;
                                            });
                                            $('#bankInfo').html(
                                                bancosHtml); // Insertamos la información en el contenedor de bancos
                                        }

                                        // Mostrar el card con la información
                                        $('#infoCard').show();
                                    },
                                    error: function() {
                                        alert("Hubo un error al obtener la información.");
                                    }
                                });
                            }
                        });
                    </script>



            </div>
        </nav>

        <div class="main">
            <nav class="navbar navbar-expand navbar-light navbar-bg">
                <a class="sidebar-toggle js-sidebar-toggle">
                    <i class="hamburger align-self-center"></i>
                </a>

                <div class="navbar-collapse collapse">
                    <ul class="navbar-nav navbar-align">

                        {{--  <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#"
                                data-bs-toggle="dropdown">
                                <i class="align-middle" data-feather="settings"></i>
                            </a>

                            <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#"
                                data-bs-toggle="dropdown">
                                {{-- <img src="{{ asset('plantilla/img/avatars/avatar.jpg') }}"
                                    class="avatar img-fluid rounded me-1" alt="Charles Hall" />  <span class="text-dark">{{ auth()->user()->nombre_usu }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ asset('plantilla/pages-profile.html') }}"><i
                                            class="align-middle me-1" data-feather="user"></i> perfil</a>
                                    <a class="dropdown-item" href="{{ route('ordenes.diario') }}"><i class="align-middle me-1"
                                            data-feather="pie-chart"></i> reportes del dia</a>
                                    {{-- <a class="dropdown-item" href="{{ route('prueba.excel') }}"><i class="align-middle me-1"
                                            data-feather="pie-chart"></i> Prueba</a> 
                                    <div class="dropdown-divider"></div>
                                    {{-- <a class="dropdown-item" href="{{ asset('plantilla/index.htm') }}l"><i
                                            class="align-middle me-1" data-feather="settings"></i> Settings & Privacy</a>
                                    <a class="dropdown-item" href="#"><i class="align-middle me-1"
                                            data-feather="help-circle"></i> Help Center</a> 
                                    {{-- <div class="dropdown-divider"></div>
                                    <center>
    
                                        {{-- <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary">Salir</button>
                                        </form> 
                                    </center>
                                </div>
        
                             
                            </li> --}}


                        @auth
                            @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
                                <li>
                                    <a class="dropdown-item" href="{{ route('ordenes.diario') }}"><i
                                            class="align-middle me-1" data-feather="pie-chart"></i> REPORTE DE CAJAS</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('ordenes.diario.cuenta') }}"><i
                                            class="align-middle me-1" data-feather="pie-chart"></i> ÓRDENES DEL DIA</a>
                                </li>
                            @endif
                        @endauth
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary">Salir</button>
                            </form>
                        </li>
                    </ul>

                </div>
            </nav>
