<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pinko</title>
    <link rel="icon" href="{{ asset('imgs/logo.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="header-title">
        <h1>Editar Expediente de {{ $pinko->nombre }}</h1>
        <img src="{{ asset('imgs/logo.jpg') }}" alt="Logo" class="logo-header">
    </div>
    
    <form action="/pinkos/{{ $pinko->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nombre del Pinko:</label>
        <input type="text" name="nombre" value="{{ $pinko->nombre }}" required>

        <label>Foto de Evidencia Actual:</label>
        @if($pinko->imagen)
            <img src="{{ asset('storage/' . $pinko->imagen) }}" alt="Foto" style="width: 100px; border-radius: 5px; margin-bottom: 10px;">
        @else
            <p style="color: #aaa; font-size: 0.9em; margin: 0 0 10px 0;">Sin foto registrada.</p>
        @endif
        
        <label>Actualizar Foto (Opcional):</label>
        <input type="file" name="imagen" accept="image/*">

        <label>Nivel de Agresividad:</label>
        <select name="nivel_de_agresividad" required>
            <option value="Bajo" {{ $pinko->nivel_de_agresividad == 'Bajo' ? 'selected' : '' }}>Bajo</option>
            <option value="Medio" {{ $pinko->nivel_de_agresividad == 'Medio' ? 'selected' : '' }}>Medio</option>
            <option value="Alto" {{ $pinko->nivel_de_agresividad == 'Alto' ? 'selected' : '' }}>Alto</option>
            <option value="Peligro Extremo" {{ $pinko->nivel_de_agresividad == 'Peligro Extremo' ? 'selected' : '' }}>Peligro Extremo</option>
        </select>

        <label>Dueño Responsable:</label>
        <select name="dueno_id" required>
            @foreach($duenos as $dueno)
                <option value="{{ $dueno->id }}" {{ $pinko->dueno_id == $dueno->id ? 'selected' : '' }}>{{ $dueno->nombre }}</option>
            @endforeach
        </select>
        <a href="/duenos/create" class="enlace-secundario">+ Agregar dueño nuevo a la base de datos</a>

        <label>Actualizar Delitos (Ctrl para múltiples):</label>
        <select name="delitos[]" multiple required>
            @foreach($delitos as $delito)
                <option value="{{ $delito->id }}" {{ $pinko->delitos->contains($delito->id) ? 'selected' : '' }}>
                    {{ $delito->nombre }}
                </option>
            @endforeach
        </select>
        <a href="/delitos/create" class="enlace-secundario">+ Agregar nuevo delito al catálogo</a>
        <br>
        <button type="submit">Actualizar Pinko</button>
    </form>
    
    <br>
    <a href="/pinkos">Cancelar y Volver</a>
</body>
</html>