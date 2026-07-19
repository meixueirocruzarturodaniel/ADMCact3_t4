<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Pinko</title>
    <link rel="icon" href="{{ asset('imgs/logo.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="header-title">
        <h1>Expediente Criminal: {{ $pinko->nombre }}</h1>
        <img src="{{ asset('imgs/logo.jpg') }}" alt="Logo" class="logo-header">
    </div>
    
    <div class="tarjeta-detalle">
        
     
        @if($pinko->imagen)
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="{{ asset('storage/' . $pinko->imagen) }}" alt="Evidencia de {{ $pinko->nombre }}" style="max-width: 250px; border-radius: 8px; border: 2px solid #3f3f3f; box-shadow: 0 4px 8px rgba(0,0,0,0.5);">
            </div>
        @endif

        <p><strong>Nivel de Agresividad:</strong> <span style="color: #cc0000;">{{ $pinko->nivel_de_agresividad }}</span></p>
        <p><strong>Dueño Responsable:</strong> {{ $pinko->dueno->nombre }}</p>
        
        <h3>Historial de Delitos</h3>
        <ul>
            @forelse($pinko->delitos as $delito)
                <li><strong>{{ $delito->nombre }}</strong> (Gravedad: {{ $delito->gravedad }})</li>
            @empty
                <li>Este Pinko tiene un récord limpio (por ahora...).</li>
            @endforelse
        </ul>

        <br><br>
        <a href="/pinkos">« Volver al Listado General</a>
    </div>
</body>
</html>