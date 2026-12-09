<?php
/**
 * app/Models/User.php
 */
final class User
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function create(string $nombre, string $correo, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO Usuarios (nombre, correo_electronico, contrasena_hash) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $correo, $hash]);
    }

    public function findByEmail(string $correo): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Usuarios WHERE correo_electronico = ? LIMIT 1");
        $stmt->execute([$correo]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Usuarios WHERE id_usuario = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function verifyCredentials(string $correo, string $password): ?array
    {
        $user = $this->findByEmail($correo);
        if ($user && password_verify($password, $user['contrasena_hash'])) {
            return $user;
        }
        return null;
    }

    public function updateProfile(int $id, string $nombre, string $correo, string $avatar, string $bio): bool
    {
        $sql = "UPDATE Usuarios SET nombre = ?, correo_electronico = ?, avatar_url = ?, biografia = ? WHERE id_usuario = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $correo, $avatar, $bio, $id]);
    }

    public function updatePassword(int $id, string $nuevaPassword): bool
    {
        $hash = password_hash($nuevaPassword, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("UPDATE Usuarios SET contrasena_hash = ? WHERE id_usuario = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function stats(int $id): array
    {
        $sql = "SELECT COUNT(*) AS total,
                       COALESCE(SUM(estado = 'Aceptado'), 0)  AS aceptadas,
                       COALESCE(SUM(estado = 'Pendiente'), 0) AS pendientes,
                       COALESCE(SUM(estado = 'Rechazado'), 0) AS rechazadas,
                       COUNT(DISTINCT id_categoria)           AS categorias
                FROM Recetas WHERE id_usuario = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $fila = $stmt->fetch() ?: [];

        return [
            'total'      => (int) ($fila['total'] ?? 0),
            'aceptadas'  => (int) ($fila['aceptadas'] ?? 0),
            'pendientes' => (int) ($fila['pendientes'] ?? 0),
            'rechazadas' => (int) ($fila['rechazadas'] ?? 0),
            'categorias' => (int) ($fila['categorias'] ?? 0),
        ];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Usuarios WHERE id_usuario = ?");
        return $stmt->execute([$id]);
    }
}
