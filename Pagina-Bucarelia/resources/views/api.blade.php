@
@extends('layouts.plantilla')


@section('titulo','api facebook')

@section('ContainerGlobal')

<h1>api facebook</h1>

<div class="container">

    <form method="post" action="{{ route('token_fb') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <input type="text" name="token_fb">

        <button type="submit">enviar datos</button>

    </form>

</div>

@endsection
