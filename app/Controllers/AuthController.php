<?php
/**
 * app/Controllers/AuthController.php
 * Login, registro y cierre de sesión.
 */
final class AuthController extends Controller
{
    public function login(): void
    {
        if (estaAutenticado()) {
            $this->redirect($this->pagina('index.php'));
        }

        $error = '';
        $errorCorreo = '';
        $errorClave = '';
        $correo = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_valid($_POST['_csrf'] ?? null)) {
                $error = 'La sesión ha caducado o el formulario no es válido. Recarga la página e inténtalo de nuevo.';
            } else {
                $correo = trim($_POST['correo'] ?? '');
                $password = $_POST['clave'] ?? '';

                $usuario = $correo !== '' ? obtener_usuario_por_correo($correo) : false;

                if ($usuario && password_verify($password, $usuario['contrasena_hash'])) {
                    // Evita la fijación de sesión y renueva también el token CSRF.
                    session_regenerate_id(true);
                    csrf_rotate();

                    $_SESSION['id_usuario'] = $usuario['id_usuario'];
                    $_SESSION['nombre'] = $usuario['nombre'];
                    $_SESSION['correo_electronico'] = $usuario['correo_electronico'];
                    // El permiso procede de la cuenta validada en la base de datos.
                    $_SESSION['rol'] = $usuario['rol'] ?? 'usuario';
                    $this->redirect($this->pagina('index.php'));
                }

                // El mensaje se asocia al campo que falló para que se vea dónde está el error.
                if ($correo === '') {
                    $errorCorreo = 'Ingresa tu correo electrónico.';
                } elseif (!$usuario) {
                    $errorCorreo = 'No encontramos una cuenta con ese correo.';
                } elseif ($password === '') {
                    $errorClave = 'Ingresa tu contraseña.';
                } else {
                    $errorClave = 'La contraseña es incorrecta.';
                }

                $error = 'Revisa el campo marcado e inténtalo de nuevo.';
            }
        }

        $this->view->partial('auth/login', [
            'error'        => $error,
            'error_correo' => $errorCorreo,
            'error_clave'  => $errorClave,
            'correo'       => $correo,
        ]);
    }

    public function logout(): void
    {
        cerrarSesion();
        $this->redirect($this->pagina('Login.php'));
    }

    public function registro(): void
    {
        if (estaAutenticado()) {
            $this->redirect($this->pagina('index.php'));
        }

        $error = '';
        $errores = ['usuario' => '', 'correo' => '', 'clave' => '', 'confirmar' => '', 'terminos' => ''];
        $valores = ['usuario' => '', 'correo' => '', 'acepta_terminos' => false];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_valid($_POST['_csrf'] ?? null)) {
                $error = 'La sesión ha caducado o el formulario no es válido. Recarga la página e inténtalo de nuevo.';
            } else {
                $nombre = trim($_POST['usuario'] ?? '');
                $correo = trim($_POST['correo'] ?? '');
                $password = $_POST['clave'] ?? '';
                $confirmar = $_POST['confirmar'] ?? '';
                $aceptaTerminos = isset($_POST['acepta_terminos']) && $_POST['acepta_terminos'] === '1';
                $valores = ['usuario' => $nombre, 'correo' => $correo, 'acepta_terminos' => $aceptaTerminos];

                if ($nombre === '') {
                    $errores['usuario'] = 'Ingresa tu nombre.';
                } elseif (strlen($nombre) < 3) {
                    $errores['usuario'] = 'El nombre debe tener al menos 3 caracteres.';
                }

                if ($correo === '') {
                    $errores['correo'] = 'Ingresa tu correo electrónico.';
                } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                    $errores['correo'] = 'El correo no tiene un formato válido.';
                } elseif (obtener_usuario_por_correo($correo)) {
                    $errores['correo'] = 'Ese correo ya está registrado.';
                }

                $requisitosClave = [
                    strlen($password) >= 8,
                    (bool) preg_match('/[A-ZÁÉÍÓÚÑ]/u', $password),
                    (bool) preg_match('/[a-záéíóúñ]/u', $password),
                    (bool) preg_match('/\d/', $password),
                    (bool) preg_match('/[^\p{L}\p{N}]/u', $password),
                ];
                if (in_array(false, $requisitosClave, true)) {
                    $errores['clave'] = 'Contraseña débil: debe tener 8 caracteres, mayúscula, minúscula, número y símbolo.';
                }

                if ($password !== $confirmar) {
                    $errores['confirmar'] = 'Las contraseñas no coinciden.';
                }

                if (!$aceptaTerminos) {
                    $errores['terminos'] = 'Debes leer y aceptar los términos y condiciones para crear tu cuenta.';
                }

                if (!$errores['usuario'] && !$errores['correo'] && !$errores['clave'] && !$errores['confirmar'] && !$errores['terminos']) {
                    if (crear_usuario($nombre, $correo, $password)) {
                        set_flash_message('exito', 'Cuenta creada con éxito. Ya puedes iniciar sesión.');
                        $this->redirect($this->pagina('Login.php'));
                    }
                    $error = 'No se pudo crear la cuenta. Inténtalo de nuevo.';
                } else {
                    $error = 'Revisa los campos marcados e inténtalo de nuevo.';
                }
            }
        }

        $this->view->partial('auth/registro', [
            'error'   => $error,
            'errores' => $errores,
            'valores' => $valores,
        ]);
    }
}
