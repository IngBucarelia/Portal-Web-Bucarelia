@inject('user', 'App\Models\User')
<!--inicio iconos contactanos -->

@if(!Auth::user())
<div class="menu-lateral">
 <div class="opcion">
     <div class="icontelefono">
         <a href="tel:+573228927397">
             <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="telefono">
         </a>
     </div>
     <h2>+57 3228927397</h2>
 </div>
 <div class="opcion">
     <div>
         <a href="https://mail.google.com/mail/?view=cm&to=pqrs@bucarelia.com.co" target="blank">
             <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="gmail">
         </a>
     </div>
     <h2>pqrs@bucarelia.com.co</h2>
 </div>
 <div class="opcion">
     <div class="iconhora">
         <a href="#">
             <img src="{{ asset('storage/img/icon_hora.png') }}" alt="horarios atención">
         </a>
     </div>
     <h2>LV 6am-3pm. S 6am-11am</h2>
 </div>
</div>




<div class="menu">
<input type="checkbox" id="check">
<label for="check" class="boton">CONTACTOS</label>
<div id="opciones">
 <a href="tel:+573228927397">
     <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="telefono">
     <span>+57 3228927397</span>
 </a>
 <a href="mailto:pqrs@bucarelia.com.co" target="blank">
     <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="gmail">
     <span>pqrs@bucarelia.com.co</span>
 </a>
 <a href="#">
     <img src="{{ asset('storage/img/icon_hora.png') }}" alt="horario atencion">
     <span>L-V 8am-5pm S 6am-11am</span>
 </a>
</div>
</div>
<!-- fin iconos contactanos. -->
@endif