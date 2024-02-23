@extends('layouts.plantilla')



@section('titulo','INICIATIVAS AMBIENTALES')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_his.png') }}" alt="Historia bucarelia">
    
    </div>
</div>


<div class="conten_ambientales">
    <div class="conten_inf">
        <div class="icon_amb">
            <img src="{{ asset('storage/img/agua.png') }}" alt="">
        </div>
        <div class="conten_inf_amb">
            <h2>Gestion del Agua</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellendus, dolore mollitia veritatis
                 sint laboriosam assumenda?
                 Enim id commodi doloremque vitae necessitatibus dolor animi, et, ipsum maiores unde in reiciendis
                  fugiat. Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio, quasi. Possimus eveniet ipsa,
                   ducimus voluptatum odit tenetur doloribus amet dolore placeat eligendi perspiciatis provident, eaque
                    laboriosam voluptatibus mollitia vel saepe!
                    
                </p>
        </div>
    </div>
    <div class="conten_inf">
        <div class="icon_amb">
            <img src="{{ asset('storage/img/residuos.png') }}" alt="">
        </div>
        <div class="conten_inf_amb">
            <h2>Gestion de residuos solidos</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellendus, dolore mollitia veritatis
                 sint laboriosam assumenda?
                 Enim id commodi doloremque vitae necessitatibus dolor animi, et, ipsum maiores unde in reiciendis
                  fugiat.</p>
        </div>
    </div>
    <div class="conten_inf">
        <div class="icon_amb">
            <img src="{{ asset('storage/img/biodiversidad.png') }}" alt="">
        </div>
        <div class="conten_inf_amb">
            <h2>Gestion de la biodiversidad</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellendus, dolore mollitia veritatis
                 sint laboriosam assumenda?
                 Enim id commodi doloremque vitae necessitatibus dolor animi, et, ipsum maiores unde in reiciendis
                  fugiat.</p>
        </div>
    </div>
</div>



@endsection