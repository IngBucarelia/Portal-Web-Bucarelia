<h1 id="titulo_vacantes" class="my-5"  style="margin-bottom: -100px; text-align: center; 
font-family: Arial Black; 
font-weight: bold; font-size: 60px; 
background: #202020; 
-webkit-background-clip: text; 
-moz-background-clip: text; 
background-clip: text; 
color: transparent; 
text-shadow: 0px 3px 3px rgba(255,255,255,0.4),0px -1px 1px rgba(0,0,0,0.3);">Circulares</h1>
        <table class="table" id="table">
            <thead class="thead">
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Tema</th>
                    <th scope="col">Ver Circular</th>
                    @if (Auth::user()->tienePermiso('documentos.manage'))
                    <th scope="col">Actualizar circular</th>
                    <th scope="col">Eliminar circular</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($circulares as $circular)

                <tr>
                    <th scope="row">{{ $circular->fecha }}</th>
                    <td>{{ $circular->tema }}</td>
                    <td>
                        <a href="{{ route('verpdf',$circular->nombre_doc)}}">
                         {{$circular->nombre_doc}}
                        </a>
                    </td>
                    @if (Auth::user()->tienePermiso('documentos.manage'))
                        <td>
                            <button class="btn btn-primary update-circular-button" data-id="{{ $circular->id }}" data-toggle="modal" data-target="#update-circular-Modal">Actualizar</button>
                        </td>
                        <td>
                            <button class="btn btn-danger delete-circular-button" data-id="{{  $circular->id  }}">Eliminar</button>
                        </td>
                    @endif


                </tr>

                @endforeach
            </tbody>
        </table>
<!-- Modal -->
<div class="modal fade" id="update-circular-Modal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Actualizar Circular</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updatecircularForm" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="id" id="circularId">
                    <div class="mb-3">
                        <label for="tema">Tema de la circular</label>
                        <input id="tema" class="form-control" type="text" name="tema">
                    </div>
                    <div class="mb-3">
                        <label for="documento">Documento de la circular</label>
                        <input id="nombre_documento" class="form-control" type="text" name="nombre_documento" disabled>
                        <input id="documento" class="form-control" type="file" name="documento">
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

