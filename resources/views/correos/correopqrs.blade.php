<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Gestionamos tus PQRS por medio de nuestros correos, bucarelia piensa en ti">
   <style>
    .container{
      max-width: 90%;
      max-height: 90%;
    background-color: #005200;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 20px;
    color: white;
    border: solid 2px #fbe13a;
    border-radius: 10%;
    text-align: start;
    padding-left: 20%;
    padding-right: 20%;
    padding-bottom: 20px;
  }
  span{
    text-align: justify;
    color: rgb(246, 253, 196);
  }
  strong,h1{
    color: white;
  }


   </style>

</head>
<body>
  <div class="container">
     <h1>Radicado: {{$numero_radicado}}</h1>
    <H1>Tipo De PQRS</H1>
    @if ($data['peticion'] == 'Petición')
    <span><strong>Tipo: </strong> {{$data['peticion']}}</span> <br>

    @elseif($data['quejareclamo'] == 'Queja reclamo')
    <span><strong>Tipo: </strong>{{$data['quejareclamo']}}</span> <br>

    @elseif ($data['sugerencia'] == 'Sugerencia')
    <span><strong>Tipo: </strong> {{$data['sugerencia']}}</span> <br>

    @elseif ($data['reconocimiento'] == 'Reconocimiento')
    <span><strong>Tipo: </strong> {{$data['reconocimiento']}}</span> <br>
    @endif

    <br>
    <br>



    @if ($data['anonimo'] == 'Anónimo')
    <span> <strong>¿La PQRS es anónima?:</strong> {{$data['anonimo']}}</span> <br>

    @else
    <span><strong>La PQRS no es anónima:</strong> Normal</span> <br>
    <span> <strong>Nombre:</strong> {{$data['nombre']}}</span> <br>
    @endif
    <br>
    <br>
    @if ($data['empleados'] == 'Empleado')
    <span><strong>Soy:</strong> {{$data['empleados']}}</span> <br>

    @elseif($data['contratista'] == 'Contratista')
    <span><strong>Soy:</strong> {{$data['contratista']}}</span> <br>

    @elseif($data['visitante'] == 'Visitante')
    <span><strong>Soy:</strong> {{$data['visitante']}}</span> <br>

    @elseif($data['comunidad'] == 'Comunidad')
    <span><strong>Soy:</strong> {{$data['comunidad']}}</span> <br>

    @elseif($data['proveedor'] == 'Proveedor')
    <span><strong>Soy:</strong> {{$data['proveedor']}}</span> <br>

    @elseif($data['conductor'] == 'Conductor')
    <span><strong>Soy:</strong> {{$data['conductor']}}</span> <br>

    @elseif(!$data['cual'] == '')
    <span><strong>Soy:</strong> {{$data['cual']}}</span> <br>
    @endif
    <br>
    <br>
    <h1>Medio de respuesta</h1>

    @if($data['recepcion'] == 'Recepción')
    <span><strong>Medio:</strong> {{$data['recepcion']}}</span> <br>
    <span><strong>Dirección:</strong> {{$data['direccion']}}</span> <br>

    @elseif($data['celular_ch'] == 'Celular')
    <span><strong>Medio:</strong> {{$data['celular_ch']}}</span> <br>
    <span>Numero De Celular: {{$data['celular']}}</span> <br>


    @elseif($data['correorespuesta_ch'] == 'Correo')
    <span><strong>Medio:</strong> {{$data['correorespuesta_ch']}}</span> <br>
    <span><strong>Dirección de Correo:</strong> {{$data['correorespuesta']}}</span> <br>
    @endif
    <br>
    <br>
    <span><strong>Descripción pqrs:</strong> {{$data['descripcion']}}</span><br>

    @if ($flag_archivo)
    <p><strong>Archivo Adjunto:</strong></p>
    <p>Nombre: {{ $flag_archivo->getClientOriginalName() }}</p>
    <p>Tamaño: {{ $flag_archivo->getSize() }} bytes</p>
    <p>Tipo: {{ $flag_archivo->getClientMimeType() }}</p>
@endif

  </div>
  </body>
  </html>

