<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Dueño</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <h1>Registrar Nuevo Dueño</h1>
    <form action="/duenos" method="POST">
        @csrf
        <label>Nombre del Dueño:</label>
        <input type="text" name="nombre" required>
        <button type="submit">Guardar Dueño</button>
    </form>
    <br>
    <a href="/pinkos/create">Cancelar</a>
</body>
</html>