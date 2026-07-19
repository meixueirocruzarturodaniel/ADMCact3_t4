<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Pinko</title>
    <link rel="icon" href="{{ asset('imgs/logo.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="header-title">
        <h1>Registrar Nuevo Pinko Criminal</h1>
        <img src="{{ asset('imgs/logo.jpg') }}" alt="Logo" class="logo-header">
    </div>
    
    <form action="/pinkos" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nombre del Pinko:</label>
        <input type="text" name="nombre" required>
        
        <label>Foto de Evidencia (Opcional):</label>
        <input type="file" name="imagen" accept="image/*">

        <label>Nivel de Agresividad:</label>
        <select name="nivel_de_agresividad" required>
            <option value="Bajo">Bajo</option>
            <option value="Medio">Medio</option>
            <option value="Alto">Alto</option>
            <option value="Peligro Extremo">Peligro Extremo</option>
        </select>

        <label>Dueño Responsable:</label>
        <select name="dueno_id" required>
            @foreach($duenos as $dueno)
                <option value="{{ $dueno->id }}">{{ $dueno->nombre }}</option>
            @endforeach
        </select>
        <a href="/duenos/create" class="enlace-secundario">+ Agregar dueño nuevo a la base de datos</a>

        <label>Delitos Cometidos (Ctrl para elegir varios):</label>
        <select name="delitos[]" multiple required>
            @foreach($delitos as $delito)
                <option value="{{ $delito->id }}">{{ $delito->nombre }}</option>
            @endforeach
        </select>
        <a href="/delitos/create" class="enlace-secundario">+ Agregar nuevo delito al catálogo</a>
        <br>
        <button type="submit">Guardar Pinko</button>
    </form>
    
    <br>
    <a href="/pinkos">Cancelar y Volver</a>
</body>
</html>