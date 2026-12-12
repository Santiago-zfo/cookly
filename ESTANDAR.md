# Estándar de desarrollo de Cookly

## Propósito

Este documento define las convenciones mínimas para mantener código legible, seguro y consistente en Cookly.

Cookly es una aplicación web PHP MVC sin framework que utiliza:

- PHP 8.
- MySQL o MariaDB.
- PDO.
- HTML5.
- CSS3.
- JavaScript sin frameworks.
- Apache o Laragon.
- Clases POO, interfaces, repositorios y controladores.

Las rutas públicas existentes dentro de `public/pages` y el comportamiento visual actual deben conservarse salvo que exista una decisión documentada para cambiarlo.

## Convenciones generales

- Escribir nombres y comentarios en español, salvo las palabras técnicas o nombres exigidos por PHP.
- Mantener una estructura, indentación y codificación UTF-8 consistentes.
- Usar cuatro espacios para indentar PHP.
- Terminar las sentencias PHP con punto y coma.
- Evitar código heredado innecesario cuando se pueda reemplazar por una clase existente.
- Mantener una sola responsabilidad por clase o función.
- Eliminar código comentado que ya no tenga utilidad.
- No subir contraseñas, datos personales, archivos temporales ni credenciales reales.
- Hacer cambios pequeños y relacionados.
- Actualizar el README y esta guía cuando cambie una regla, una arquitectura o una instrucción de ejecución.

## Archivos y nombres

### PHP

- Una clase principal por archivo.
- Nombre de clase en PascalCase, por ejemplo `RecipeController`, `PdoRepository` o `User`.
- Archivos de clases con el mismo nombre de la clase y extensión `.php`.
- Interfaces con el sufijo `Interface`, por ejemplo `RecipeRepositoryInterface`.
- Métodos y funciones en camelCase, por ejemplo `findByEmail()` o `findByUser()`.
- Constantes globales en MAYÚSCULAS_CON_GUIONES_BAJOS.
- Propiedades privadas o protegidas según corresponda.
- Usar tipos siempre que PHP los admita: parámetros, valores de retorno y propiedades.
- Utilizar `null` explícitamente cuando una operación pueda no encontrar datos.

Ejemplo:

```php
final class RecipeController extends Controller
{
    private RecipeRepositoryInterface $recipes;

    public function __construct(?RecipeRepositoryInterface $recipes = null)
    {
        parent::__construct();
        $this->recipes = $recipes ?? new Recipe();
    }
}
```

### HTML, CSS y JavaScript

- Archivos HTML o PHP de vista en minúsculas, organizados por módulo y separados por directorios.
- Archivos CSS y JavaScript dentro de `public/css` y `public/JS`.
- Variables JavaScript de alcance local cuando sea posible.
- Usar `DOMContentLoaded` o ejecución diferida para inicializar el DOM.
- Mantener los nombres en español si representan el dominio del proyecto.
- Reutilizar `main.css`, `navegacion.css` y los archivos específicos antes de duplicar estilos.
- Evitar JavaScript dentro de las vistas cuando pueda mantenerse en un archivo de `public/JS`.

### Base de datos

- Nombres existentes: `Usuarios`, `Categorias`, `Ingredientes`, `Recetas` y `Receta_Ingredientes`.
- Mantener el nombre de las tablas o columnas existente si no existe una migración aprobada.
- Escribir palabras reservadas SQL en MAYÚSCULAS.
- Separar las consultas por método en un repositorio o servicio.
- Crear migraciones o scripts SQL para cambios estructurales.
- No modificar manualmente la base durante una prueba sin registrar los datos afectados.
- No eliminar ni reconstruir una base compartida sin respaldo.

## Arquitectura del proyecto

La aplicación debe conservar la separación MVC:

- `public/pages`: puntos de entrada HTTP y URLs públicas.
- `app/Controllers`: reciben solicitudes, coordinan validaciones y devuelven respuestas.
- `app/Models`: implementan persistencia, consultas y lógica de datos.
- `app/Core`: infraestructura compartida como rutas, autenticación, seguridad, vistas y logs.
- `app/Views`: plantillas PHP y layouts.
- `config`: configuración de entorno y conexiones.
- `public`: archivos públicos, recursos estáticos y documentación.

Las vistas no deben ejecutar consultas SQL directamente. Los controladores no deben contener consultas SQL extensas. Las consultas deben vivir en repositorios o servicios.

## Bootstrap y dependencias

`app/bootstrap.php` debe mantener el registro central de:

- Configuración de base de datos.
- Infraestructura central.
- Interfaces.
- Implementaciones.
- Controladores.
- Compatibilidad temporal.

Las dependencias deben recibirse mediante interfaces o argumentos opcionales cuando sea posible.

Ejemplo de preferencia:

```php
public function __construct(?RecipeRepositoryInterface $recipes = null)
{
    parent::__construct();
    $this->recipes = $recipes ?? new Recipe();
}
```

El valor predeterminado evita romper los puntos de entrada existentes durante una migración incremental.

No crear instancias en el punto de entrada de cada vista. El controlador o el bootstrap deben concentrar esa responsabilidad.

## Programación orientada a objetos

### Abstracción

- Representar operaciones independientes mediante interfaces.
- Los controladores deben depender de interfaces como `RecipeRepositoryInterface` o `UserRepositoryInterface`.
- No exponer detalles de PDO si el controlador solamente necesita operaciones de negocio.

### Encapsulación

- Conservar propiedades internas como privadas o protegidas.
- Exponer métodos claros para operaciones permitidas.
- No permitir que las vistas accedan directamente a conexiones o atributos internos.
- `PdoRepository` centraliza la conexión compartida por modelos PDO.

### Herencia

- Reutilizar `Controller` para los comportamientos comunes de controladores.
- Reutilizar `PdoRepository` para repositorios que comparten PDO.
- Evitar jerarquías profundas.
- Preferir una interfaz o composición cuando la herencia solamente reproduzca código.

### Polimorfismo

- Implementar interfaces para permitir reemplazos compatibles.
- Los controladores deben trabajar con el contrato definido por la interfaz.
- Mantener el polimorfismo útil para pruebas, sustituciones o repositorios alternativos.
- No declarar interfaces que no tengan implementaciones utilizadas.

## Convenciones de PHP

- Iniciar los archivos con `<?php`.
- No cerrar archivos PHP con `?>` cuando el archivo contenga solamente PHP.
- Usar `require_once` o `require` según el flujo de carga.
- Declarar tipos de método y retorno cuando sea posible.
- Verificar variables externas antes de utilizarlas.
- Usar las funciones modernas de PHP disponibles en PHP 8.
- No depender de avisos o de conversiones implícitas ocultas.
- Registrar errores en `Logger` o en el mecanismo definido por el proyecto.
- Mostrar al usuario un mensaje seguro; no publicar SQL, rutas internas ni datos sensibles.

Ejemplo seguro:

```php
try {
    $resultado = $repository->save($datos);
} catch (Throwable $e) {
    Logger::log('No se pudo guardar el registro: ' . $e->getMessage(), 'ERROR');
    Flash::set('error', 'No se pudo completar la operación.');
}
```

No registrar en los logs contraseñas, hashes completos ni datos personales innecesarios.

## Validación y seguridad

### Entrada

- Validar datos del servidor y de formularios.
- Comprobar tipos antes de convertir valores.
- Limitar tamaños de texto y cantidad de elementos.
- Verificar correos con `FILTER_VALIDATE_EMAIL`.
- Convertir enteros y valores numéricos de manera explícita.
- Escapar datos antes de mostrarlos con `htmlspecialchars()` o el helper central `e()`.
- Reutilizar `trim()` y validaciones de longitud según el campo.

### Contraseñas

- Nunca almacenar contraseñas en texto plano.
- Crear contraseñas con `password_hash(..., PASSWORD_BCRYPT)`.
- Verificar contraseñas con `password_verify()`.
- Mantener requisitos visibles en el registro y perfil.
- Solicitar la contraseña actual antes de eliminar una cuenta.

### Sesiones

- Iniciar sesiones mediante `Security::startSession()`.
- Configurar las cookies como `HttpOnly` y `SameSite=Lax`.
- Regenerar el identificador después del inicio de sesión.
- Destruir correctamente la sesión al cerrar sesión.
- Verificar el rol mediante `Auth::requireLogin()` y `Auth::requireAdmin()`.

### CSRF

- Todos los formularios que modifican datos deben enviar `_csrf`.
- Validar tokens con `Security::csrfValid()` o el método administrativo correspondiente.
- Comparar tokens con `hash_equals()`.
- Renovar el token después de acciones críticas cuando corresponda.
- Las eliminaciones no deben ejecutarse mediante enlaces GET.

### PDO y SQL

- Utilizar consultas preparadas.
- Asociar límites y desplazamientos como parámetros enteros.
- Mantener `PDO::ERRMODE_EXCEPTION`.
- Utilizar transacciones en operaciones que modifican varias tablas.
- Confirmar o revertir toda la transacción ante errores.
- No concatenar datos recibidos dentro del SQL.
- No crear dinámicamente una cláusula SQL sin validar la fuente.

### Archivos subidos

- Validar el tamaño máximo.
- Verificar el tipo real con `getimagesize()` o una comprobación equivalente.
- Guardar los archivos con nombres propios y aleatorios.
- No aceptar archivos ejecutables.
- No confiar en la extensión enviada por el navegador.
- Limpiar imágenes antiguas solamente después de confirmar el cambio.

## Controladores

Los controladores deben:

- Validar método HTTP.
- Comprobar autenticación o autorización.
- Leer y validar solicitudes.
- Delegar operaciones SQL a modelos o repositorios.
- Preparar datos para la vista.
- Renderizar o redirigir.
- Evitar repetir HTML de presentación compleja.

Una acción nueva debe usar un punto de entrada estable dentro de `public/pages` o modificar las rutas existentes de manera documentada.

## Modelos y repositorios

Un repositorio debe:

- Encapsular el acceso a una entidad o conjunto relacionado.
- Recibir PDO por una implementación compatible o mediante `PdoRepository`.
- Usar consultas preparadas.
- Devolver arreglos o tipos consistentes.
- No renderizar vistas.
- No imprimir HTML directamente.
- Utilizar excepciones o valores de retorno para informar fallos.

Las operaciones que modifican varias tablas deben usar una transacción.

Compatibilidad temporal:

- `app/Core/compat.php` mantiene helpers procedimentales antiguos.
- Los helpers deben delegar a clases POO.
- Los nuevos módulos deben usar clases e interfaces.
- Los helpers antiguos pueden eliminarse después de migrar completamente sus llamadas.

## Vistas

Las vistas deben:

- Recibir datos preparados por el controlador.
- Usar `extract()` solamente a través de `View`.
- Escapar texto dinámico.
- No ejecutar SQL.
- No modificar el esquema ni la sesión.
- Reutilizar `header.php` y `footer.php`.
- Mantener HTML accesible: etiquetas semánticas, etiquetas de formulario y texto alternativo.

## JavaScript

- Mantener el JavaScript desacoplado de PHP.
- Usar `fetch()` para AJAX y comprobar respuestas JSON.
- Cancelar solicitudes o timers obsoletos si corresponde.
- Limitar búsquedas en tiempo real con un debounce.
- Deshabilitar botones durante acciones para evitar dobles envíos.
- Mantener confirmaciones visuales no destructivas.
- No utilizar datos sensibles dentro del DOM o consola.

## Mensajes y logs

Los mensajes al usuario deben ser claros y no incluir información técnica.

Los eventos importantes deben registrar:

- Fecha y hora.
- Usuario o `Invitado/Anónimo`.
- Tipo: `INFO`, `WARNING`, `ERROR` o `CRITICAL`.
- Acción realizada o error.

El registro central es `logs/sistema.log` mediante `Logger::log()`.

No escribir secretos, contraseñas o hashes completos en el log.

## Manejo de errores

- Detectar la excepción específica antes de una excepción general.
- Usar `DomainException` o `InvalidArgumentException` cuando el problema sea de dominio o entrada.
- Usar `Throwable` únicamente en niveles superiores donde se necesite contener errores inesperados.
- Realizar rollback si una transacción sigue activa.
- Registrar detalles técnicos.
- Mostrar mensajes generales al usuario.
- No usar respuestas `success-shaped` ante errores reales.

## Pruebas

Antes de entregar un cambio:

1. Ejecutar la comprobación de sintaxis en todos los PHP.
2. Abrir el login.
3. Registrar un usuario de prueba.
4. Iniciar sesión.
5. Crear, editar y eliminar una receta.
6. Verificar que una receta vuelva a `Pendiente` al editarse.
7. Probar aprobación y rechazo como administrador.
8. Probar perfil y cambio de contraseña.
9. Ejecutar reportes y exportación.
10. Revisar la navegación entre el virtual host y la subcarpeta.

Comando de sintaxis en Windows PowerShell:

```powershell
$php = "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"
Get-ChildItem -Path . -Filter *.php -Recurse |
    ForEach-Object {
        & $php -l $_.FullName
        if ($LASTEXITCODE -ne 0) {
            exit $LASTEXITCODE
        }
    }
```

Toda nueva regla o cambio funcional debe incluir una prueba manual documentada.

## Git

- Hacer commits pequeños y específicos.
- Describir qué cambió y por qué.
- No incluir archivos temporales, credenciales, logs locales ni directorios generados.
- Revisar `git diff` antes de confirmar.
- No mezclar migración POO, cambios visuales y cambios SQL sin necesidad.
- No modificar la base o el frontend con un cambio cuyo objetivo es solamente arquitectura.

Formato recomendado:

```text
tipo: descripción breve

Detalles opcionales del cambio.
```

Ejemplos:

- `feat: agregar interfaz de repositorio de usuarios`
- `fix: validar estado antes de aprobar receta`
- `docs: actualizar la guía de instalación`
- `refactor: centralizar la conexión PDO`
- `security: validar token CSRF en perfil`

## Revisión antes de un cambio

Antes de editar:

1. Identificar el controlador afectado.
2. Identificar el repositorio o modelo utilizado.
3. Verificar si una interfaz debe cambiar.
4. Comprobar las vistas y scripts relacionados.
5. Revisar si hay compatibilidad procedimental.
6. Confirmar si el cambio requiere SQL.
7. Ejecutar la validación de sintaxis.
8. Probar el flujo completo relacionado.

Antes de desplegar:

- Cambiar las credenciales predeterminadas.
- Configurar HTTPS.
- Revisar permisos de carpetas subidas.
- Verificar respaldos de MySQL.
- Confirmar que `logs/sistema.log` no sea accesible públicamente.
- Confirmar que `config/database.php` no contenga credenciales reales.
- Revisar los virtual hosts de Apache.

## Alcance de este estándar

Este documento aplica a cambios PHP, SQL, HTML, CSS, JavaScript, documentación y configuración de Cookly.

Su objetivo es permitir una migración gradual a POO sin romper las rutas, el diseño, los datos ni la experiencia actual.
