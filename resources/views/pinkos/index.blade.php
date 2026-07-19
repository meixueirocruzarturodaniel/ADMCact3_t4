<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Justicia Criminal Felina</title>
    <link rel="icon" href="{{ asset('imgs/logo.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
   
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="header-title">
        <h1>Listado de Pinkos Criminales</h1>
        <img src="{{ asset('imgs/logo.jpg') }}" alt="Logo" class="logo-header">
    </div>
    
    <a href="/pinkos/create">Registrar Nuevo Pinko</a>
    <hr>

    <ul class="lista-pinkos">
        @foreach ($pinkos as $pinko)
            <li>
                <div class="info-pinko">
                    <strong>{{ $pinko->nombre }}</strong> (Agresividad: {{ $pinko->nivel_de_agresividad }})
                    <br>
                    Dueño responsable: {{ $pinko->dueno->nombre }}
                    <br>
                    Delitos cometidos: 
                    @foreach($pinko->delitos as $delito)
                        {{ $delito->nombre }} ({{ $delito->gravedad }}), 
                    @endforeach
                    <br><br>
                    <a href="/pinkos/{{ $pinko->id }}">Ver Detalles</a> | 
                    <a href="/pinkos/{{ $pinko->id }}/edit">Editar</a> | 
                    <form action="/pinkos/{{ $pinko->id }}" method="POST" id="form-delete-{{ $pinko->id }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmarEliminacion({{ $pinko->id }})" style="margin-top:0; padding:5px 10px;">Eliminar</button>
                    </form>
                </div>
                
                @if($pinko->imagen)
                    <img src="{{ asset('storage/' . $pinko->imagen) }}" alt="Foto de {{ $pinko->nombre }}" class="img-pinko-lista">
                @else
                    <!-- Espacio en blanco o imagen por defecto si no hay foto -->
                    <div class="img-pinko-lista" style="background-color: #333; display: flex; align-items: center; justify-content: center; font-size: 10px;">Sin foto</div>
                @endif
            </li>
        @endforeach
    </ul>

    <div>
        {{ $pinkos->links() }}
    </div>

    
    <script>
      
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                background: '#212121',
                color: '#fff'
            });
            Toast.fire({
                icon: 'success',
                title: '{{ session("success") }}'
            });
        @endif

     
        function confirmarEliminacion(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡El expediente de este Pinko se borrará para siempre!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#cc0000',
                cancelButtonColor: '#3f3f3f',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#212121',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-' + id).submit();
                }
            })
        }
    </script>
</body>
</html>