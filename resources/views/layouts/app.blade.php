<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Secretaría Académica')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

  {{-- Franja superior con logos --}}
  <header class="brandbar">
    <div class="wrap">
      <img src="{{ asset('https://servicios.medicina.uaslp.mx/encuestaEgresados/img/logoUASLP.png') }}" alt="UASLP">
      <span class="sep"></span>
      <img src="{{ asset('https://adminportal.uaslp.mx/ImgEntidad/45/Paginas/29-08-2022_58_ingenieria.png') }}" alt="Facultad de Ingeniería">
    </div>
  </header>

  {{-- Ribbon cian --}}
  <div class="ribbon"></div>

  {{-- Barra azul con dropdown --}}
  <div class="navband">
    <div class="dropdown">
      <div class="drop">
        <button>PRÁCTICAS PROFESIONALES</button>
        <div class="dropmenu">
          <a href="#">Empleado</a>
          <a href="#">Alumno</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Contenido de cada página --}}
  @yield('content')

</body>
</html>
