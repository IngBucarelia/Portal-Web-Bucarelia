<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Gestionamos tu solicitud por medio de nuestro correo, palmas bucarelia siempre piensa en ti">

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
    }
       
    </style>
</head>
<body>
    <div class="container">

        <h1>Datos de la persona que se quiere contactar</h1>
        <br>
        <span><strong>Nombre:</strong> {{$data['user_name']}}</span> <br>
        <span><strong> Correo</strong> {{$data['correocontacto']}}</span> <br>
        <span><Strong>Celular:</Strong> {{$data['celularcontacto']}}</span> <br>
        <span><Strong>Motivo:</Strong> {{$data['motivo']}}</span> <br>

    </div>
    
</body>
</html>