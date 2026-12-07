<?php

use App\Http\Controllers\AsignacionRolController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BoletinController;
use App\Http\Controllers\BannerSeccionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\subprocesosController;
use App\Models\User;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PowerbiController;
use Illuminate\Http\Request;
//Comienzo ingexneider
use App\Http\Controllers\CarruselController;
use App\Http\Controllers\CumpleanoTrabajadorController;
use App\Http\Controllers\DocumentoDescargaController;
use App\Http\Controllers\ModalController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\DocumentoPublicoController;
use App\Http\Controllers\DocumentoSGCController;
use App\Http\Controllers\UserController;
//rutas nuevas funcionalidades intranet 
//calendario de eventos  
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ProcesoController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ReservaSalaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\SolicitudAjusteController;
use Faker\Guesser\Name;
use App\Http\Controllers\MultimediaController;
use App\Http\Controllers\PostulacionAdminController;
use App\Http\Controllers\PostulacionController;
use App\Http\Controllers\MailSettingController;
use App\Http\Controllers\VacanteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
aca estan todas las rutas del portal web de bucarelia 
*/


Route::controller(InicioController::class)->group(function () {
    // ======================
    // TRABAJE CON NOSOTROS (PÚBLICO)
    // ======================
    Route::get('consultar-postulacion', [PostulacionController::class,'formConsulta'])
        ->name('postulacion.consulta.form');

    Route::post('consultar-postulacion', [PostulacionController::class,'consultar'])
        ->name('postulacion.consulta');
        
    Route::get('trabaja-con-nosotros', [PostulacionController::class,'vacantesPublic'])
        ->name('vacantes.public');

    Route::get('postularse/{id}', [PostulacionController::class,'create'])
        ->name('postular.create');

    Route::post('postularse', [PostulacionController::class,'store'])
        ->name('postular.store');

    Route::get('/', [InicioController::class, 'inicio'])->name('ini');
    // logica para documentos publicos administrables
    Route::middleware('auth')->group(function () {
        Route::get('/documentos', [DocumentoPublicoController::class, 'index'])->name('documentos_publicos.index');
        Route::get('/documentos/create', [DocumentoPublicoController::class, 'create'])->name('documentos_publicos.create');
        Route::post('/documentos/carrusel/store', [DocumentoPublicoController::class, 'store'])->name('documentos_publicos.store');
        Route::get('/documentos/{id}/edit', [DocumentoPublicoController::class, 'edit'])->name('documentos_publicos.edit');
        Route::put('/documentos_publicos/{id}', [DocumentoPublicoController::class, 'update'])->name('documentos_publicos.update');
        Route::delete('/documentos/{id}', [DocumentoPublicoController::class, 'destroy'])->name('documentos_publicos.destroy');
    });
    Route::get('/ver-documentos', [DocumentoPublicoController::class, 'mostrarDocumentos'])->name('documentos');



    //logica para productos administrables
    Route::get('/', [InicioController::class, 'inicio'])->name('ini');
    Route::get('/productoslist', [ProductoController::class, 'productolist'])->name('productos.productoslist');
    Route::resource('productos', ProductoController::class)->middleware('auth');
    Route::get('/producto/{id}', [ProductoController::class, 'detalle'])->name('producto.detalle');

    //logica para el modal 
    Route::get('/modalCreate', [ModalController::class, 'create'])->name('modal.create'); // Para mostrar el formulario
    Route::post('/modalSave', [ModalController::class, 'saveModal'])->name('modal.save'); // Para guardar los datos
    Route::get('/modales', [ModalController::class, 'index'])->name('modal.index');
    Route::get('/modales/create', [ModalController::class, 'create'])->name('modal.create');
    Route::post('/modales', [ModalController::class, 'saveModal'])->name('modal.save');
    Route::get('/modales/{id}/edit', [ModalController::class, 'edit'])->name('modal.edit');
    Route::put('/modales/{id}', [ModalController::class, 'update'])->name('modal.update');
    Route::delete('/modales/{id}', [ModalController::class, 'destroy'])->name('modal.destroy');


    //logica para carousel

    Route::get('/admin/carrusel', [CarruselController::class, 'index'])->name('carrusel.index');
    Route::get('/admin/carrusel/create', [CarruselController::class, 'create'])->name('carrusel.create');
    Route::post('/admin/carrusel/store', [CarruselController::class, 'store'])->name('carrusel.store');
    Route::put('/admin/carrusel/{id}', [CarruselController::class, 'update'])->name('carrusel.update');
    Route::delete('/admin/carrusel/{id}', [CarruselController::class, 'destroy'])->name('carrusel.destroy');

    // L��gica para popup de bienvenida

    Route::get('registrar-Bienvenida', [InicioController::class, 'registrarBienvenida'])->middleware(['auth'])->name('registrarBienvenida');
    Route::post('agregar-Bienvenida', [InicioController::class, 'agregarBienvenida'])->middleware(['auth'])->name('agregarBienvenida');
    Route::get('eliminarTarjeta', [InicioController::class, 'eliminar_tarjeta'])->middleware(['auth'])->name('eliminar_tarjeta');
    Route::get('show-bienvenida', [InicioController::class, 'showBienvenida'])->name('showBienvenida');


    // M��dulo Nosotros
    Route::get('somos', [InicioController::class, 'quienes_somos'])->name('quienes_somos');
    Route::get('historia', [InicioController::class, 'historia'])->name('historia');
    Route::get('equipo', [InicioController::class, 'equipo'])->name('equipo');
    Route::get('politicas-corporativas', [InicioController::class, 'p_corporativas'])->name('p_corporativas');
    Route::get('verpdf/{nombre}', [InicioController::class, 'VerPdf'])->name('verpdf');

    // L��gica para el administrador de los documentos que se suban a la p��gina
    Route::get('Registrar-documentos/{tipo}', [InicioController::class, 'registrarDocumento'])->middleware(['auth'])->name('registrarDocumento');
    Route::post('agregar-documentos', [InicioController::class, 'agregarDocumento'])->middleware(['auth'])->name('agregarDocumento');
    Route::post('eliminar-documentos', [InicioController::class, 'eliminarDocumento'])->middleware(['auth'])->name('eliminarDocumento');
    Route::get('/actualizar-documento/{id}',[InicioController::class,'showDocumentos'])->middleware('auth')->name('showDocumentos');
    Route::post('/datos-documento',[InicioController::class,'updateDocumentos'])->middleware('auth')->name('updateDocumentos');
   // se debe eliminar
    Route::get('actualizar-documentos', [InicioController::class, 'actualizarDocumento'])->middleware(['auth'])->name('actualizarDocumento');
    Route::post('actualizado-documentos', [InicioController::class, 'actualizadoDocumento'])->middleware(['auth'])->name('actualizadoDocumento');

    // L��gica para la vista formatos a descargar
    Route::get('descargar-documentos/{id}', [InicioController::class, 'descargar_formato'])->middleware(['auth'])->name('descargar_formato');
    Route::delete('eliminar-documentos/{id}', [InicioController::class, 'eliminar_formato'])->middleware(['auth'])->name('eliminar_formato');

    // M��dulo Sostenibilidad
    Route::get('iniciativas-ambientales', [InicioController::class, 'ini_ambientales'])->name('ini-amb');
    Route::get('estructuraorganizacional', [InicioController::class, 'estructuraorganizacional'])->name('org');
    Route::get('contactanos', [InicioController::class, 'contactanos']);
    // Noticias
    Route::get('noticias', [InicioController::class, 'noticias'])->name('noticias');


});

Route::controller(subprocesosController::class)->group(function () {
    // Rutas de productos
    Route::get('aceite-grudo', [subprocesosController::class, 'aceiteGrudo'])->name('aceitegrudo');
    Route::get('aceite-palmiste', [subprocesosController::class, 'aceitePalmiste'])->name('aceitepalmiste');
    Route::get('torta-palmiste', [subprocesosController::class, 'tortaPalmiste'])->name('torta');
    Route::get('cascarilla', [subprocesosController::class, 'cascarilla'])->name('cascarilla');
    Route::get('racimo', [subprocesosController::class, 'racimo'])->name('racimo');
    // Fin rutas productos

    // Rutas de PQRS
    Route::get('/pqrs', [subprocesosController::class, 'pqrs'])->name('pqrs');
    Route::get('formulario-pqrs', [subprocesosController::class, 'formPqrs'])->name('formpqrs');
    Route::get('/consultar-pqrs', [subprocesosController::class, 'consultaPqrs'])->name('consultaPqrs');
    Route::get('/respuesta-pqrs', [subprocesosController::class, 'responderPqrs'])->name('responderPqrs');
    Route::post('/datos-respuesta', [subprocesosController::class, 'datosResponder'])->name('datosResponder');
    Route::get('/datos-radicado', [subprocesosController::class, 'datosRadicado'])->name('datosRadicado');
    Route::get('atencion-a-clientes', [subprocesosController::class, 'atencionClientes'])->name('atencionCliente');
    Route::get('gestion-pgrs', [subprocesosController::class, 'gestionPqrs'])->name('gestionPqrs');
    Route::post('datos-enviados', [subprocesosController::class, 'datapqrs'])->name('datapqrs');
    // Fin rutas PQRS

    // Rutas contactanos
    Route::get('formulario-contacto', [subprocesosController::class, 'formContacto'])->name('formContacto');
    Route::get('trabaje-con-nosotros', [subprocesosController::class, 'trabajeConNosotros'])->name('trabajeConNosotros');
    Route::get('documentos-publicos', [subprocesosController::class, 'docPublicos'])->name('docPublicos');
    Route::post('datos-registrados', [subprocesosController::class, 'datosContacto'])->name('datosContacto');

    // Rutas colaboradores
    Route::get('/agronomico', [subprocesosController::class, 'agronomico'])->middleware(['auth', 'verified'])->name('agronomico');
    Route::get('consulta-de-documentos', [subprocesosController::class, 'consultaDoc'])->middleware('auth')->name('consultaDoc');
    Route::get('get-datos',[subprocesosController::class, 'getDatos']);
    Route::get('/obtener-detalles/{documentoId}', [subprocesosController::class, 'obtenerDetallesUsuarios'])
    ->name('obtener.detalles.usuarios')->middleware('auth');
    Route::get('/circular',[subprocesosController::class, 'crear'])->name('circular.crear');
    Route::post('/circular',[subprocesosController::class, 'agregar'])->name('circular.agregar');
    Route::get('/circular/{id}', [subprocesosController::class, 'show'])->name('show');
    Route::put('/circular/{id}', [subprocesosController::class, 'update'])->name('circular.update');
    Route::delete('/circular/{id}', [subprocesosController::class, 'destroy'])->name('circular.destroy');

    Route::get('registrar-vacante', [subprocesosController::class, 'registrar_vacante'])->middleware(['auth', 'verified'])->name('registrar_vacante');
    Route::post('agregar-vacante', [subprocesosController::class, 'vacante'])->middleware(['auth', 'verified'])->name('vacante');
    Route::get('actualizar/{id}', [subprocesosController::class, 'actualizar_vacante'])->middleware(['auth', 'verified'])->name('actualizar_vacante');
    Route::post('actualizar-datos/{id}', [subprocesosController::class, 'actualiza_datos_vacante'])->middleware(['auth', 'verified'])->name('actualiza_datos_vacante');
    Route::post('eliminar/{id}', [subprocesosController::class, 'eliminar_vacante'])->middleware(['auth', 'verified'])->name('eliminar_vacante');

    // Rutas para consumo de Facebook
    Route::get('multimedia', [subprocesosController::class, 'multimedia'])->name('multimedia');

    // Rutas para gestionar noticias
    Route::get('/admin/noticias', [NoticiaController::class, 'index'])->middleware(['auth'])->name('admin.noticias.index');
    Route::post('/admin/noticias', [NoticiaController::class, 'store'])->middleware(['auth'])->name('admin.noticias.store');
    Route::put('/admin/noticias/{noticia}', [NoticiaController::class, 'update'])->middleware(['auth'])->name('admin.noticias.update');
    Route::delete('/admin/noticias/{noticia}', [NoticiaController::class, 'destroy'])->middleware(['auth'])->name('admin.noticias.destroy');

    Route::get('registrar-noticia', [subprocesosController::class, 'registrar_noticia'])->middleware(['auth', 'verified'])->name('registrar_noticia');
    Route::post('crear-noticia', [subprocesosController::class, 'crear_noticia'])->middleware(['auth', 'verified'])->name('crear_noticia');
    Route::get('detalle-noticia/{id}', [subprocesosController::class, 'detalle_noticia'])->name('detalle_noticia');
    Route::get('eliminar-noticia/{id}', [subprocesosController::class, 'eliminar_noticia'])->middleware(['auth', 'verified'])->name('eliminar_noticia');
    Route::get('actualizar-noticia/{id}', [subprocesosController::class, 'actualizar_noticia'])->middleware(['auth', 'verified'])->name('actualizar_noticia');
    Route::post('actualizado-noticia/{id}', [subprocesosController::class, 'actualizado_noticia'])->middleware(['auth', 'verified'])->name('actualizado_noticia');
    Route::get('/admin/powerbi', [PowerbiController::class, 'index'])->name('admin.powerbi');
    Route::post('/admin/powerbi/update', [PowerbiController::class, 'update'])->name('admin.powerbi.update');
        Route::get('/powerbi', [PowerbiController::class, 'verPowerBI'])->name('verPowerBI');


});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/admin/banners', [BannerSeccionController::class, 'index'])->name('banners.index');
    Route::put('/admin/banners/{key}', [BannerSeccionController::class, 'update'])->name('banners.update');
    Route::get('/admin/correo-smtp', [MailSettingController::class, 'index'])->name('mail_settings.index');
    Route::put('/admin/correo-smtp', [MailSettingController::class, 'update'])->name('mail_settings.update');
    Route::post('/admin/correo-smtp/probar', [MailSettingController::class, 'sendTest'])->name('mail_settings.test');

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile-inhabilitar', [ProfileController::class, 'inhabilitar_user'])->name('inhabilitar');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/users', [ProfileController::class, 'users'])->name('profile.users');
   
   
    Route::get('profile/{id}/updateusers', function ($id) {
        $user = User::findOrFail($id);
        return view('profile.updateusers' , compact('user'));
        })->name('profile.updateusers');
    
    Route::put('profile/{id}', function (Request $request, $id) {
        $user = User::findOrFail($id);
        $user -> name = $request -> input('name');
        $user -> email = $request -> input('email');
        $user -> area_de_trabajo = $request -> input('area_trabajo');
        $user -> save();
        return redirect() -> route('profile.users') -> with('info' , 'Usuario actualizado correctamente');
        })->name('profile.users_edit');

    
    Route::patch('profile/users/{id}', function($id){
        $user = User::findOrFail($id);
        $user->Estado = $user->Estado == 1 ? 0 : 1; // Cambiar el estado dinámicamente
        $user->save();
        return redirect()->route('profile.users')->with('info', 'Estado del usuario actualizado con éxito');
    })->name('users.status');



    // ruta usuarios nueva ex ____________________________

    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/crear', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/guardar', [UserController::class, 'store'])->name('usuarios.store');
    Route::get('/editar/{id}', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/actualizar/{id}', [UserController::class, 'update'])->name('usuarios.update');
    Route::put('/usuarios/{id}/permisos', [UserController::class, 'updatePermisos'])->name('usuarios.permisos.update');
    Route::put('/usuarios/{id}/procesos', [UserController::class, 'updateProcesos'])->name('usuarios.procesos.update');
    Route::patch('/usuarios/{id}/estado', [UserController::class, 'toggleEstado'])->name('usuarios.toggleEstado');
    Route::delete('/eliminar/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');

    // Mostrar el formulario para ingresar el email
    Route::get('/usuarios/inhabilitar', [UserController::class, 'irinhabilitar'])->name('usuarios.irinhabilitar');

    // Procesar el formulario que cambia el estado
    Route::post('/usuarios/inhabilitar', [UserController::class, 'inhabilitar'])->name('usuarios.inhabilitar');

// comienza funcionalidades de intranet 18/02/2026
Route::get('/eventos/home', [EventoController::class, 'home'])
    ->name('eventos.home');
    //calendario de eventos
    Route::get('/eventos/calendario', [EventoController::class, 'calendario'])->name('eventos.calendario');
    Route::resource('eventos', EventoController::class);
    Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
    Route::get('/eventos-feed', [EventoController::class, 'feed'])->name('eventos.feed');
    
    // ======================
    // CUMPLEAÑOS
    // ======================
    Route::resource('cumpleanos', CumpleanoTrabajadorController::class)
        ->except(['show']);

    // Calendario
    Route::get('cumpleanos/calendario', [CumpleanoTrabajadorController::class, 'calendario'])
        ->name('cumpleanos.calendario');

    Route::get('cumpleanos/calendario-data', [CumpleanoTrabajadorController::class, 'calendarioData'])
        ->name('cumpleanos.calendario.data');

     // ======================
    // BOLETIN
    // ======================
    Route::resource('boletines', BoletinController::class)
    ->parameters([
        'boletines' => 'boletin'
    ]);

    Route::get(
        'boletines/{boletin}/descargar',
        [BoletinController::class, 'descargar']
    )->name('boletines.descargar');

    });
     // ======================
    // Reservas Salas yy Componentes
    // ======================
    Route::post('reservas/{reserva}/aprobar', [ReservaSalaController::class,'aprobar'])
    ->name('reservas.aprobar');

    Route::post('reservas/{reserva}/rechazar', [ReservaSalaController::class,'rechazar'])
        ->name('reservas.rechazar');

    Route::get('reservas-calendario', [ReservaSalaController::class,'calendarioData']) ->name('reservas.calendario');

    Route::resource('salas', SalaController::class);
    Route::resource('recursos', RecursoController::class)->only(['index','store','update','destroy']);
    Route::resource('reservas', ReservaController::class);

   
    Route::put('reservas/{reserva}/rechazar',[ReservaController::class,'rechazar'])
        ->name('reservas.rechazar');

    
    Route::post('reservas/{reserva}/atender', [ReservaController::class, 'guardarAtencion'])
        ->name('reservas.atender.guardar');

    Route::resource('reservas', ReservaSalaController::class)->where(['reserva' => '[0-9]+']);
    Route::get('reservas/pendientes', [ReservaSalaController::class,'pendientes'])->name('reservas.pendientes');
    Route::get('reservas/aprobadas', [ReservaSalaController::class,'aprobadas'])->name('reservas.aprobadas');
    Route::get('reservas/atendidas', [ReservaSalaController::class,'atendidas'])->name('reservas.atendidas');

    Route::post('reservas/{reserva}/aprobar', [ReservaSalaController::class,'aprobar'])->name('reservas.aprobar');
    Route::post('reservas/{reserva}/atender', [ReservaSalaController::class,'guardarAtencion'])->name('reservas.atender');



    // Modulo de gestion documental 

        Route::prefix('sgc')
        ->name('sgc.')
        ->group(function () {

            // CRUD DOCUMENTOS SGC
            Route::resource('documentos', DocumentoSGCController::class)->except(['create']);

            // DESCARGAR DOCUMENTO
            Route::get(
                'documentos/{documento}/descargar',
                [DocumentoSGCController::class, 'descargar']
            )->name('documentos.descargar');

          

            // SOLICITAR AJUSTE
            Route::post(
                'ajustes',
                [SolicitudAjusteController::class, 'store']
            )->name('ajustes.store');

    });
//rutas proceso dentro de sgc
    Route::resource('procesos', ProcesoController::class);

// rutas de roles 
    Route::resource('roles', RolController::class)->middleware('auth');
    Route::put('/roles/{role}/permisos', [RolController::class, 'updatePermisos'])
        ->middleware('auth')
        ->name('roles.permisos.update');

// rutas atender solicitudes 

    Route::prefix('sgc/ajustes')
        ->name('sgc.ajustes.')
        ->middleware('auth')
        ->group(function () {

            Route::get('/', [SolicitudAjusteController::class, 'index'])
                ->name('index');

            Route::get('{ajuste}', [SolicitudAjusteController::class, 'show'])
                ->name('show');

            Route::put('{ajuste}/atender', [SolicitudAjusteController::class, 'atender'])
                ->name('atender');
            Route::get('documentos/{documento}/solicitudes',[SolicitudAjusteController::class, 'porDocumento']
                )->name('documentos.solicitudes');
    });

    //asignacion de roles 
    Route::prefix('seguridad')
        ->middleware('auth')
        ->name('seguridad.')
        ->group(function () {

            Route::get('asignacion-roles', 
                [AsignacionRolController::class, 'index']
            )->name('roles.index');

            Route::post('asignacion-roles', 
                [AsignacionRolController::class, 'store']
            )->name('roles.store');
    });

    //historial de descargas de sgc 
    Route::middleware('auth')->group(function () {

    Route::get(
        'sgc/descargas',
        [DocumentoDescargaController::class, 'index']
            )->name('sgc.descargas.index');

        });

// Rutas de Multimedia 

    Route::middleware(['auth'])->group(function () {

    Route::get('/multimedias',[MultimediaController::class,'index'])
    ->name('multimedias.index');

    Route::post('/multimedias/store',[MultimediaController::class,'store'])
    ->name('multimedias.store');

    Route::get('/multimedias/descargar/{multimedia}',
    [MultimediaController::class,'descargar'])
    ->name('multimedias.descargar');

    Route::delete('/multimedias/{multimedia}',
    [MultimediaController::class,'destroy'])
    ->name('multimedias.destroy');

    });

    
// rutas zona de vacantes

    // VACANTES (ADMIN)
    Route::middleware('auth')->group(function () {
        Route::resource('vacantes', VacanteController::class)->except(['show', 'destroy']);
        Route::post('vacantes/{vacante}/desactivar', [VacanteController::class, 'desactivar'])
            ->name('vacantes.desactivar');
        Route::post('vacantes/{vacante}/activar', [VacanteController::class, 'activar'])
            ->name('vacantes.activar');
    });
    Route::get('vacantes/{vacante}/postulaciones', [PostulacionAdminController::class,'porVacante'])
    ->middleware('auth')
    ->name('vacantes.postulaciones');
    Route::get('vacantes/{vacante}/postulaciones/modal', [PostulacionAdminController::class, 'postulacionesModal'])
        ->middleware('auth')
        ->name('vacantes.postulaciones.modal');

    // POSTULACIONES
    Route::get('postularse/{id}', [PostulacionController::class,'create'])->name('postular.create');
    Route::post('postularse', [PostulacionController::class,'store'])->name('postular.store');
    Route::get('admin/postulaciones', [PostulacionAdminController::class, 'index'])
        ->middleware('auth')
        ->name('postulaciones.index');
    Route::prefix('admin/postulaciones')->group(function(){
        // LISTAS
    Route::get('admin/postulaciones/pendientes',[PostulacionAdminController::class,'pendientes'])->name('post.admin.pendientes');
    Route::get('admin/postulaciones/en-revision',[PostulacionAdminController::class,'enRevision'])->name('post.admin.revision');
    Route::get('admin/postulaciones/en-proceso',[PostulacionAdminController::class,'enProceso'])->name('post.admin.proceso');
    Route::get('admin/postulaciones/finalistas',[PostulacionAdminController::class,'finalistas'])->name('post.admin.finalistas');
    Route::get('admin/postulaciones/aceptados',[PostulacionAdminController::class,'aceptados'])->name('post.admin.aceptados');
    Route::get('admin/postulaciones/rechazados',[PostulacionAdminController::class,'rechazados'])->name('post.admin.rechazados');

    // DETALLE
    Route::get('admin/postulacion/{postulacion}',[PostulacionAdminController::class,'show'])->name('post.admin.show');

    // ACCIONES
    Route::post('admin/postulacion/{postulacion}/proceso',[PostulacionAdminController::class,'pasarProceso'])->name('post.admin.proceso');
    Route::post('admin/postulacion/{postulacion}/finalista',[PostulacionAdminController::class,'pasarFinalista'])->name('post.admin.finalista');
    Route::post('admin/postulacion/{postulacion}/aceptar',[PostulacionAdminController::class,'aceptar'])->name('post.admin.aceptar');
    Route::post('admin/postulacion/{postulacion}/rechazar',[PostulacionAdminController::class,'rechazar'])->name('post.admin.rechazar');
// ADMIN POSTULACIONES


    Route::get('dashboard', [PostulacionAdminController::class,'dashboard'])->name('post.dashboard');

    Route::get('pendientes', [PostulacionAdminController::class,'pendientes'])->name('post.pendientes');
    Route::get('revision', [PostulacionAdminController::class,'revision'])->name('post.revision');
    Route::get('proceso', [PostulacionAdminController::class,'proceso'])->name('post.proceso');
    Route::get('finalistas', [PostulacionAdminController::class,'finalistas'])->name('post.finalistas');
    Route::get('aceptados', [PostulacionAdminController::class,'aceptados'])->name('post.aceptados');
    Route::get('rechazados', [PostulacionAdminController::class,'rechazados'])->name('post.rechazados');

    Route::get('{postulacion}', [PostulacionAdminController::class,'show'])->name('post.show');

    Route::post('{postulacion}/estado', [PostulacionAdminController::class,'cambiarEstado'])->name('post.estado');
    Route::get('admin/postulaciones/{postulacion}', [PostulacionAdminController::class,'show'])
    ->name('post.admin.show');

});
require __DIR__.'/auth.php';

