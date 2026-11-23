<?php
/**
 * app/Controllers/ProfileController.php
 * Perfil del usuario: datos, avatar, contraseña y baja de cuenta.
 */
final class ProfileController extends Controller
{
    public function index(): void
    {
        requerirLogin();

        $id_usuario = (int) $_SESSION['id_usuario'];
        $perfil = obtener_usuario_por_id($id_usuario);

        if (!$perfil) {
            cerrarSesion();
            $this->redirect($this->pagina('Login.php'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_valid($_POST['_csrf'] ?? null)) {
                set_flash_message('error', 'La sesión ha caducado o el formulario no es válido. Inténtalo de nuevo.');
                $this->redirect($this->pagina('perfil.php'));
            }

            $accion = $_POST['accion'] ?? '';

            if ($accion === 'perfil') {
                $this->guardarPerfil($id_usuario, $perfil);
            } elseif ($accion === 'password') {
                $this->cambiarPassword($id_usuario, $perfil);
            } elseif ($accion === 'eliminar_cuenta') {
                $claveBaja = $_POST['pass_confirmar_baja'] ?? '';

                if ($claveBaja === '') {
                    set_flash_message('error', 'Escribe tu contraseña actual para confirmar la eliminación de la cuenta.');
                    $this->redirect($this->pagina('perfil.php'));
                }
                if (!password_verify($claveBaja, $perfil['contrasena_hash'] ?? '')) {
                    set_flash_message('error', 'La contraseña no es correcta. Tu cuenta no se ha eliminado.');
                    $this->redirect($this->pagina('perfil.php'));
                }

                eliminar_usuario($id_usuario);
                cerrarSesion();
                $this->redirect($this->pagina('Login.php'));
            }
        }

        $this->render('profile/index', [
            'perfil'       => $perfil,
            'estadisticas' => obtener_estadisticas_usuario($id_usuario),
        ], [
            'titulo'  => 'Mi Perfil',
            'estilos' => ['public/css/perfil.css'],
            'scripts' => ['public/JS/perfil.js'],
        ]);
    }

    /** Guarda nombre, correo, biografía y avatar con validación previa. */
    private function guardarPerfil(int $id_usuario, array $perfil): void
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $bio    = trim($_POST['biografia'] ?? '');
        $avatarPost = trim($_POST['avatar_url'] ?? '');
        $avatarAnterior = (string) ($perfil['avatar_url'] ?? '');
        $avatar = $avatarPost !== '' ? $avatarPost : $avatarAnterior;
        $errores = [];

        $largoNombre = function_exists('mb_strlen') ? mb_strlen($nombre) : strlen($nombre);
        $largoBio    = function_exists('mb_strlen') ? mb_strlen($bio) : strlen($bio);

        if ($largoNombre < 2 || $largoNombre > 100) {
            $errores[] = 'El nombre debe tener entre 2 y 100 caracteres.';
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) {
            $errores[] = 'Introduce un correo electrónico válido.';
        }
        if ($largoBio > 500) {
            $errores[] = 'La biografía no puede superar los 500 caracteres.';
        }

        if (!empty($_POST['quitar_avatar'])) {
            $avatar = '';
        }

        if ($avatarPost !== '') {
            $esquema = strtolower((string) parse_url($avatarPost, PHP_URL_SCHEME));
            if (!filter_var($avatarPost, FILTER_VALIDATE_URL) || !in_array($esquema, ['http', 'https'], true)) {
                $errores[] = 'La URL de la foto debe empezar por http:// o https://.';
            }
        }

        $archivo = $_FILES['avatar_file'] ?? null;
        $errorArchivo = $archivo['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($archivo && $errorArchivo !== UPLOAD_ERR_NO_FILE) {
            if ($errorArchivo !== UPLOAD_ERR_OK) {
                $errores[] = 'No se pudo subir la imagen. Inténtalo de nuevo.';
            } elseif (($archivo['size'] ?? 0) > 3 * 1024 * 1024) {
                $errores[] = 'La imagen no puede pesar más de 3 MB.';
            } else {
                $info = @getimagesize($archivo['tmp_name'] ?? '');
                $tipos = [
                    IMAGETYPE_JPEG => 'jpg',
                    IMAGETYPE_PNG  => 'png',
                    IMAGETYPE_WEBP => 'webp',
                ];

                if (!$info || !isset($tipos[$info[2]])) {
                    $errores[] = 'El archivo debe ser una imagen JPG, PNG o WEBP.';
                } else {
                    $carpeta = cookly_app_root() . '/public/IMG/avatares/';
                    if (!is_dir($carpeta)) {
                        mkdir($carpeta, 0755, true);
                    }

                    $nombreArchivo = 'avatar_' . $id_usuario . '_' . bin2hex(random_bytes(6)) . '.' . $tipos[$info[2]];
                    if (move_uploaded_file($archivo['tmp_name'], $carpeta . $nombreArchivo)) {
                        $avatar = 'public/IMG/avatares/' . $nombreArchivo;
                    } else {
                        $errores[] = 'No se pudo guardar la imagen en el servidor.';
                    }
                }
            }
        }

        if ($errores) {
            set_flash_message('error', implode(' ', $errores));
            $this->redirect($this->pagina('perfil.php'));
        }

        try {
            $guardado = actualizar_perfil($id_usuario, $nombre, $correo, $avatar, $bio);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                set_flash_message('error', 'Ese correo electrónico ya está registrado en otra cuenta.');
            } else {
                registrar_log('Error al actualizar perfil: ' . $e->getMessage(), 'ERROR');
                set_flash_message('error', 'No se pudieron guardar los cambios. Inténtalo de nuevo.');
            }
            $this->redirect($this->pagina('perfil.php'));
        }

        if (!$guardado) {
            set_flash_message('error', 'Error al guardar los cambios.');
            $this->redirect($this->pagina('perfil.php'));
        }

        // Limpia el archivo anterior si ya no se usa y era una imagen subida.
        if ($avatar !== $avatarAnterior && str_starts_with($avatarAnterior, 'public/IMG/avatares/')) {
            $rutaAnterior = cookly_app_root() . '/' . $avatarAnterior;
            if (is_file($rutaAnterior)) {
                @unlink($rutaAnterior);
            }
        }

        $_SESSION['nombre'] = $nombre;
        $_SESSION['correo_electronico'] = $correo;
        set_flash_message('exito', 'Perfil actualizado correctamente.');
        $this->redirect($this->pagina('perfil.php'));
    }

    /** Cambia la contraseña verificando la actual y la política mínima. */
    private function cambiarPassword(int $id_usuario, array $perfil): void
    {
        $actual = $_POST['pass_actual'] ?? '';
        $nueva  = $_POST['pass_nueva'] ?? '';
        $confir = $_POST['pass_confirmar'] ?? '';

        if (!password_verify($actual, $perfil['contrasena_hash'] ?? '')) {
            set_flash_message('error', 'La contraseña actual es incorrecta.');
        } elseif (strlen($nueva) < 8 || strlen($nueva) > 72) {
            set_flash_message('error', 'La nueva contraseña debe tener entre 8 y 72 caracteres.');
        } elseif (!preg_match('/\p{L}/u', $nueva) || !preg_match('/\d/', $nueva)) {
            set_flash_message('error', 'La nueva contraseña debe incluir al menos una letra y un número.');
        } elseif ($nueva !== $confir) {
            set_flash_message('error', 'La nueva contraseña y su confirmación no coinciden.');
        } elseif (actualizar_password($id_usuario, $nueva)) {
            set_flash_message('exito', 'Contraseña actualizada correctamente.');
        } else {
            set_flash_message('error', 'No se pudo actualizar la contraseña.');
        }

        $this->redirect($this->pagina('perfil.php'));
    }
}
