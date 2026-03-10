@extends('layouts.plantilla')

@section('meta_description', 'Pensamos en ti por ello, ya puedes visualizar nuestras noticias mas relevantes relacionadas con bucarelia')
@section('titulo', 'Bucarelia-formulario-de-agregar-noticia')

@section('ContainerGlobal')
@include('components.barra-de-contacto')

<div class="row">
  <div class="formulario_pqrs" style="margin-top: 120px !important">
    @if(session('error'))
      <div class="alert alert-danger">
        {{ session('error') }}
      </div>
    @endif
    
    <form id="forms" action="{{route('crear_noticia')}}" method="post" enctype="multipart/form-data">
      @csrf
      <h1 style="text-align: center; 
      font-family: Arial Black; 
      font-weight: bold; 
      font-size: 40px; 
      color: #195304; 
      text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;"> Crear noticia </h1>
      <fieldset>
        <legend><span class="number"></span>Datos de la noticia</legend>
        <br>
        
       <label for="titulo_noticia">Titulo de la noticia</label>
        <input type="text" id="titulo_noticia" name="titulo_noticia" maxlength="50" value="{{old('titulo_noticia')}}" placeholder="Ingrese el titulo de la noticia">
       
        @error('titulo_noticia')
        <span class="text-danger">{{ $message }}</span>
        @enderror
         <br>
         <br>
         
        <label for="descripcion">Descripci&oacuten breve</label>
        <textarea id="descripcion" name="descripcion" placeholder="Resume brevemente la noticia" rows="3" maxlength="150">{{ old('descripcion') }}</textarea>
       
        @error('descripcion')
        <span class="text-danger">{{ $message }}</span>
        @enderror
      </fieldset>
     
      <div class="mb-3">
        <label>Seleccione im&aacute;genes (M&aacute;ximo 5)</label>
        <input class="form-control" type="file" name="foto_noticia[]" multiple accept="image/*">
        @error('foto_noticia')
        <span class="text-danger">{{ $message }}</span>
        @enderror
        @error('foto_noticia.*')
        <span class="text-danger">{{ $message }}</span>
        @enderror
      </div>

      <label for="text_noticia">Texto de la noticia</label>
      <textarea id="text_noticia" name="text_noticia" rows="10" maxlength="2800" placeholder="Escribe el contenido de la noticia">{{ old('text_noticia') }}</textarea>

      @error('text_noticia')
      <span class="text-danger">{{ $message }}</span>
      @enderror

      <br>
      <br>
      
      <button class="button" type="submit">CREAR NOTICIA</button>
    </form>
  </div>
</div>
<!-- Modal de carga con Bootstrap -->
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <h5 class="mt-3">Procesando tu noticia</h5>
                <p>Por favor espera mientras se guarda la informaci¨®n...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('forms');
    const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
    
    form.addEventListener('submit', function(e) {
        if(form.checkValidity()) {
            loadingModal.show();
            
            // Deshabilitar el bot¨®n
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Procesando...
            `;
        }
    });
    
    @if($errors->any())
        loadingModal.hide();
    @endif
});
</script>
@endsection