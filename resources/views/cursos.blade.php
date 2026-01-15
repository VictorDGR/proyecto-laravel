<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cursos</title>
</head>
<body>

<h3>Lista de cursos</h3>

<ul>
    @foreach ($cursos as $curso)
        <li>{{ $curso }}</li>
    @endforeach
</ul>

</body>
</html>
