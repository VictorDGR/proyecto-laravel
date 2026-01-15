<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #eef0f5;
        }
        header {
            background-color: #4a90e2;
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        main {
            flex: 1; /* Esto empuja el footer al final */
            padding: 20px;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
    </style>
</head>
<body>

<header>
    <h1>TAREA 1,2,3</h1>
</header>

<main>
    @yield('contenido')
</main>

<footer>
    Pagina de pie tarea 1,2,3
</footer>

</body>
</html>
