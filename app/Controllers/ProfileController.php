<?php
/**
 * app/Controllers/ProfileController.php
 */
final class ProfileController extends Controller
{
    private UserRepositoryInterface $users;

    public function __construct(?UserRepositoryInterface $users = null)
    {
        parent::__construct();
        $this->users = $users ?? new User();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $id_usuario = (int) $_SESSION['id_usuario'];
        $perfil = $this->users->findById($id_usuario);

        if (!$perfil) {
            Auth::logout();
            $this->redirect($this->pagina('Login.php'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::csrfValid($_POST['_csrf'] ?? null)) {
                Flash::set('error', 'La sesión ha caducado o el formulario no es válido. Inténtalo de nuevo.');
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
                    Flash::set('error', 'Escribe tu contraseña actual para confirmar la eliminación de la cuenta.');
                    $this->redirect($this->pagina('perfil.php'));
                }
                if (!password_verify($claveBaja, $perfil['contrasena_hash'] ?? '')) {
                    Flash::set('error', 'La contraseña no es correcta. Tu cuenta no se ha eliminado.');
                    $this->redirect($this->pagina('perfil.php'));
                }
                $this->users->delete($id_usuario);
                Auth::logout();
                $this->redirect($this->pagina('Login.php'));
            }
        }

        $this->render('profile/index', [
            'perfil'       => $perfil,
            'estadisticas' => $this->users->stats($id_usuario),
        ], [
            'titulo'  => 'Mi Perfil',
            'estilos' => ['public/css/perfil.css'],
            'scripts' => ['public/JS/perfil.js'],
        ]);
    }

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

        if ($largoNombre < 2 || $largoNombre > 100) $errores[] = 'El nombre debe tener entre 2 y 100 caracteres.';
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) $errores[] = 'Introduce un correo electrónico válido.';
        if ($largoBio > 500) $errores[] = 'La biografía no puede superar los 500 caracteres.';
        if (!empty($_POST['quitar_avatar'])) $avatar = '';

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
                $tipos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
                if (!$info || !isset($tipos[$info[2]])) {
                    $errores[] = 'El archivo debe ser una imagen JPG, PNG o WEBP.';
                } else {
                    $carpeta = Path::appRoot() . '/public/IMG/avatares/';
                    if (!is_dir($carpeta)) mkdir($carpeta, 0755, true);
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
            Flash::set('error', implode(' ', $errores));
            $this->redirect($this->pagina('perfil.php'));
        }

        try {
            $guardado = $this->users->updateProfile($id_usuario, $nombre, $correo, $avatar, $bio);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                Flash::set('error', 'Ese correo electrónico ya está registrado en otra cuenta.');
            } else {
                Logger::log('Error al actualizar perfil: ' . $e->getMessage(), 'ERROR');
                Flash::set('error', 'No se pudieron guardar los cambios. Inténtalo de nuevo.');
            }
            $this->redirect($this->pagina('perfil.php'));
        }

        if (!$guardado) {
            Flash::set('error', 'Error al guardar los cambios.');
            $this->redirect($this->pagina('perfil.php'));
        }

        if ($avatar !== $avatarAnterior && str_starts_with($avatarAnterior, 'public/IMG/avatares/')) {
            $rutaAnterior = Path::appRoot() . '/' . $avatarAnterior;
            if (is_file($rutaAnterior)) @unlink($rutaAnterior);
        }

        $_SESSION['nombre'] = $nombre;
        $_SESSION['correo_electronico'] = $correo;
        Flash::set('exito', 'Perfil actualizado correctamente.');
        $this->redirect($this->pagina('perfil.php'));
    }

    private function cambiarPassword(int $id_usuario, array $perfil): void
    {
        $actual = $_POST['pass_actual'] ?? '';
        $nueva  = $_POST['pass_nueva'] ?? '';
        $confir = $_POST['pass_confirmar'] ?? '';

        if (!password_verify($actual, $perfil['contrasena_hash'] ?? '')) {
            Flash::set('error', 'La contraseña actual es incorrecta.');
        } elseif (strlen($nueva) < 8 || strlen($nueva) > 72) {
            Flash::set('error', 'La nueva contraseña debe tener entre 8 y 72 caracteres.');
        } elseif (!preg_match('/\p{L}/u', $nueva) || !preg_match('/\d/', $nueva)) {
            Flash::set('error', 'La nueva contraseña debe incluir al menos una letra y un número.');
        } elseif ($nueva !== $confir) {
            Flash::set('error', 'La nueva contraseña y su confirmación no coinciden.');
        } elseif ($this->users->updatePassword($id_usuario, $nueva)) {
            Flash::set('exito', 'Contraseña actualizada correctamente.');
        } else {
            Flash::set('error', 'No se pudo actualizar la contraseña.');
        }

        $this->redirect($this->pagina('perfil.php'));
    }
}
