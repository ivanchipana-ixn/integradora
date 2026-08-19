<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Librería El Lápiz')</title>

    <link rel="stylesheet" href="{{ asset('css/libreria.css') }}">

</head>

<body>

    <header class="encabezado">

        <h1>
            Librería El Lápiz
        </h1>

        <h2>Creado por: Ivan Carlos Chipana Ramos</h2>
        <p>Una librería es un espacio dedicado a la venta y distribución de libros de diferentes géneros y áreas de conocimiento. 
            Ofrece una amplia variedad de títulos para niños, jóvenes y adultos, incluyendo literatura, educación, ciencia, novelas 
            y material académico. Su objetivo es brindar a los lectores un lugar agradable donde puedan encontrar libros de calidad, 
            descubrir nuevas historias y ampliar sus conocimientos.</p>
            
    </header>


    <main class="contenedor">

        @yield('content')

    </main>


    <footer class="footer">

        <p>
            Integradora - Ivan Carlos Chipana Ramos - 18 de agosto de 2026
        </p>

    </footer>

</body>

</html>