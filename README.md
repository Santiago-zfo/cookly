# 🍳 Cookly

Catálogo y gestión de recetas de cocina desarrollado como proyecto académico del SENA.

![Logo de Cookly](public/IMG/logo.png)

**Programa:** ADSO

**Ficha:** 3407799
**Estado:** En desarrollo

## Descripción

Cookly permite a los usuarios registrarse, iniciar sesión, crear recetas, administrar su perfil y explorar publicaciones aprobadas por un administrador.

Las funciones principales son:

- Registro e inicio de sesión con contraseñas cifradas.
- Gestión de perfil, avatar, biografía y contraseña.
- Creación, edición y eliminación de recetas.
- Ingredientes, cantidades, unidades, categorías e imágenes.
- Exploración con búsqueda dinámica mediante AJAX.
- Revisión administrativa de estados: `Pendiente`, `Aceptado` y `Rechazado`.
- Edición y eliminación controlada de recetas desde el panel administrativo.
- Estadísticas generales y exportación compatible con Microsoft Excel.
- Manual, documentación adjunta, registro de logs y video de presentación.

## Tecnologías

- PHP 8
- MySQL o MariaDB
- PDO con `pdo_mysql`
- Apache
- Laragon
- HTML5
- CSS3
- JavaScript
- Git

El proyecto no utiliza frameworks backend ni frontend. Implementa una estructura MVC propia y componentes orientados a objetos.

## Requisitos

- PHP 8.1 o superior recomendado.
- Extensión `PDO`.
- Controlador `pdo_mysql`.
- MySQL o MariaDB.
- Apache.
- Laragon, XAMPP u otro servidor compatible con PHP.

El proyecto fue validado con PHP 8.1.10 y las extensiones `PDO` y `pdo_mysql`.

## Instalación en Laragon

1. Ubica el proyecto en `C:\laragon\www\cookly`.

2. Inicia Apache y MySQL desde Laragon.

3. Crea o restaura la base de datos `cookly`.

   El archivo de base de datos es `Script BD (1).txt`.

   Antes de importarlo, revisa que el contenido SQL esté habilitado. El script actual contiene marcas `/*` y `*/` alrededor de sus sentencias. Debes retirar esas marcas o el contenido queda comentado y no se ejecuta.

   El script está diseñado principalmente para una base vacía. Las sentencias `ALTER TABLE` pueden fallar si se ejecutan sobre una estructura que ya contiene las columnas.

4. Comprueba la configuración en `config/database.php`.

   ```php
   $host = 'localhost';
   $dbname = 'cookly';
   $user = 'root';
   $pass = '';
   ```

   Para producción o entornos compartidos, utiliza credenciales propias y no subas contraseñas reales al repositorio.

5. Reinicia Apache si se utilizó un virtual host.

6. Abre una de las siguientes URLs:

   ```text
   http://cookly.test/public/pages/Login.php
   http://localhost/cookly/public/pages/Login.php
   ```

   También puede usarse la raíz configurada:

   ```text
   http://cookly.test/
   http://localhost/cookly/
   ```

La raíz redirige a la página principal y las rutas existentes dentro de `public/pages` se conservan.

## Cuentas y permisos

Las cuentas nuevas reciben automáticamente el rol `usuario`.

Los usuarios administradores tienen el rol `admin` en la tabla `Usuarios`. El administrador puede:

- Cambiar estados de recetas.
- Editar recetas.
- Eliminar recetas.
- Consultar estadísticas.
- Exportar reportes.
- Consultar el registro del sistema.

Las contraseñas se almacenan mediante `password_hash()` con Bcrypt.

## Arquitectura

Cookly utiliza MVC propio con una migración incremental a programación orientada a objetos.

```text
Navegador
   |
   v
public/pages/*.php
   |
   v
app/bootstrap.php
   |
   +--> Core
   |    Sesión, autenticación, seguridad, rutas,
   |    vistas, mensajes, logs e interfaz común
   |
   +--> Controllers
   |    Coordinan peticiones, validaciones y respuestas
   |
   +--> Models
   |    Acceso a datos, transacciones y lógica de negocio
   |
   v
config/database.php
   |
   v
MySQL: base de datos cookly
```

Cada archivo dentro de `public/pages` funciona como punto de entrada público. Carga `app/bootstrap.php`, crea el controlador correspondiente y ejecuta su acción.

## Programación orientada a objetos

La aplicación incorpora interfaces, encapsulación, herencia y polimorfismo.

### Abstracción

Los repositorios se describen mediante interfaces:

- `RecipeRepositoryInterface`
- `UserRepositoryInterface`
- `AdminRecipeServiceInterface`

Los controladores dependen de estas interfaces y no necesitan conocer las consultas internas.

### Encapsulación

La conexión PDO está protegida dentro de `PdoRepository`. Los controladores exponen métodos de acciones y mantienen internamente sus dependencias.

### Herencia

`Controller` es la clase base abstracta de todos los controladores.

`Recipe`, `User` y `AdminRecipeService` heredan de `PdoRepository`, que centraliza el acceso a PDO.

### Polimorfismo

Una clase compatible con `RecipeRepositoryInterface` puede reemplazar a la implementación actual `Recipe` sin cambiar el contrato del controlador.

Esto permite mantener el comportamiento web actual y preparar pruebas o implementaciones alternativas.

## Estructura del proyecto

```text
cookly/
├── app/
│   ├── bootstrap.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Controller.php
│   │   ├── Flash.php
│   │   ├── Logger.php
│   │   ├── Path.php
│   │   ├── Security.php
│   │   ├── Ui.php
│   │   ├── View.php
│   │   └── compat.php
│   ├── Models/
│   │   ├── PdoRepository.php
│   │   ├── RecipeRepositoryInterface.php
│   │   ├── Recipe.php
│   │   ├── UserRepositoryInterface.php
│   │   ├── User.php
│   │   └── AdminRecipeServiceInterface.php
│   │   └── AdminRecipeService.php
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── RecipeController.php
│   │   ├── ProfileController.php
│   │   ├── AdminController.php
│   │   ├── ReportController.php
│   │   ├── PageController.php
│   │   └── SystemController.php
│   └── Views/
├── config/
│   └── database.php
├── public/
│   ├── pages/
│   ├── css/
│   ├── JS/
│   ├── IMG/
│   └── docs/
├── logs/
│   └── sistema.log
├── index.php
├── Script BD (1).txt
└── README.md
```

El archivo `app/Core/compat.php` conserva temporalmente los nombres procedimentales existentes y los delega a las nuevas clases. Esto facilita la compatibilidad durante una migración gradual y evita romper rutas o vistas antiguas.

## Base de datos

Las tablas principales son:

- `Usuarios`: nombre, correo, contraseña, avatar, biografía y rol.
- `Categorias`: categorías disponibles.
- `Ingredientes`: ingredientes reutilizables.
- `Recetas`: datos de la receta, autor, categoría, estado e imagen.
- `Receta_Ingredientes`: relación entre recetas e ingredientes con cantidad y unidad.

Relaciones principales:

```text
Usuarios ───< Recetas ───< Receta_Ingredientes >─── Ingredientes
                         |
                         └─── Categorias
```

La eliminación de un usuario elimina sus recetas mediante la relación `ON DELETE CASCADE`. Las operaciones de creación y edición de recetas utilizan transacciones para evitar registros parciales.

## Rutas públicas

| Recurso | URL |
|---|---|
| Inicio de sesión | `public/pages/Login.php` |
| Registro | `public/pages/registro.php` |
| Cierre de sesión | `public/pages/Logout.php` |
| Mis recetas | `public/pages/index.php` |
| Explorar recetas | `public/pages/recetas.php` |
| Crear receta | `public/pages/receta_crear.php` |
| Detalle | `public/pages/receta_detalle.php?id=ID` |
| Editar receta | `public/pages/receta_editar.php?id=ID` |
| Perfil | `public/pages/perfil.php` |
| Administración | `public/pages/admin.php` |
| Reportes | `public/pages/reportes.php` |
| Exportar Excel | `public/pages/exportar_excel.php` |
| Logs | `public/pages/logs.php` |
| Manual | `public/pages/manual.php` |
| Anexos | `public/pages/anexos.php` |
| Video | `public/pages/video.php` |

## Seguridad

Las medidas implementadas incluyen:

- Sesiones PHP protegidas con cookies `HttpOnly` y `SameSite=Lax`.
- Regeneración del identificador de sesión después del inicio de sesión.
- Tokens CSRF para formularios.
- Validación CSRF mediante `hash_equals()`.
- Contraseñas cifradas con Bcrypt.
- Consultas preparadas con PDO.
- Validación de datos recibidos por formularios.
- Comprobación de propietario antes de editar o eliminar recetas propias.
- Comprobación de rol `admin` para administración y reportes sensibles.
- Eliminación de cuentas mediante confirmación de contraseña.
- Validación de imágenes y límites de tamaño en cargas.
- Registro de errores y acciones relevantes en `logs/sistema.log`.

El proyecto ya contiene controles importantes, pero antes de desplegarlo públicamente deben revisarse HTTPS, políticas de archivos subidos, credenciales de base de datos y configuración de cabeceras HTTP.

## JavaScript

Los recursos JavaScript incluyen:

- `main.js`: ingredientes dinámicos, confirmaciones, animaciones y búsqueda AJAX.
- `auth.js`: fortaleza de contraseña, mostrar/ocultar claves y aceptación de términos.
- `perfil.js`: vista previa del avatar y validaciones del perfil.
- `navegacion.js`: menú adaptable y menú de cuenta.
- `admin.js`: impresión de reportes y confirmaciones administrativas.

## Base URL

La clase `Path` calcula el prefijo de la aplicación a partir de la URL ejecutada. Esto permite mantener enlaces correctos tanto en una subcarpeta como en un virtual host:

- `http://localhost/cookly`
- `http://cookly.test`

No es necesario modificar manualmente rutas individuales al cambiar entre estos dos formatos.

## Documentación

| Documento | Archivo |
|---|---|
| Especificación de Requisitos | `public/docs/SRS.pdf` |
| Plan de Aseguramiento de Calidad | `public/docs/PAC.pdf` |
| Manual de Usuario | `public/docs/Usuario.pdf` |
| Manual Técnico | `public/docs/tecnico.pdf` |
| Errores y Soluciones | `public/docs/errores.pdf` |

Los documentos PDF están disponibles desde la sección **Anexos** dentro de la aplicación.

Las convenciones de nombres, arquitectura, seguridad y cambios se documentan en [ESTANDAR.md](ESTANDAR.md).

Las medidas implementadas y pendientes de seguridad se describen en [SECURITY.md](SECURITY.md).

## Validación rápida

Desde PowerShell, con la ruta de PHP de Laragon:

```powershell
$php = "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"
Get-ChildItem -Path . -Filter *.php -Recurse |
    ForEach-Object { & $php -l $_.FullName }
```

Para comprobar el servidor:

```text
http://cookly.test/public/pages/Login.php
```

Una instalación correcta debe mostrar el formulario de inicio de sesión y mantener activa la sesión durante la navegación.

## Equipo de desarrollo

- Santiago Polania Giraldo
- Alison Nicol Cabrera Castillo
- Andrés Felipe Pabón Ardila
- Santiago Castro Cerón
- Kevin Alexis Figueroa Piernagorda

**Instructor:** José de Jesús Motta Vargas.

---

🍽️ **Cookly** — Organiza, comparte y descubre nuevas recetas.  
*Proyecto académico del SENA – Centro de la Industria, la Empresa y los Servicios.*
