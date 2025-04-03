@extends('layouts.plantilla')

@section('meta_description', 'Podremos descargar todos los formatos de nuestra empresa bucarelia')

@section('titulo', 'Bucarelia-formatos-a-descargar')

@section('ContainerGlobal')


@include('components.barra-de-contacto')
@inject('user', 'App\Models\User')
<style>
    body {
        background-color: #e8f5e9; /* Fondo verde claro */
        font-family: 'Arial', sans-serif;
    }

    .container {
        max-width: 1200px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 130px;
        margin-bottom: 30px
    }

    h2 {
        color: #2e7d32; /* Verde oscuro */
        text-align: center;
        font-weight: bold;
    }

    .btn-agregar {
        background: #66bb6a; /* Verde más claro */
        color: white;
        font-weight: bold;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .btn-agregar:hover {
        background: #388e3c; /* Verde más fuerte */
    }

    .table {
        background: #f1f8e9; /* Fondo de la tabla */
        text-align: center;
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: #66bb6a;
        color: white;
        font-size: 16px;
    }

    .table td {
        vertical-align: middle;
    }

    .img-thumbnail, .video-thumbnail {
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .btn-danger {
        background: #e53935;
        border: none;
        font-weight: bold;
    }

    .btn-danger:hover {
        background: #b71c1c;
    }

    .text-muted {
        font-size: 16px;
        font-weight: bold;
    }
</style>
<div class="container"> 
    <div class="table-responsive" style="margin-top: -80px">
        <h1 id="titulo_vacantes" style="text-align: center; 
        font-family: Arial Black; 
        font-weight: bold; 
        font-size: 60px; 
        color: #194509; 
        text-shadow: -1px 0 #e1f909, 0 1px #e4c813, 1px 0 #000, 0 -1px #000; margin-bottom:-100px;margin-top:55px">Formatos para descargar</h1>
        <div class="col">
            <div class="row">
                <!-- Columna para el Select -->
                <div class="col-md-6">
                    <h4 class="mb-2">Buscar Por Carpeta</h4>
                    <select id="carpetas" class="form-select" name="carpeta" required>
                        <option value="0" selected disabled>Selecciona una carpeta</option>
                        @php
                            $carpetas = [];
                        @endphp
                        @foreach ($doc as $documento)
                            @if (!in_array($documento->carpeta, $carpetas))
                                <option value="{{ $documento->carpeta }}">{{ $documento->carpeta }}</option>
                                @php
                                    $carpetas[] = $documento->carpeta;
                                @endphp
                            @endif
                        @endforeach
                    </select>
                </div>
        
                <!-- Columna para el Input -->
                <div class="col-md-6">
                    <h4 class="mb-2">Buscar por Palabra Clave</h4>
                    <input type="text" id="buscador" class="form-control" placeholder="Buscar por palabra clave...">
                </div>
            </div>
        </div>
        
        <table class="table" id="table">
            <thead class="thead">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nombre del Documento</th>
                    <th scope="col">Descargar</th>
                    @if (Auth::user()->is_admin)
                    <th scope="col">Eliminar Documento</th>
                    <th scope="col">Actualizar Documento</th>
                    <th scope="col">Detalle Descarga</th>
                    @endif
                </tr>
            </thead>
            <tbody id="tbody-documentos">
                @foreach ($doc as $do)
              
                <tr id="documento-{{ $do->id }}">
                    <th scope="row">{{ $do->id }}</th>
                    <td>{{ $do->titulo }}</td>
                    <td>
                        <form action="{{ route('descargar_formato', $do->id) }}" method="get">
                            @csrf
                            <button class="btn btn-primary" type="submit">Descargar</button>
                        </form>
                    </td>
                    @if (Auth::user()->is_admin)
                    <td>
                        <button class="btn btn-danger delete-button" data-id="{{ $do->id }}">Eliminar</button>
                    </td>
                     <td>
                        <button class="btn btn-info actualizar-button" data-id="{{ $do->id }}">Actualizar</button>
                    </td>
                    <td>
                        <button class="btn btn-info detalle-button" data-id="{{ $do->id }}">Detalle Descargas</button>
                    </td>
                    @endif
                </tr>
                
                @endforeach
            </tbody>
        </table>
<div id="paginado-principal" class="mt-3">
    <!-- Aquí se añadirán los botones de paginación dinámicamente -->
</div>

{{-- Modal de actualizar documentos --}}

<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateModalLabel">Actualizar Documento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="docId" name="id">
            <div class="mb-3">
              <label for="titulo" class="form-label">Título</label>
              <input type="text" class="form-control" id="titulo" name="titulo" required>
            </div>
            <div class="mb-3">
              <label for="area" class="form-label">Área</label>
              <input type="text" class="form-control" id="area" name="area" required>
            </div>
            <div class="mb-3">
              <label for="carpeta" class="form-label">Carpeta</label>
              <input type="text" class="form-control" id="carpeta" name="carpeta" required>
            </div>
            <div class="mb-3">
                <label for="nombre_doc" class="form-label">Documento</label>
                <input type="text" class="form-control" id="nombre_doc" name="nombre_doc" required>
              </div>
            <div class="mb-3">
              <label for="nuevo_documento" class="form-label">Documento</label>
              <input type="file" class="form-control" id="nuevo_documento" name="nuevo_documento">
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
          </form>
        </div>
      </div>
    </div>
  </div>



{{-- fin modal actualizar --}}


        <!-- Modal detalle descarga-->
<div class="modal fade" id="popup_detalle" tabindex="-1" aria-labelledby="popupDetalleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="popupDetalleLabel">Detalles de Usuarios</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Usuario de la descarga</th>
                            <th>Fecha y Hora</th>
                        </tr>
                    </thead>
                    <tbody id="detalleUsuariosBody">
                        <!-- Aquí se añadirán las filas dinámicamente -->
                    </tbody>
                </table>
                <div id="paginacion" class="mt-3">
                    <!-- Aquí se añadirán los botones de paginación dinámicamente -->
                </div>
            </div>
        </div>
    </div>
</div>

        <!--fin Modal -->

        <!-- tabla Circular-->
        <br>
        <br>
        @include('components.componente-circulares',['circular'=>$circulares])

        <!--fintabla circular-->

        @if(session()->has('alerta'))
        <script>
            alert('{{ session('alerta') }}');
        </script>
        @endif
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {

        var baseUrl = "{{ url('/') }}";
        var isAdmin = "{{ Auth::user()->is_admin }}";


        $(document).on('click', '.delete-button', function(e) {
            e.preventDefault();

            var id = $(this).data('id');
            var url = baseUrl + '/eliminar-documentos/' + id;

            if (confirm('¿Estás seguro de que deseas eliminar este documento?')) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('Respuesta AJAX:', response);
                        if (response.success) {

                            $('#documento-' + id).remove();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        console.error('Error en la solicitud AJAX:', xhr);
                        alert('Ha ocurrido un error. Inténtalo de nuevo.');
                    }
                });
            }
        });


           $(document).on('click', '.detalle-button', function() {
        console.log('Detalle botón clickeado'); // Para verificar si el evento click se dispara
        var documentoId = $(this).data('id');
        cargarDetalles(documentoId, 1); // Cargar la primera página al abrir el modal
    });

    // Delegación de eventos para el botón de eliminar
    $(document).on('click', '.delete-button', function() {
        var documentoId = $(this).data('id');
        if (confirm('¿Estás seguro de que deseas eliminar este documento?')) {
            $.ajax({
                url: baseUrl + '/eliminar-documento/' + documentoId,
                type: 'DELETE',
                success: function(response) {
                    // Eliminar la fila correspondiente de la tabla
                    $('#documento-' + documentoId).remove();
                    alert('Documento eliminado exitosamente.');
                },
                error: function(xhr, status, error) {
                    console.error('Error al eliminar el documento:', status, error);
                }
            });
        }
    });

    function cargarDetalles(documentoId, page) {
        $.ajax({
            url: '/obtener-detalles/' + documentoId + '?page=' + page,
            method: 'GET',
            success: function(data) {
                console.log(data); // Para verificar los datos recibidos
                var detalleUsuariosBody = $('#detalleUsuariosBody');
                detalleUsuariosBody.empty(); // Limpiar tabla antes de llenar

                if (Array.isArray(data.data)) {
                    data.data.forEach(function(usuario, index) {
                        var row = `
                            <tr>
                                <td>${usuario.usuario}</td>
                                <td>${usuario.fecha_hora}</td>
                            </tr>
                        `;
                        detalleUsuariosBody.append(row);
                    });
                } else {
                    console.error('La respuesta no es un arreglo:', data);
                }

                // Actualiza los controles de paginación
                actualizarPaginacion(data, documentoId);

                var modal = new bootstrap.Modal(document.getElementById('popup_detalle'));
                modal.show();
            },
            error: function(xhr, status, error) {
                console.error('Error al obtener los datos de los usuarios:', error);
                console.error('Respuesta del servidor:', xhr.responseText);
            }
        });
    }

    function actualizarPaginacion(data, documentoId) {
        var paginacion = $('#paginacion');
        paginacion.empty(); // Limpia paginación antes de llenar

        if (data.total > 10) {
            for (var i = 1; i <= data.last_page; i++) {
                var pageButton = $('<button>')
                    .text(i)
                    .addClass('btn btn-secondary btn-sm mx-1')
                    .attr('data-page', i);

                if (i === data.current_page) {
                    pageButton.addClass('active');
                }

                pageButton.on('click', function() {
                    var page = $(this).data('page');
                    cargarDetalles(documentoId, page);
                });

                paginacion.append(pageButton);
            }
        }
    }

    // Evento para limpiar el fondo oscuro
    $('#popup_detalle').on('hidden.bs.modal', function () {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });

$('#carpetas').change(function() {
    cargarDocumentos(1); // Cargar la primera página al cambiar la carpeta
});

function cargarDocumentos(page) {
    var carpetaNombre = $('#carpetas').find('option:selected').text();
    var carpetaId = $('#carpetas').val();

    if (carpetaId) {
        $.ajax({
            url: baseUrl + '/get-datos',
            type: 'GET',
            dataType: 'json',
            data: {
                carpeta_nombre: carpetaNombre,
                page: page
            },
            success: function(data) {
                var tbody = $('#tbody-documentos');
                tbody.empty(); // Vacia las filas anteriores

                $.each(data.data, function(key, value) {
                    var row = '<tr id="documento-' + value.id + '">';
                    row += '<th scope="row">' + value.id + '</th>';
                    row += '<td>' + value.titulo + '</td>';
                    row += '<td><form action="' + baseUrl + '/descargar-documentos/' + value.id + '" method="get">@csrf<button class="btn btn-primary" type="submit">Descargar</button></form></td>';
                    
                    // se puso el 1 debido a que si dejaba la variable sola aun asi se mostraban los botones, se debe analisar porque
                    if (isAdmin != 0) {
                        row += '<td><button class="btn btn-danger delete-button" data-id="' + value.id + '">Eliminar</button></td>';
                        row += '<td><button class="btn btn-info actualizar-button" data-id="' + value.id + '">Actualizar</button></td>';
                        row += '<td><button class="btn btn-info detalle-button" data-id="' + value.id + '">Detalle Descargas</button></td>';
                          
                    }

                    row += '</tr>';
                    tbody.append(row);
                });

                // Actualiza los controles de paginación
                actualizarPaginacion(data);
            },
            error: function(xhr, status, error) {
                console.error('Error en la petición AJAX:', status, error);
            }
        });
    } 
}

function actualizarPaginacion(data) {
    var paginacion = $('#paginado-principal');
    paginacion.empty(); // Limpia paginación antes de llenar

    if (data.total > 5) { // Suponiendo que la paginación es de 5 elementos por página
        for (var i = 1; i <= data.last_page; i++) {
            var pageButton = $('<button>')
                .text(i)
                .addClass('btn btn-secondary btn-sm mx-1')
                .attr('data-page', i);

            if (i === data.current_page) {
                pageButton.addClass('active');
            }

            pageButton.on('click', function() {
                var page = $(this).data('page');
                cargarDocumentos(page);
            });

            paginacion.append(pageButton);
        }
    }
}

// logica actualizar documentos
$(document).on('click', '.actualizar-button', function() {
    var docId = $(this).data('id');
    $.ajax({
        url: '/actualizar-documento/' + docId,
        type: 'GET',
        success: function(response) {
            $('#docId').val(response.id);
            $('#titulo').val(response.titulo);
            $('#area').val(response.area_del_documento);
            $('#carpeta').val(response.carpeta);
            $('#nombre_doc').val(response.nombre_doc);
            $('#updateModal').modal('show');
        },
        error: function(xhr) {
            console.error('Error al obtener los datos del documento:', xhr);
            alert('Ha ocurrido un error al cargar los datos del documento.');
        }
    });
});

$('#updateForm').submit(function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
        url: '/datos-documento',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            if (response.success) {
                alert('Documento actualizado correctamente.');

                // Actualizar la fila correspondiente en la tabla
                var doc = response.doc; // Datos actualizados del documento
                var docId = doc.id;
                var row = $('#documento-' + docId);

                row.find('td:nth-child(2)').text(doc.titulo);
                $('#updateForm')[0].reset();
                // Cerrar el modal
                $('#updateModal').modal('hide');
            } else {
                alert('Error al actualizar el documento.');
            }
        },
        error: function(xhr) {
            console.error('Error al actualizar el documento:', xhr);
            alert('Ha ocurrido un error al actualizar el documento.');
        }
    });
});

// fin logica actualizar documentos


        $('.update-circular-button').on('click', function() {
        var circularId = $(this).data('id');

        $.ajax({
            url: '/circular/' + circularId,
            method: 'GET',
            success: function(data) {
               
                $('#circularId').val(data.id);
                $('#tema').val(data.tema);
                $('#nombre_documento').val(data.nombre_doc);
                $('#updatecircularForm').attr('action', '/circular/' + circularId);
                $('#update-circular-Modal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error al obtener los datos de la circular:', error);
            }
        });
    });

     $('.delete-circular-button').on('click', function() {
        var id = $(this).data('id');
        var url = '/circular/' + id;

        if (confirm('¿Estás seguro de que deseas eliminar este documento?')) {
            $.ajax({
                url: url,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content') // Obtener el token CSRF
                },
                success: function(response) {
                    if (response.success) {
                        // Eliminar la fila de la tabla
                        $('#documento-' + id).remove();
                        alert('Documento eliminado correctamente.');
                    } else {
                        alert('Error al eliminar el documento.');
                    }
                },
                error: function(xhr) {
                    console.error('Error al eliminar el documento:', xhr);
                    alert('Ha ocurrido un error al eliminar el documento.');
                }
            });
        }
    });

    $(document).ready(function () {
    $("#buscador").on("keyup", function () {
        var valor = $(this).val().toLowerCase();
        $("#tbody-documentos tr").filter(function () {
            $(this).toggle($(this).find("td:first").text().toLowerCase().indexOf(valor) > -1);
        });
    });
});
});
</script>

@endsection
