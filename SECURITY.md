# Seguridad de Cookly

## Alcance

Este documento describe las medidas de seguridad aplicadas a Cookly y las tareas necesarias antes de usarlo fuera de un entorno local de desarrollo.

Cookly es una aplicación académica desarrollada con PHP 8, MySQL o MariaDB, PDO y Apache. Conserva sus rutas públicas dentro de `public/pages` y actualmente puede ejecutarse con Laragon.

Este documento cubre:

- Autenticación y sesiones.
- Protección CSRF.
- Acceso por roles.
- Consultas SQL y transacciones.
- Archivos subidos.
- Contraseñas y datos personales.
- Logs y gestión de errores.
- Configuración de Apache y producción.
- Reporte de vulnerabilidades.

## Modelo de seguridad actual

### Controles implementados

Los siguientes controles existen en el código actual:

- Las sesiones se iniciaron mediante `Security::startSession()`.
- Las cookies de sesión usan `HttpOnly` y `SameSite=Lax`.
- Las contraseñas se generan con `password_hash(..., PASSWORD_BCRYPT)`.
- Las contraseñas se verifican con `password_verify()`.
- Los formularios modificadores usan tokens CSRF.
- Los tokens CSRF se comparan con `hash_equals()`.
- El inicio de sesión regenera el identificador de sesión.
- El cierre de sesión elimina variables, cookie y sesión.
- Las rutas privadas verifican autenticación mediante `Auth::requireLogin()`.
- Las rutas administrativas verifican el rol mediante `Auth::requireAdmin()`.
- Las consultas dinámicas usan consultas preparadas con PDO.
- Las conexiones PDO usan prepared statements con emulación desactivada.
- Las operaciones que cambian varias tablas usan transacciones.
- Las recetas nuevas quedan en estado `Pendiente`.
- La edición normal requiere que la receta pertenezca al usuario.
- Los usuarios normales no pueden consultar el detalle de una receta no aprobada ajena.
- Las eliminaciones normales requieren `POST` y token CSRF.
- El panel administrativo utiliza una firma de versión y confirmación temporal para cambios sensibles.
- Las imágenes subidas se guardan con nombres propios generados por el servidor.
- Los datos mostrados en vistas se escapan antes de incluirlos en HTML.
- Los eventos principales se registran en `logs/sistema.log`.

### Controles parciales

- La cookie de sesión utiliza el valor `secure` heredado de PHP y no activa HTTPS por sí sola.
- El sistema usa una contraseña de base de datos vacía en el entorno local predeterminado.
- El registro `sistema.log` se genera dentro del proyecto.
- Las extensiones de archivos subidos se complementan con validaciones en varios módulos, pero la validación debería centralizarse.
- Los errores SQL se registran, pero no existe una política central de rotación o retención de logs.
- No hay límite global de intentos de inicio de sesión ni bloqueo temporal.
- No hay expiración total configurable de sesiones además de la configuración predeterminada de PHP.
- No hay cabeceras HTTP centralizadas para CSP, HSTS, X-Frame-Options o permisos de navegador.
- No existe autenticación multifactor.
- No existe recuperación de contraseña por correo.
- No existe configuración de entorno mediante variables de entorno.

## Seguridad de autenticación

## Registro

El registro debe seguir estas reglas:

- Validar nombre, correo, contraseña y aceptación de términos.
- Solicitar una contraseña suficientemente fuerte.
- Comprobar que el correo no exista antes de crear la cuenta.
- No incluir la contraseña original en sesiones o logs.
- Crear usuarios con rol `usuario`.
- No permitir que el formulario determine el rol administrativo.

## Inicio de sesión

El inicio de sesión debe:

- Buscar al usuario por correo.
- Ejecutar `password_verify()` contra el hash almacenado.
- Regenerar la sesión después de validar credenciales.
- Renovar el token CSRF después de iniciar sesión.
- Guardar únicamente los datos necesarios en `$_SESSION`.
- Mostrar errores generales que no revelen información innecesaria.

## Cierre de sesión

`Auth::logout()` debe:

- Vaciar el arreglo de sesión.
- Eliminar la cookie.
- Destruir la sesión.

La actualización futura debe confirmar también la expiración de cualquier token relacionado.

## Administración

Solamente debe ejecutar acciones administrativas:

```php
Auth::requireAdmin();
```

El panel administrativo debe:

- Volver a comprobar permisos en cada acción.
- Validar el método HTTP.
- Validar el token CSRF.
- Validar identificadores como enteros positivos.
- Validar estados contra una lista permitida.
- Utilizar transacciones en cambios críticos.
- Utilizar confirmaciones temporales para eliminaciones.
- Registrar cambios relevantes.

El rol administrativo no debe enviarse mediante campos ocultos ni parámetros manipulables.

## Protección CSRF

Los formularios que cambian datos deben enviar el campo:

```html
<input type="hidden" name="_csrf" value="...">
```

El servidor debe validar cada solicitud con `Security::csrfValid()` o el comprobador correspondiente.

Las operaciones deben seguir estas reglas:

- Usar `POST` para crear, modificar o eliminar.
- No aceptar eliminación mediante `GET`.
- Comparar tokens con `hash_equals()`.
- Regenerar o retirar tokens cuando se cambie el nivel de privilegio.
- Mostrar un error seguro si falta o vence el token.

## Protección contra inyección SQL

Cookly debe mantener consultas preparadas con PDO.

Ejemplo esperado:

```php
$statement = $pdo->prepare(
    'SELECT * FROM Usuarios WHERE correo_electronico = ? LIMIT 1'
);
$statement->execute([$correo]);
```

Recomendaciones:

- No concatenar entradas de usuario en SQL.
- Asociar límites y desplazamientos como enteros.
- Mantener `PDO::ATTR_EMULATE_PREPARES = false`.
- Mantener `PDO::ERRMODE_EXCEPTION`.
- Validar opciones antes de construir una cláusula `ORDER BY`.
- Ejecutar `BEGIN`, `COMMIT` o `ROLLBACK` en operaciones relacionadas.

Las consultas actuales deben mantenerse dentro de modelos, repositorios o servicios, no dentro de las vistas.

## Sesiones y cookies

Configuración mínima actual:

```php
'httponly' => true
'samesite' => 'Lax'
```

Para producción deben verificarse:

- `secure = true` detrás de HTTPS.
- Caducidad apropiada para la sesión.
- Dominio correcto.
- Ruta correcta.
- Regeneración después de privilegios.
- Caducidad absoluta y relativa.
- Eliminación completa al cerrar sesión.

No almacenar contraseñas, tarjetas, tokens completos o datos personales innecesarios en la sesión.

## Archivos subidos

Los módulos de recetas y avatares permiten archivos locales.

Debido a que son superficies públicas, deben cumplirse estas reglas:

1. No confiar en `$_FILES['name']` ni en la extensión enviada.
2. Confirmar el tamaño máximo.
3. Confirmar el tipo MIME real.
4. Utilizar `getimagesize()` o una librería equivalente para imágenes.
5. Permitir solamente formatos necesarios.
6. Generar nombres aleatorios.
7. No conservar el nombre original.
8. Guardar fuera de rutas ejecutables si el despliegue lo permite.
9. Evitar sobrescrituras.
10. Eliminar imágenes antiguas solamente después de confirmar el cambio.

Formatos aceptados actualmente por los módulos principales:

- Avatares: JPG, PNG y WEBP.
- Recetas: JPG, JPEG, PNG, WEBP y GIF.

Apache no debe ejecutar scripts dentro de las carpetas de imágenes.

## Validación de entrada y salida

La entrada debe validarse en el servidor aunque también exista JavaScript.

Recomendaciones:

- Validar IDs como enteros positivos.
- Validar estados contra `Pendiente`, `Aceptado` y `Rechazado`.
- Validar dificultades contra los valores permitidos.
- Limitar títulos, descripciones e instrucciones.
- Limitar cantidad de ingredientes.
- Validar cantidades, unidades y valores numéricos.
- Validar correos con `FILTER_VALIDATE_EMAIL`.
- Validar URLs HTTP o HTTPS antes de mostrarlas.
- Validar nombres de archivos y rutas.

Toda salida dinámica debe escapar los caracteres especiales:

```php
htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
```

Las vistas deben mostrar datos escapados incluso cuando el controlador haya realizado una validación previa.

## Contraseñas y datos personales

Prácticas obligatorias:

- Nunca guardar contraseñas sin cifrar.
- Nunca escribir contraseñas en logs.
- Nunca incluir contraseñas completas en respuestas.
- Usar Bcrypt mediante `password_hash()`.
- Solicitar la contraseña actual para cambios sensibles.
- Solicitar la contraseña para confirmar la eliminación de cuenta.
- Permitir que el usuario corrija o elimine datos personales.
- Evitar registrar correos completos en logs si no son necesarios.

Antes de producción se debe agregar una política de retención y eliminación de datos personales.

## Roles y autorización

Roles existentes:

- `usuario`
- `admin`

El usuario normal:

- Puede administrar sus propias recetas.
- Puede leer recetas aceptadas.
- Puede leer sus recetas en cualquier estado.
- Puede administrar su propio perfil.

El administrador:

- Puede leer y administrar todas las recetas.
- Puede cambiar estados.
- Puede editar o eliminar recetas.
- Puede consultar reportes y logs.

La autorización debe comprobarse en el servidor. La navegación o los botones ocultos no constituyen control de seguridad.

## Registro y privacidad

El sistema guarda eventos en `logs/sistema.log`.

Los mensajes deben incluir:

- Fecha y hora.
- Usuario o `Invitado/Anónimo`.
- Tipo de evento.
- Acción o error.

No deben registrarse:

- Contraseñas.
- Tokens CSRF.
- Hashes completos.
- Contenido privado innecesario.
- Datos bancarios o información sensible no relacionada.

Recomendaciones adicionales:

- Restringir el acceso al directorio `logs`.
- Prohibir el acceso web directo al archivo.
- Aplicar permisos adecuados a la carpeta.
- Definir tamaño máximo y rotación.
- Mantener respaldos seguros.
- Revisar periódicamente errores críticos.

## Manejo de errores

La aplicación debe:

- Registrar detalles técnicos en el servidor.
- Mostrar mensajes generales al usuario.
- No exponer consultas SQL completas.
- No exponer rutas físicas.
- No exponer excepciones de PDO.
- Realizar rollback si una transacción permanece abierta.
- Limitar códigos HTTP a `400`, `403`, `404`, `405` y `500` según corresponda.

En producción:

- Desactivar `display_errors`.
- Mantener `log_errors` activado.
- Configurar `error_reporting` para entorno.
- No habilitar errores detallados a usuarios finales.

## Configuración de base de datos

El archivo actual utiliza datos locales:

```text
localhost
cookly
root
contraseña vacía
utf8mb4
```

Estos valores son aceptables para el entorno local documentado, pero no para producción.

Antes de desplegar:

- Crear un usuario MySQL exclusivo.
- Aplicar únicamente permisos necesarios.
- Usar contraseña fuerte.
- Evitar `root`.
- Restringir conexiones remotas.
- Usar TLS si la red no es privada.
- Cambiar credenciales por variables de entorno o configuración fuera del repositorio.
- Realizar respaldos cifrados.
- Restaurar respaldos en un entorno de prueba.

No subir credenciales reales a Git.

## Cabeceras HTTP recomendadas

Las siguientes cabeceras deben evaluarse al configurar Apache:

```text
Content-Security-Policy
Strict-Transport-Security
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy
X-Frame-Options: DENY
```

Una política `Content-Security-Policy` debe probarse progresivamente porque Cookly usa fuentes externas de Google Fonts.

En producción:

- HTTPS debe estar activo.
- Las cookies deben usar `Secure`.
- Los recursos mixtos HTTP deben eliminarse.
- Los directorios que no sean públicos deben quedar fuera del `DocumentRoot`.

## Configuración de Apache

El virtual host debe:

- Apuntar al directorio real del proyecto.
- Permitir únicamente rutas necesarias.
- Desactivar listado de directorios.
- Prohibir acceso directo a `.git`, configuración, scripts SQL y logs.
- Evitar servir PHP dentro de `public/IMG`.
- Aplicar permisos mínimos.
- Utilizar HTTPS en producción.

Ejemplo de restricciones que deben comprobarse:

- `config/` no debe ser público.
- `logs/` no debe ser público.
- `Script BD (1).txt` no debe ser accesible públicamente.
- `.git/` no debe ser accesible públicamente.

## Protección contra abuso

Antes de producirse públicamente se recomienda implementar:

- Límite de intentos de inicio de sesión.
- Límite de solicitudes por IP.
- Bloqueo temporal después de intentos fallidos.
- Protección contra carga excesiva.
- Validación de longitud antes de procesar.
- Límites de carga configurados en PHP.
- Registro de intentos administrativos.
- Tiempo de expiración para tokens administrativos temporales.

## Seguridad de desarrollo

En desarrollo:

- Mantener dependencias sin frameworks innecesarios.
- Revisar cambios antes de confirmar.
- No crear cuentas reales en datos de prueba.
- No subir exportaciones reales.
- No subir capturas con datos personales.
- No subir credenciales o tokens.
- No utilizar datos reales en pruebas.

En Git:

- No incorporar archivos `.env` con secretos.
- Agregar archivos temporales al `.gitignore`.
- No confirmar bases de datos locales.
- No confirmar imágenes o avatares generados de usuarios reales sin autorización.
- Revisar el historial si una credencial ya fue publicada.

## Vulnerabilidades conocidas de la revisión actual

La revisión de seguridad no encontró una vulnerabilidad crítica evidente en los módulos examinados, pero sí existen riesgos operativos que deben resolverse antes de producción:

- Credenciales de MySQL predeterminadas.
- Falta de HTTPS y cookie `Secure` obligatoria.
- Ausencia de cabeceras HTTP centralizadas.
- Sin limitación de intentos de inicio de sesión.
- Sin política automática de rotación de logs.
- Sin configuración centralizada de secretos.
- Posible exposición pública de archivos si Apache no bloquea directorios internos.
- Validaciones de imágenes distribuidas entre módulos.

Este listado debe actualizarse después de cada revisión o prueba de seguridad.

## Lista de revisión previa a producción

- [ ] Crear usuario MySQL exclusivo.
- [ ] Quitar credenciales reales del repositorio.
- [ ] Activar HTTPS.
- [ ] Activar cookie `Secure`.
- [ ] Desactivar errores visibles.
- [ ] Activar `log_errors`.
- [ ] Bloquear acceso a `config`, `logs`, SQL y `.git`.
- [ ] Confirmar que las carpetas de imágenes no ejecutan scripts.
- [ ] Configurar CSP y cabeceras recomendadas.
- [ ] Agregar límite de intentos de inicio de sesión.
- [ ] Agregar rotación de logs.
- [ ] Agregar respaldo y restauración de MySQL.
- [ ] Ejecutar pruebas de autorización.
- [ ] Ejecutar pruebas CSRF.
- [ ] Ejecutar pruebas de cargas maliciosas.
- [ ] Revisar permisos de archivos y directorios.
- [ ] Revisar el código de producción sin datos de prueba.
- [ ] Documentar el canal de respuesta ante incidentes.

## Pruebas de seguridad mínimas

Antes de entregar una versión:

1. Intentar abrir rutas privadas sin iniciar sesión.
2. Cambiar el rol en una sesión o solicitud manipulada.
3. Ejecutar una solicitud POST sin `_csrf`.
4. Reutilizar un token CSRF en una sesión distinta.
5. Intentar editar o eliminar una receta que no pertenece al usuario.
6. Intentar acceder al detalle de una receta no aprobada ajena.
7. Cambiar IDs en GET y POST.
8. Insertar texto HTML en títulos y comentarios.
9. Subir una extensión permitida con contenido inválido.
10. Subir archivos mayores que los límites.
11. Intentar cargar PHP con extensión JPG.
12. Acceder directamente al directorio `logs`.
13. Acceder directamente a `config/database.php`.
14. Cambiar el estado administrativo con un estado inválido.
15. Intentar eliminar una receta después de que la confirmación caducó.

Los resultados deben registrar únicamente evidencia técnica necesaria y datos de prueba.

## Reporte de vulnerabilidades

Actualmente no existe un canal público de reporte definido en el repositorio.

Las vulnerabilidades deben reportarse de manera responsable al equipo o responsable del proyecto mediante un canal privado acordado antes de publicar el sistema.

Al reportar una vulnerabilidad, incluir:

- Descripción breve.
- Ruta o componente afectado.
- Pasos reproducibles.
- Impacto observado.
- Evidencia mínima.
- Versión o entorno afectado.
- Sugerencia de corrección, si existe.

No publicar detalles sensibles antes de que el equipo pueda corregirlos y acordar una comunicación.

Para una vulnerabilidad confirmada se recomienda:

1. Registrar el incidente internamente.
2. Evaluar el impacto.
3. Contener el acceso si corresponde.
4. Aplicar la corrección.
5. Ejecutar pruebas.
6. Revisar logs.
7. Confirmar si fueron afectados datos reales.
8. Documentar la resolución.

## Actualización de este documento

Este documento debe revisarse cuando cambien:

- La autenticación.
- Los permisos.
- Las rutas.
- Las consultas SQL.
- Los archivos subidos.
- Las cookies.
- Los métodos de cifrado.
- El servidor web.
- La configuración de producción.
- Las dependencias o la versión de PHP.

Toda actualización debe conservar una diferencia clara entre:

- Controles implementados.
- Controles recomendados.
- Riesgos conocidos.
- Requisitos pendientes antes de producción.
