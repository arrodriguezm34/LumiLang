<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LumiLang</title>
    
    <!-- Esta línea agrega el logo a la pestaña del navegador -->
    <link rel="icon" href="{{ asset('img/LogoSinFondo.png') }}" type="image/png">
    
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <!-- Recuperamos el bg-primary para el fondo azul y centramos el contenido -->
<header class="bg-primary p-2 shadow-sm d-flex justify-content-center align-items-center gap-3">
    
    <!-- 1. Primero las letras -->
    <img src="{{ asset('img/LetrasSinFondo.png') }}" alt="Texto LumiLang" style="height: 45px;">
    
    <!-- 2. Luego el logo del robot -->
    <img src="{{ asset('img/LogoSinFondo.png') }}" alt="Logo LumiLang" style="height: 60px;">

</header>
        <section>
        <div class="row ms-4 me-4">
            <div class="col-6 mt-2">
                <form method="post" action="{{route('compilar')}}">
                    @csrf
                    <div class="position-relative">
                        <textarea name="txtCodigo" id="txtCodigo" class="form-control" style="height: 400px; background-color:aqua; padding-bottom: 25px;">{{$codigo}}</textarea>
                        
                        <!-- Este es el indicador minimalista flotante -->
                        <span id="indicadorLinea" style="position: absolute; bottom: 8px; right: 20px; font-size: 0.75rem; color: #6c757d; font-family: monospace; pointer-events: none; opacity: 0.8;">Linea actual: 1</span>
                    </div>
                    
                    <div class="text-end mt-2">
                        <button type="submit" class="btn btn-secondary">Compilar</button>
                    </div>
                </form>
            </div>
            <div class="col-6 mt-2">
                <div class="overflow-auto" style="height:550px;"> 
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Token</th>
                                <th>Tipo</th>
                                <th>Linea</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tabla as $item)
                                <tr>
                                    <td>{{ $item['No'] }}</td>
                                    <td>{{ $item['Token'] }}</td>
                                    <td>{{ $item['Tipo'] }}</td>
                                    <td>{{ $item['Linea'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            <div class="mt-2 alert alert-warning">
                <div class="overflow-auto" style="height:200px;"> 
                    {!! $errores !!}
                </div>
            </div>
        </div>
    </section>
   <!-- metodo para ver el numero de linea en el textarea -->
        <script source="js/bootstrap.min.js"></script>
        <script>
            const txtCodigo = document.getElementById('txtCodigo');
            const indicadorLinea = document.getElementById('indicadorLinea');

            function actualizarLinea() {
                // Obtenemos todo el texto desde el inicio hasta donde está parpadeando el cursor
                const textoHastaCursor = txtCodigo.value.substring(0, txtCodigo.selectionStart);
                
                // Contamos cuántos saltos de línea (\n) hay en ese pedazo de texto
                const lineaActual = textoHastaCursor.split('\n').length;
                
                // Actualizamos el número en el indicador
                indicadorLinea.innerText = 'Linea Actual: ' + lineaActual;
            }

            // Escuchamos los eventos para que se actualice al teclear, hacer clic o moverse con las flechas
            txtCodigo.addEventListener('keyup', actualizarLinea);
            txtCodigo.addEventListener('click', actualizarLinea);
            txtCodigo.addEventListener('input', actualizarLinea);
        </script>
</body>
</html>