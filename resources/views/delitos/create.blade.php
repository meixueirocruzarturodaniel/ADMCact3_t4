<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Delito</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <h1>Registrar Nuevo Delito al Catálogo</h1>
    <form action="/delitos" method="POST">
        @csrf
        <label>Descripción del Delito:</label>
        <input type="text" name="nombre" required>
        
        <label>Gravedad:</label>
        <select name="gravedad" required>
            <option value="Leve">Leve</option>
            <option value="Grave">Grave</option>
            <option value="Imperdonable">Imperdonable</option>
        </select>

        <button type="submit">Guardar Delito</button>
    </form>
    <br>
    <a href="/pinkos/create">Cancelar</a>
</body>
</html>