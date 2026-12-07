# Portal Web e Intranet Corporativa — Palmas Oleaginosas Bucarelia S.A.S.

Aplicación web corporativa e intranet administrativa de **Palmas Oleaginosas Bucarelia S.A.S.**, construida en **Laravel 10**. Integra el sitio público institucional (información corporativa, productos, noticias, PQRS, vacantes y documentos públicos) y una intranet privada con panel de administración por roles.

- **Repositorio:** `https://github.com/IngBucarelia/Portal-Web-Bucarelia.git` (rama `main`)
- **Producción:** `https://www.bucarelia.com.co`

---

## Stack Tecnológico

- **Backend:** PHP `^8.1` (8.2 en local / 8.3 en producción), Laravel Framework `10.x`, Laravel Breeze, Laravel Sanctum, Laravel Socialite, Inertia Laravel, Guzzle.
- **Frontend:** Laravel Blade, Bootstrap `5.3.2`, Bootstrap Icons, Font Awesome, Tailwind CSS `3.x`, Alpine.js `3.x`, Vite `5.x` (assets compilados y versionados en `public/build/`).
- **Base de datos:** MySQL (`bucareli_bucarelia` por defecto).
- **Dependencias PHP:** La carpeta `vendor/` se encuentra versionada dentro del repositorio.

---

## Arquitectura General y Panel Administrativo

### Acceso e Intranet (`/login` → `/eventos/home`)
- Los usuarios internos inician sesión desde `/login`.
- Una vez autenticados, `RouteServiceProvider::HOME()` redirige al inicio de la intranet en `/eventos/home` (`resources/views/eventos/home.blade.php`), que funciona como **panel central** con accesos rápidos, módulos administrativos y calendario/cumpleaños del día.
- El registro público está deshabilitado para terceros: `/register` solo permite crear cuenta al primer usuario del sistema o desde una sesión con permisos de administrador (`is_admin`), exigiendo correo corporativo `@bucarelia.com.co`.

### Roles y Permisos
El control de acceso combina los campos `is_admin`, `rol_id` y `area_de_trabajo` del modelo `App\Models\User`:
- **Administrador (`is_admin = 1` / `isAdmin()`):** accede a todos los menús administrativos en la barra de navegación (`resources/views/layouts/plantilla.blade.php`) y en el panel `/eventos/home`.
- **Middleware `VerificarRol`:** protege acciones específicas según `is_admin` (por ejemplo, `registrar-noticia` con `VerificarRol:1`).
- **Permisos específicos en módulos:**
  - **Reservas de Salas:** usuarios con `rol_id = 5` (o `is_admin = 1`) gestionan reservas pendientes (`/reservas/pendientes`, aprobar/rechazar); usuarios con `rol_id = 10` (o `is_admin = 1`) gestionan reservas aprobadas (`/reservas/aprobadas`) y registran su atención.
  - **Power BI (`/powerbi`):** visible para `area_de_trabajo == 'Agronómico ing'` o administradores (`is_admin`).
  - **Documentos SGC (`/sgc/documentos`):** los colaboradores ven únicamente documentos activos transversales o asociados a su rol (`area_de_trabajo` / `roles`); los administradores ven y gestionan todos.

---

## Módulos del Sistema

### 1. Portal Público (sin autenticación)
| Módulo | Rutas principales | Descripción |
| :--- | :--- | :--- |
| **Inicio** | `/` | Página principal con carrusel/sliders, tarjeta o modal de bienvenida, productos y noticias. |
| **Nosotros** | `/somos`, `/historia`, `/equipo`, `/politicas-corporativas`, `/estructuraorganizacional`, `/verpdf/{nombre}` | Información institucional, políticas corporativas y visor PDF. |
| **Productos** | `/productoslist`, `/producto/{id}`, `/aceite-grudo`, `/aceite-palmiste`, `/torta-palmiste`, `/cascarilla`, `/racimo` | Catálogo administrable y páginas informativas de productos. |
| **Sostenibilidad** | `/iniciativas-ambientales` | Iniciativas ambientales y gestión sostenible. |
| **Noticias y Multimedia** | `/noticias`, `/detalle-noticia/{id}`, `/multimedia` | Noticias agrupadas por año/mes y galería multimedia pública. |
| **PQRS** | `/pqrs`, `/formulario-pqrs`, `/consultar-pqrs`, `/atencion-a-clientes`, `/gestion-pgrs` | Selector para crear o consultar una PQRS, con acceso a los formularios existentes y a las políticas de atención. |
| **Contáctenos y Documentos** | `/formulario-contacto`, `/ver-documentos` | Formulario de contacto y documentos de acceso público. |
| **Trabaje con Nosotros** | `/trabaja-con-nosotros`, `/postularse/{id}`, `/consultar-postulacion` | Consulta de vacantes activas, postulación con carga de hoja de vida (PDF) y seguimiento del estado de postulación. |

### 2. Módulos de Intranet y Administración (autenticados)
| Módulo | Rutas principales | Funcionalidad |
| :--- | :--- | :--- |
| **Panel Principal Intranet** | `/eventos/home` | Hub central de accesos rápidos, módulos según permisos y cumpleaños del día. |
| **Documentos Internos, Circulares y Power BI** | `/consulta-de-documentos`, `/Registrar-documentos/{tipo}`, `/circular`, `/admin/powerbi`, `/powerbi` | Gestión de documentos internos, políticas, circulares y URL embebida de Power BI. |
| **Sistema de Gestión de la Calidad (SGC)** | `/sgc/documentos`, `/sgc/ajustes`, `/sgc/descargas`, `/procesos` | Carga y control de documentos SGC por proceso y rol, registro de descargas y solicitudes de ajuste documental. |
| **Admin Vistas Público** | `/productos`, `/modales`, `/admin/carrusel`, `/documentos`, `/respuesta-pqrs` | Administración del catálogo público, modales, sliders del carrusel, documentos públicos y respuesta a PQRS. |
| **Noticias y Multimedia Interna** | `/registrar-noticia`, `/multimedias`, `/multimedias/create` | Publicación/edición de noticias y biblioteca multimedia interna (imágenes y videos de hasta 500 MB). |
| **Usuarios y Seguridad** | `/usuarios`, `/usuarios/inhabilitar`, `/roles`, `/seguridad/asignacion-roles` | CRUD de usuarios, activación/inhabilitación de cuentas, administración y asignación de roles. |
| **Vacantes y Postulaciones** | `/vacantes`, `/admin/postulaciones/*` | CRUD de vacantes, activación/desactivación y seguimiento de candidatos (`pendientes`, `en-revision`, `en-proceso`, `finalistas`, `aceptados`, `rechazados`). |
| **Reservas de Salas y Recursos** | `/reservas`, `/reservas/pendientes`, `/reservas/aprobadas`, `/reservas-calendario`, `/salas`, `/recursos` | Reserva de salas con validación de cruces de horario, aprobación/rechazo, registro de atención, calendario y CRUD de salas/recursos. |
| **Boletines** | `/boletines`, `/boletines/{boletin}/descargar` | Publicación, listado y descarga de boletines internos en PDF. |
| **Eventos** | `/eventos`, `/eventos/calendario`, `/eventos-feed` | Gestión de eventos corporativos, calendario y muro de eventos. |
| **Cumpleaños** | `/cumpleanos`, `/cumpleanos/calendario` | Listado mensual, CRUD (admin) y calendario de cumpleaños de colaboradores. |

### Tareas Programadas (`app/Console/Kernel.php`)
- `reservas:actualizar-estados` (`App\Console\Commands\ActualizarEstadoReservas`): se ejecuta cada minuto en el scheduler de Laravel para actualizar automáticamente reservas aprobadas a estado `en_curso` o `finalizada` según su fecha y hora.

---

## Instalación y Uso en Local (Windows / XAMPP)

1. **Requisitos:** PHP `>= 8.1` (con extensiones `gd`, `mbstring`, `mysqli`, `pdo_mysql`, `curl`, `fileinfo`, `zip`) y MySQL en XAMPP.
2. **Archivo de entorno:** si no existe `.env`, copiar `.env.example` a `.env` y configurar para entorno local:
   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   ASSET_URL=

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bucareli_bucarelia
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > **Nota:** En `C:\xampp\php\php.ini`, asegúrate de no tener habilitada la extensión `gd` duplicada (`extension=php_gd.dll` y `extension=gd` a la vez) para evitar warnings al iniciar PHP.
3. **Dependencias y base de datos:**
   - `vendor/` y `public/build/` ya vienen en el repositorio.
   - Importar la base de datos o ejecutar `php artisan migrate` si corresponde.
   - Verificar que `public/storage` enlace o refleje los archivos de `storage/app/public`.
4. **Iniciar servidor local:**
   ```powershell
   php artisan serve
   ```
   Abrir `http://127.0.0.1:8000` (o usar Apache en `http://localhost:8080/paginabucarelia/public` ajustando `APP_URL` y `ASSET_URL`).
   Para limpiar caché tras editar `.env`:
   ```powershell
   php artisan config:clear
   php artisan view:clear
   ```
5. **Assets frontend (solo si modificas JS/CSS compilados con Vite):**
   ```powershell
   npm install
   npm run build
   ```

---

## Control de Versiones y Archivos Ignorados (`.gitignore`)

Los siguientes archivos están excluidos en `.gitignore` y **no deben versionarse ni subirse al repositorio**:
- `.env`, `.env.backup`, `.env.production` (credenciales y configuración por entorno; usar `.env.example` como plantilla).
- `error_log` (logs de servidor en raíz o `public/error_log`).
- `public/info.php` (archivos temporales de diagnóstico PHP).
- `*.log`, `*.mp4` y otros archivos multimedia pesados.

---

## Despliegue a Producción

El servidor de producción aloja el repositorio directamente en `/home2/bucareli/public_html/paginabucarelia` (arrancado desde `/home2/bucareli/public_html/index.php`). Puedes actualizar producción de **dos formas**:

### Opción 1 — Despliegue directo desde Windows (`deploy.ps1`)
Requiere tener tus cambios commiteados en la rama `main` y la llave SSH configurada en `%USERPROFILE%\.ssh\id_rsa_bucarelia` (servidor `bucarelia.com.co`, puerto `2255`, usuario `bucareli`).

```powershell
# Despliegue estándar (hace git push origin main, git pull --ff-only en servidor y limpia caché)
.\deploy.ps1

# Simular comandos sin aplicar cambios
.\deploy.ps1 -DryRun

# Ejecutar migraciones en producción tras el pull
.\deploy.ps1 -Migrate

# Recompilar Vite localmente (requiere node_modules) y commitear public/build antes del push
.\deploy.ps1 -Build

# Forzar composer install en servidor (solo si cambió composer.lock sin actualizar vendor/)
.\deploy.ps1 -ForceComposer
```

### Opción 2 — Despliegue manual desde cPanel (`Git™ Version Control`)
1. Sube tus commits desde local con `git push origin main`.
2. Ingresa a **cPanel → Git™ Version Control → Manage** sobre `/home2/bucareli/public_html/paginabucarelia` y abre la pestaña **Pull or Deploy**.
3. Haz clic en **Update from Remote** para descargar y aplicar los cambios de `origin/main`.
4. Haz clic en **Deploy HEAD Commit** para ejecutar [`.cpanel.yml`](.cpanel.yml) (`php artisan view:clear` y `php artisan config:clear`).

> **Importante:** Evita editar archivos versionados directamente en el servidor de producción; cualquier cambio local sin commit en el servidor bloqueará `git pull --ff-only` y el botón **Update from Remote** de cPanel.
