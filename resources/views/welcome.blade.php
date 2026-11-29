<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LumiLang</title>
    
    <link rel="icon" href="{{ asset('img/LogoSinFondo.png') }}" type="image/png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <!-- 1. Librerías CSS de CodeMirror para el editor bonito -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/monokai.min.css">

    <style>
        /* Estilos para el nuevo editor */
        .CodeMirror {
            height: 400px;
            border-radius: 5px;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        /* Esta es la clase que pinta el renglón de rojo */
        .linea-error {
            background-color: rgba(255, 0, 0, 0.3) !important;
        }
    </style>
</head>
<body class="bg-light">

<header class="bg-primary p-2 shadow-sm position-relative d-flex justify-content-center align-items-center gap-3">
    <img src="{{ asset('img/LetrasSinFondo.png') }}" alt="Texto LumiLang" style="height: 45px;">
    <img src="{{ asset('img/LogoSinFondo.png') }}" alt="Logo LumiLang" style="height: 60px;">

    <a href="{{ route('manual') }}" target="_blank" class="btn btn-outline-light btn-sm position-absolute end-0 me-4">
        Manual de Usuario
    </a>
</header>

<section class="mt-4">
    <div class="row ms-4 me-4">
        <!-- Columna del Editor -->
        <div class="col-6 mt-2">
            <form method="post" action="{{route('compilar')}}">
                @csrf
                <div>
                    <!-- El textarea sigue aquí, pero CodeMirror lo ocultará y lo usará de base -->
                    <textarea name="txtCodigo" id="txtCodigo">{{$codigo}}</textarea>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-secondary px-4 shadow-sm">Compilar Código</button>
                </div>
            </form>
        </div>

        <!-- Columna de Resultados -->
        <div class="col-6 mt-2">
            <div class="overflow-auto shadow-sm" style="height:400px; border-radius:5px;"> 
                <table class="table table-bordered table-striped m-0">
                    <thead class="table-dark">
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
                                <td>
                                    <!-- Un pequeño badge para que se vea más pro si es Reservada o Error -->
                                    <span class="badge {{ $item['Tipo'] == 'No identificado' ? 'bg-danger' : 'bg-success' }}">
                                        {{ $item['Tipo'] }}
                                    </span>
                                </td>
                                <td>{{ $item['Linea'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Caja de Errores -->
            @if($errores != "")
            <div class="mt-3 alert alert-danger shadow-sm border-0">
                <h6 class="fw-bold"><i class="bi bi-exclamation-triangle"></i> Se encontraron errores de sintaxis:</h6>
                <div class="overflow-auto" style="max-height:150px; font-family: monospace; font-size: 0.9em;"> 
                    {!! $errores !!}
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- 2. Scripts de CodeMirror -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<script>
    // Convertimos tu viejo textarea en un editor pro
    var editor = CodeMirror.fromTextArea(document.getElementById("txtCodigo"), {
        lineNumbers: true,      // ¡Aquí se activan los números de renglón!
        theme: "monokai",       // Le puse tema oscuro, se ve muy bien
        mode: "javascript"      // Usamos esto temporalmente para que le dé algo de color al texto
    });

    // 3. Lógica para pintar de rojo las líneas con errores
    // Recibimos el arreglo de PHP usando json
    // 1. Metemos la variable de Laravel entre comillas para que VS Code no llore
    var datosCrudos = '{!! json_encode($lineasError ?? []) !!}';
    
    // 2. Lo convertimos a un arreglo real de JavaScript
    var lineasConError = JSON.parse(datosCrudos);
    
    lineasConError.forEach(function(linea) {
        // CodeMirror cuenta los renglones desde el 0, por eso le restamos 1
        editor.addLineClass(linea - 1, 'background', 'linea-error');
    });
</script>
</body>
</html>