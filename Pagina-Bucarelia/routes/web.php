<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\subprocesosController;
use App\Models\User;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers;
use App\Http\Controllers\InicioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/





Route::controller(InicioController::class)->group(function () {
    Route::get('/', [InicioController::class, 'inicio'])->name('ini');

    // logica para popup de bienvenida
    Route::get('registrar-Bienvenida',[InicioController::class,'registrarBienvenida'])->Middleware(['auth'])->name('registrarBienvenida');
    Route::post('agregar-Bienvenida',[InicioController::class,'agregarBienvenida'])->Middleware(['auth'])->name('agregarBienvenida');
    Route::get('aeliminarTarjeta',[InicioController::class,'eliminar_tarjeta'])->Middleware(['auth'])->name('eliminar_tarjeta');

    //Modulo Nosotros
    Route::get('somos', [InicioController::class, 'quienes_somos'])->name('quienes_somos');
    Route::get('historia', [InicioController::class, 'historia'])->name('his');
    Route::get('equipo',[InicioController::class,'equipo'])->name('equipo');
    Route::get('politicas-corporativas',[InicioController::class,'p_corporativas'])->name('p_corporativas');
    Route::get('verpdf/{nombre}',[InicioController::class,'VerPdf'])->name('verpdf');

    // logica para el administrador de los documentos que se suban a la pagina
    Route::get('Regitrar-documentos/{tipo}',[InicioController::class,'registrarDocumento'])->Middleware(['auth'])->name('registrarDocumento');
    Route::post('agregar-documentos',[InicioController::class,'agregarDocumento'])->Middleware(['auth'])->name('agregarDocumento');
    Route::post('eliminar-documentos',[InicioController::class,'eliminarDocumento'])->Middleware(['auth'])->name('eliminarDocumento');
    Route::get('actualizar-documentos',[InicioController::class,'actualizarDocumento'])->Middleware(['auth'])->name('actualizarDocumento');
    Route::post('actualizado-documentos',[InicioController::class,'actualizadoDocumento'])->Middleware(['auth'])->name('actualizadoDocumento');
   //fin

   //logic para la vista formatos a descargar
   Route::get('descargar-documentos/{id}',[InicioController::class,'descargar_formato'])->Middleware(['auth'])->name('descargar_formato');
   Route::get('eliminar-documentos/{id}',[InicioController::class,'eliminar_formato'])->Middleware(['auth'])->name('eliminar_formato');


    // Modulo Sostenibilidad
    Route::get('iniciativas-ambientales',[InicioController::class,'ini_ambientales'])->name('ini-amb');
    Route::get('estructuraorganizacional', [InicioController::class, 'estructuraorganizacional'])->name('org');
    Route::get('contactanos', [InicioController::class, 'contactanos']);
    // noticias
    Route::get('noticias', [InicioController::class,'noticias'])->name('noticias');

});

Route::controller(subprocesosController::class)->group(function () {
    // rutas de productos
   route::get('aceite-grudo', [subprocesosController::class,'aceiteGrudo'])->name('aceitegrudo');
   route::get('aceite-palmiste', [subprocesosController::class,'aceitePalmiste'])->name('aceitepalmiste');
   route::get('torta-palmiste', [subprocesosController::class,'tortaPalmiste'])->name('torta');
   route::get('cascarilla', [subprocesosController::class,'cascarilla'])->name('cascarilla');
   route::get('racimo', [subprocesosController::class,'racimo'])->name('racimo');
   //fin rutas productos

    // rutas de PQRS
    route::get('formulario-pgrs', [subprocesosController::class,'formPqrs'])->name('formpqrs');
    route::get('atencion-a-clientes', [subprocesosController::class,'atencionClientes'])->name('atencionCliente');
    route::get('gestion-pgrs', [subprocesosController::class,'gestionPqrs'])->name('gestionPqrs');
    Route::post('datos-enviados',[subprocesosController::class,'datapqrs'])->name('datapqrs');
    //fin rutas PQRS

    //rutas contactanos
    Route::get('formulario-contacto', [subprocesosController::class,'formContacto'])->name('formContacto');
    Route::get('trabaje-con-nosotros', [subprocesosController::class,'trabajeConNosotros'])->name('trabajeConNosotros');
    Route::get('documentos-publicos',[subprocesosController::class,'docPublicos'])->name('docPublicos');
    Route::post('datos-registrados',[subprocesosController::class,'datosContacto'])->name('datosContacto');

    //rutas colaboradores
    Route::get('/agronomico',[subprocesosController::class,'agronomico'])->middleware(['auth', 'verified'])->name('agronomico');
    Route::get('consulta-de-documentos', [subprocesosController::class,'consultaDoc'])->middleware('auth')->name('consultaDoc');
    Route::get('registrar-vacante', [subprocesosController::class,'registrar_vacante'])->middleware(['auth', 'verified'])->name('registrar_vacante');
    Route::post('agregar-vacante', [subprocesosController::class,'vacante'])->middleware(['auth', 'verified'])->name('vacante');
    Route::get('actualizar/{id}', [subprocesosController::class,'actualizar_vacante'])->middleware(['auth', 'verified'])->name('actualizar_vacante');
    Route::post('actualizar-datos/{id}', [subprocesosController::class,'actualiza_datos_vacante'])->middleware(['auth', 'verified'])->name('actualiza_datos_vacante');
    Route::post('eliminar/{id}', [subprocesosController::class,'eliminar_vacante'])->middleware(['auth', 'verified'])->name('eliminar_vacante');

    // rutas para consumo de facebook
Route::get('multimedia',[subprocesosController::class,'multimedia'])->name('multimedia');
Route::get('/auth/redirect',[subprocesosController::class,'redireccion'])->name('redireccion');
Route::get('/auth/callback', [subprocesosController::class,'callbackfacebook'])->name('callbackfacebook');
Route::get('/datos', [subprocesosController::class,'datos_face'])->name('datos_face');
Route::patch('/facebook-token', [subprocesosController::class, 'token_fb'])->name('token_fb');


/* la validacion de ValidaRol es para verificar que rol tiene el usuario y dependiendo del rol se pueda
habilitar las vistas, por el momento ya esta implementada la logia hay que implenetarla en la vista de registro para que se activen mas roles o
modificar la logica del modelo user para que en vez de validar el rol de si es admin o no valide por area, cualquera de las dos, eso depende del
requerimineto de agronómico.
*/
// rutas para gestionar noticas
Route::get('registrar-noticia',[subprocesosController::class,'registrar_noticia'])->middleware(['auth', 'verified','VerificarRol:1'])->name('registrar_noticia');
Route::post('crear-noticia',[subprocesosController::class,'crear_noticia'])->middleware(['auth', 'verified'])->name('crear_noticia');
Route::get('detalle-noticia/{id}',[subprocesosController::class,'detalle_noticia'])->name('detalle_noticia');
Route::get('eliminar-noticia/{id}',[subprocesosController::class,'eliminar_noticia'])->middleware(['auth', 'verified'])->name('eliminar_noticia');
Route::get('actualizar-noticia/{id}',[subprocesosController::class,'actualizar_noticia'])->middleware(['auth', 'verified'])->name('actualizar_noticia');
Route::post('actualizado-noticia/{id}',[subprocesosController::class,'actualizado_noticia'])->middleware(['auth', 'verified'])->name('actualizado_noticia');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile-inhabilitar', [ProfileController::class, 'inhabilitar_user'])->name('inhabilitar');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

