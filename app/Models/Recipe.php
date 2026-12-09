<?php
/**
 * app/Models/Recipe.php
 */
final class Recipe
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function categories(): array
    {
        return $this->pdo->query("SELECT * FROM Categorias ORDER BY nombre")->fetchAll();
    }

    public function listByUser(int $userId): array
    {
        $sql = "SELECT r.*, c.nombre AS categoria 
                FROM Recetas r 
                INNER JOIN Categorias c ON r.id_categoria = c.id_categoria 
                WHERE r.id_usuario = ? ORDER BY r.id_receta DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function listPublic(int $limit = 6, int $offset = 0): array
    {
        $sql = "SELECT r.*, c.nombre AS categoria, u.nombre AS autor 
                FROM Recetas r 
                INNER JOIN Categorias c ON r.id_categoria = c.id_categoria 
                INNER JOIN Usuarios u ON r.id_usuario = u.id_usuario 
                WHERE r.estado = 'Aceptado'
                ORDER BY r.id_receta DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countPublic(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM Recetas WHERE estado = 'Aceptado'")->fetchColumn();
    }

    public function searchAjax(string $term): array
    {
        $busqueda = "%" . $term . "%";
        $sql = "SELECT r.*, c.nombre AS categoria, u.nombre AS autor 
                FROM Recetas r 
                INNER JOIN Categorias c ON r.id_categoria = c.id_categoria 
                INNER JOIN Usuarios u ON r.id_usuario = u.id_usuario 
                WHERE r.estado = 'Aceptado' 
                AND (r.titulo LIKE ? OR c.nombre LIKE ? OR u.nombre LIKE ?)
                ORDER BY r.id_receta DESC 
                LIMIT 20";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$busqueda, $busqueda, $busqueda]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT r.*, c.nombre AS categoria, u.nombre AS autor 
                FROM Recetas r 
                INNER JOIN Categorias c ON r.id_categoria = c.id_categoria 
                INNER JOIN Usuarios u ON r.id_usuario = u.id_usuario 
                WHERE r.id_receta = ? LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function ingredients(int $recipeId): array
    {
        $sql = "SELECT i.nombre, ri.cantidad, ri.unidad_medida 
                FROM Receta_Ingredientes ri 
                INNER JOIN Ingredientes i ON ri.id_ingrediente = i.id_ingrediente 
                WHERE ri.id_receta = ? ORDER BY i.nombre";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$recipeId]);
        return $stmt->fetchAll();
    }

    public function findOrCreateIngredient(string $nombre): int
    {
        $nombre = trim($nombre);
        $stmt = $this->pdo->prepare("SELECT id_ingrediente FROM Ingredientes WHERE nombre = ? LIMIT 1");
        $stmt->execute([$nombre]);
        $row = $stmt->fetch();
        if ($row) {
            return (int) $row['id_ingrediente'];
        }
        $stmt = $this->pdo->prepare("INSERT INTO Ingredientes (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        return (int) $this->pdo->lastInsertId();
    }

    public function belongsToUser(int $recipeId, int $userId): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM Recetas WHERE id_receta = ? AND id_usuario = ?");
        $stmt->execute([$recipeId, $userId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function timeUnits(): array
    {
        return [
            'minuto' => ['label' => 'Minutos', 'factor' => 1],
            'hora'   => ['label' => 'Horas',   'factor' => 60],
            'dia'    => ['label' => 'Días',    'factor' => 1440],
            'semana' => ['label' => 'Semanas', 'factor' => 10080],
        ];
    }

    public static function convertTimeToMinutes($cantidad, $unidad): ?int
    {
        $unidades = self::timeUnits();
        if (!is_string($unidad) || !isset($unidades[$unidad])) {
            return null;
        }
        if (is_array($cantidad) || is_bool($cantidad)) {
            return null;
        }
        if (is_string($cantidad)) {
            $cantidad = str_replace(',', '.', trim($cantidad));
        }
        if (!is_numeric($cantidad)) {
            return null;
        }
        $cantidad = (float) $cantidad;
        if (!is_finite($cantidad) || $cantidad <= 0) {
            return null;
        }
        $minutos = (int) round($cantidad * $unidades[$unidad]['factor']);
        if ($minutos <= 0 || $minutos > 525600) {
            return null;
        }
        return $minutos;
    }

    public static function splitTimeFromMinutes($minutos): array
    {
        $minutos = max(1, (int) $minutos);
        if ($minutos >= 10080 && $minutos % 10080 === 0) {
            return ['cantidad' => intdiv($minutos, 10080), 'unidad' => 'semana'];
        }
        if ($minutos >= 1440 && $minutos % 1440 === 0) {
            return ['cantidad' => intdiv($minutos, 1440), 'unidad' => 'dia'];
        }
        if ($minutos >= 60 && $minutos % 60 === 0) {
            return ['cantidad' => intdiv($minutos, 60), 'unidad' => 'hora'];
        }
        return ['cantidad' => $minutos, 'unidad' => 'minuto'];
    }

    public function save(array $datos, array $ingredientes, ?int $id = null): bool
    {
        $tiempo = (int) ($datos['tiempo_preparacion'] ?? 0);
        $porciones = (int) ($datos['porciones'] ?? 0);

        if ($tiempo <= 0 || $porciones <= 0) {
            Logger::log("Intento de guardar receta con tiempo ($tiempo) o porciones ($porciones) inválidas.", 'WARNING');
            die("<div style='background: #FEE2E2; color: #B91C1C; padding: 2rem; margin: 2rem auto; max-width: 800px; border-radius: 12px; font-family: sans-serif; text-align: center;'>
                    <h3 style='margin-top:0;'>Error de Validación</h3>
                    <p>El tiempo y las porciones deben ser mayores a 0.</p>
                    <a href='javascript:history.back()' style='display:inline-block; margin-top:1rem; padding: 0.5rem 1rem; background: #B91C1C; color: white; text-decoration: none; border-radius: 8px;'>Volver al formulario</a>
                 </div>");
        }

        $imagen_url = trim($datos['imagen_url'] ?? '');
        if (isset($_FILES['imagen_file']) && $_FILES['imagen_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = Path::appRoot() . '/public/IMG/recetas/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['imagen_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $nombreArchivo = uniqid('receta_') . '.' . $ext;
                if (move_uploaded_file($_FILES['imagen_file']['tmp_name'], $uploadDir . $nombreArchivo)) {
                    $imagen_url = 'public/IMG/recetas/' . $nombreArchivo;
                } else {
                    Logger::log('No se pudo mover la imagen subida al servidor.', 'ERROR');
                }
            } else {
                Logger::log("Intento de subida de archivo no permitido: .$ext", 'WARNING');
            }
        }

        $ings_convertidos = [];
        foreach ($ingredientes as $ing) {
            if (empty(trim((string) ($ing['nombre'] ?? '')))) {
                continue;
            }
            $id_ing = $this->findOrCreateIngredient((string) $ing['nombre']);
            $ings_convertidos[] = [
                'id_ingrediente' => $id_ing,
                'cantidad' => $ing['cantidad'],
                'unidad_medida' => $ing['unidad_medida']
            ];
        }

        try {
            $this->pdo->beginTransaction();

            if ($id === null) {
                $sql = "INSERT INTO Recetas (id_categoria, id_usuario, titulo, descripcion, instrucciones, tiempo_preparacion, dificultad, porciones, estado, imagen_url) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente', ?)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    $datos['id_categoria'], $_SESSION['id_usuario'], $datos['titulo'],
                    $datos['descripcion'] ?? '', $datos['instrucciones'], $tiempo,
                    $datos['dificultad'], $porciones, $imagen_url
                ]);
                $id_receta = (int) $this->pdo->lastInsertId();
                Logger::log("Receta creada con éxito (ID: $id_receta) por el usuario ID: {$_SESSION['id_usuario']}", 'INFO');
            } else {
                $sql = "UPDATE Recetas SET id_categoria=?, titulo=?, descripcion=?, instrucciones=?, tiempo_preparacion=?, dificultad=?, porciones=?, estado='Pendiente', imagen_url=? WHERE id_receta=?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    $datos['id_categoria'], $datos['titulo'], $datos['descripcion'] ?? '',
                    $datos['instrucciones'], $tiempo, $datos['dificultad'],
                    $porciones, $imagen_url, $id
                ]);
                $id_receta = $id;
                $this->pdo->prepare("DELETE FROM Receta_Ingredientes WHERE id_receta = ?")->execute([$id]);
                Logger::log("Receta editada (ID: $id_receta). Volvió a estado Pendiente.", 'INFO');
            }

            if (!empty($ings_convertidos)) {
                $stmt_ing = $this->pdo->prepare("INSERT INTO Receta_Ingredientes (id_receta, id_ingrediente, cantidad, unidad_medida) VALUES (?, ?, ?, ?)");
                foreach ($ings_convertidos as $ing) {
                    $stmt_ing->execute([$id_receta, $ing['id_ingrediente'], $ing['cantidad'], $ing['unidad_medida']]);
                }
            }

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            Logger::log("Fallo SQL al guardar receta: " . $e->getMessage(), 'CRITICAL');
            die("<div style='background: #FEE2E2; color: #B91C1C; padding: 2rem; margin: 2rem auto; max-width: 800px; border-radius: 12px; font-family: sans-serif; border: 1px solid #F87171;'>
                    <h3 style='margin-top:0;'>Error interno al guardar</h3>
                    <p>El error ha sido registrado en el sistema. Contacta al administrador.</p>
                 </div>");
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Recetas WHERE id_receta = ?");
        $res = $stmt->execute([$id]);
        if ($res) {
            Logger::log("Receta eliminada (ID: $id)", 'INFO');
        }
        return $res;
    }

    public function generalStats(): array
    {
        $stats = [];
        $stats['total_usuarios'] = $this->pdo->query("SELECT COUNT(*) FROM Usuarios")->fetchColumn();
        $stats['total_recetas'] = $this->pdo->query("SELECT COUNT(*) FROM Recetas")->fetchColumn();
        $stats['total_categorias'] = $this->pdo->query("SELECT COUNT(*) FROM Categorias")->fetchColumn();

        $sql_cat = "SELECT c.nombre, COUNT(r.id_receta) as cantidad FROM Categorias c LEFT JOIN Recetas r ON c.id_categoria = r.id_categoria GROUP BY c.id_categoria ORDER BY cantidad DESC";
        $stats['recetas_por_categoria'] = $this->pdo->query($sql_cat)->fetchAll();

        $sql_dif = "SELECT dificultad, COUNT(*) as cantidad FROM Recetas GROUP BY dificultad ORDER BY FIELD(dificultad, 'Fácil', 'Media', 'Difícil')";
        $stats['recetas_por_dificultad'] = $this->pdo->query($sql_dif)->fetchAll();

        $sql_top = "SELECT u.nombre, COUNT(r.id_receta) as cantidad FROM Usuarios u LEFT JOIN Recetas r ON u.id_usuario = r.id_usuario GROUP BY u.id_usuario HAVING cantidad > 0 ORDER BY cantidad DESC LIMIT 3";
        $stats['top_usuarios'] = $this->pdo->query($sql_top)->fetchAll();

        $stats['total_ingredientes'] = $this->pdo->query("SELECT COUNT(*) FROM Ingredientes")->fetchColumn();
        $stats['relaciones_ingredientes'] = $this->pdo->query("SELECT COUNT(*) FROM Receta_Ingredientes")->fetchColumn();
        $sql_estado = "SELECT estado, COUNT(*) as cantidad FROM Recetas GROUP BY estado ORDER BY FIELD(estado, 'Aceptado', 'Pendiente', 'Rechazado')";
        $stats['recetas_por_estado'] = $this->pdo->query($sql_estado)->fetchAll();
        $stats['usuarios_con_recetas'] = $this->pdo->query("SELECT COUNT(DISTINCT id_usuario) FROM Recetas")->fetchColumn();
        $stats['categorias_con_recetas'] = $this->pdo->query("SELECT COUNT(DISTINCT id_categoria) FROM Recetas")->fetchColumn();
        $stats['tiempo_promedio'] = (int) round((float) $this->pdo->query("SELECT AVG(tiempo_preparacion) FROM Recetas")->fetchColumn());
        return $stats;
    }

    public function pending(): array
    {
        $sql = "SELECT r.*, c.nombre AS categoria, u.nombre AS autor 
                FROM Recetas r 
                INNER JOIN Categorias c ON r.id_categoria = c.id_categoria 
                INNER JOIN Usuarios u ON r.id_usuario = u.id_usuario 
                WHERE r.estado = 'Pendiente'
                ORDER BY r.id_receta DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function changeStatus(int $recipeId, string $newStatus): bool
    {
        $valid = ['Pendiente', 'Aceptado', 'Rechazado'];
        if (!in_array($newStatus, $valid, true)) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE Recetas SET estado = ? WHERE id_receta = ?");
        $res = $stmt->execute([$newStatus, $recipeId]);
        if ($res) {
            Logger::log("El admin ha cambiado la receta ID $recipeId a estado: $newStatus", 'INFO');
        }
        return $res;
    }
}
