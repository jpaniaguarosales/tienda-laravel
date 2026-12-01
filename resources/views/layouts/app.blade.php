<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Tienda del viaje') · Ropa para el viaje</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,560;9..144,650&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body>
    <header class="barra">
        <a class="marca" href="{{ route('tarifas') }}">
            <strong>La tienda del viaje</strong>
            <span>camisetas del viaje de estudios</span>
        </a>
        <nav class="menu">
            <a href="{{ route('tarifas') }}">Inicio</a>
            <a href="{{ route('encargo.crear') }}">Carta</a>

        </nav>
    </header>

    <main class="pagina">
        @yield('contenido')
    </main>

    <footer class="pie">
        <strong>La tienda del viaje</strong> · Balmaseda · Camisetas
    </footer>
</body>

</html>

<!-- /*

Qúe es yield?
es como crear variables -> huecos rellenables
cafeteriaes por defecto
Marca los huecos

*/ -->
