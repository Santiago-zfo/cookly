<?php
// app/Core/auth.php
require_once __DIR__ . '/paths.php';

if (session_status() === PHP_SESSION_NONE) {
    // Cookie de sesión no accesible desde JavaScript y no enviada en
    // peticiones cruzadas de otros sitios (mitigación adicional de CSRF).
    $cookieSesion = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => $cookieSesion['lifetime'],
        'path'     => $cookieSesion['path'],
        'domain'   => $cookieSesion['domain'],
        'secure'   => $cookieSesion['secure'],
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// --- PROTECCIÓN CSRF ---
/** Token de la sesión actual; se genera una sola vez por sesión. */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Campo oculto listo para insertar en cualquier formulario POST. */
function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/** Comprueba en tiempo constante que el token recibido es el de la sesión. */
function csrf_valid($token): bool {
    return is_string($token)
        && $token !== ''
        && !empty($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Invalida el token; se emitirá uno nuevo al renderizar el siguiente formulario. */
function csrf_rotate(): void {
    unset($_SESSION['csrf_token']);
}

function estaAutenticado(): bool {
    return isset($_SESSION['id_usuario']);
}

function requerirLogin(): void {
    if (!estaAutenticado()) {
        header('Location: ' . cookly_page('Login.php'));
        exit;
    }
}

function esAdmin(): bool {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function requerirAdmin(): void {
    requerirLogin();
    if (!esAdmin()) {
        header('Location: ' . cookly_page('index.php'));
        exit;
    }
}

function usuarioActual(): ?array {
    if (!estaAutenticado()) return null;
    return [
        'id_usuario' => (int) $_SESSION['id_usuario'],
        'nombre'     => $_SESSION['nombre'] ?? '',
        'correo'     => $_SESSION['correo_electronico'] ?? '',
        'rol'        => $_SESSION['rol'] ?? 'usuario'
    ];
}

function cerrarSesion(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// --- SISTEMA DE MENSAJES FLASH ---
function set_flash_message($tipo, $mensaje) {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function mostrar_flash_message() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); 
        
        $clase = $flash['tipo'] === 'exito' ? 'exito' : 'error';
        echo "<div class='estado {$clase}' style='margin-bottom: 1.5rem; animation: slideUp 0.3s;'>{$flash['mensaje']}</div>";
    }
}

// --- SISTEMA DE LOGS (REGISTRO) ---
/**
 * Registra un error o evento en el archivo de logs.
 * 
 * @param string $mensaje El mensaje a guardar.
 * @param string $tipo    El tipo de log (ERROR, INFO, WARNING, CRITICAL).
 */
function registrar_log($mensaje, $tipo = 'ERROR') {
    $directorio = __DIR__ . '/../../logs';
    $archivo = $directorio . '/sistema.log';

    if (!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }

    $fecha = date('Y-m-d H:i:s');
    $usuario = isset($_SESSION['correo_electronico']) ? $_SESSION['correo_electronico'] : 'Invitado/Anónimo';
    
    $linea = "[$fecha] [$tipo] [$usuario] $mensaje" . PHP_EOL;
    file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);
}