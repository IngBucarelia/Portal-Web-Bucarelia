@extends('layouts.plantilla')



@section('meta_description', 'Administración de Usuarios')

@section('titulo', 'Administrar Usuarios')



@section('ContainerGlobal')



<div class="container py-4" style="margin-top:115px; background-color:rgba(250, 235, 215, 0.692); padding:20px; border-radius:30px;">

    <h2 style="text-align: center; 

    font-family: Arial Black; 

    font-weight: bold; 

    font-size: 40px; 

    color: #194509; 

    ">Administrar Usuarios</h2><br><br>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <a href="{{ route('register') }}" class="btn btn-success">Crear Nuevo Usuario</a> <a href="{{ route('usuarios.irinhabilitar') }}" class="btn btn-success"  style="background-color: rgb(103, 135, 105)">Inhabilitar Usuario</a>



       



       

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">

       

    </div>



    @if(session('success'))

        <div class="alert alert-success">{{ session('success') }}</div>

    @endif

    <input type="text" id="busqueda" class="form-control mb-3" placeholder="Buscar usuario...">



    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Nombre</th>

                <th>Email</th>

                <th>Área</th>

                <th>Admin</th>

                <th>Estado</th>

                <th>Acciones</th>

            </tr>

        </thead>

        <tbody id="contenido-tabla">

            @forelse($usuarios as $usuario)

            <tr>

                <td>{{ $usuario->name }}</td>

                <td>{{ $usuario->email }}</td>

<td>{{ $usuario->rol?->nombre ?? 'No asignado' }}</td>
                <td>{{ $usuario->is_admin ? 'Sí' : 'No' }}</td>

                <td>{{ $usuario->Estado }}</td>

                <td>

                    <a href="{{ route('usuarios.edit', $usuario->id) }}" style="margin-bottom: 10px; background-color: rgb(103, 135, 105)" class="btn btn-primary btn-sm">Editar</a><br>



                    

                    <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" onsubmit="return confirm('⚠️ Esta acción eliminará el usuario permanentemente. ¿Deseas continuar?');">

                        @csrf

                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">

                            Eliminar

                        </button>

                    </form>

                    

                   

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6">No se encontraron resultados.</td>

            </tr>

            @endforelse

        </tbody>

    </table>



    <div class="d-flex justify-content-center">

        {{ $usuarios->links() }}

    </div>

</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const input = document.getElementById('busqueda');

        const tabla = document.getElementById('contenido-tabla');

        const paginacion = document.querySelector('.d-flex.justify-content-center');



        input.addEventListener('keyup', function () {

            const filtro = input.value;



            fetch(`{{ route('usuarios.index') }}?search=${filtro}`, {

                headers: {

                    'X-Requested-With': 'XMLHttpRequest'

                }

            })

            .then(response => response.text())

            .then(html => {

                const parser = new DOMParser();

                const doc = parser.parseFromString(html, 'text/html');



                const nuevosFilas = doc.querySelector('#contenido-tabla');

                const nuevaPaginacion = doc.querySelector('.d-flex.justify-content-center');



                if (nuevosFilas && nuevaPaginacion) {

                    tabla.innerHTML = nuevosFilas.innerHTML;

                    paginacion.innerHTML = nuevaPaginacion.innerHTML;

                }

            });

        });

    });

</script>





<style>

    body{

    background-image: url('/storage/img/fondo_intra.jpg') !important;

    background-size: cover;

    background-position: center;

    background-repeat: no-repeat;

    background-attachment: fixed;

  }

    .container {

        max-width: 1200px;

        background: white;

        padding: 20px;

        border-radius: 10px;

        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);

        margin-top: 30px;

        margin-bottom: -30px;

    }

    .btn-agregar, .btn {

        font-weight: bold;

        border-radius: 5px;

    }

    .btn-danger {

        background: #e53935;

    }

    .btn-danger:hover {

        background: #b71c1c;

    }

    .table {

        background: #f1f8e9;

        text-align: center;

        border-radius: 10px;

    }

    .table th {

        background: #66bb6a;

        color: white;

        font-size: 16px;

    }

</style>

@endsection

