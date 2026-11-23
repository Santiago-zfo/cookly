<?php
// app/Models/UserModel.php
require_once __DIR__ . '/../../config/database.php';

function crear_usuario($nombre, $correo, $password) {
    global $pdo;
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO Usuarios (nombre, correo_electronico, contrasena_hash) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nombre, $correo, $hash]);
}

function obtener_usuario_por_correo($correo) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Usuarios WHERE correo_electronico = ? LIMIT 1");
    $stmt->execute([$correo]);
    return $stmt->fetch();
}

function obtener_usuario_por_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Usuarios WHERE id_usuario = ? LIMIT 1");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function verificar_credenciales($correo, $password) {
    $user = obtener_usuario_por_correo($correo);
    if ($user && password_verify($password, $user['contrasena_hash'])) {
        return $user;
    }
    return false;
}

function actualizar_perfil($id, $nombre, $correo, $avatar, $bio) {
    global $pdo;
    $sql = "UPDATE Usuarios SET nombre = ?, correo_electronico = ?, avatar_url = ?, biografia = ? WHERE id_usuario = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nombre, $correo, $avatar, $bio, $id]);
}

function actualizar_password($id, $nueva_password) {
    global $pdo;
    $hash = password_hash($nueva_password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE Usuarios SET contrasena_hash = ? WHERE id_usuario = ?");
    return $stmt->execute([$hash, $id]);
}

/** Resumen de la actividad del usuario para su perfil. */
function obtener_estadisticas_usuario($id) {
    global $pdo;
    $sql = "SELECT COUNT(*) AS total,
                   COALESCE(SUM(estado = 'Aceptado'), 0)  AS aceptadas,
                   COALESCE(SUM(estado = 'Pendiente'), 0) AS pendientes,
                   COALESCE(SUM(estado = 'Rechazado'), 0) AS rechazadas,
                   COUNT(DISTINCT id_categoria)           AS categorias
            FROM Recetas WHERE id_usuario = ?";
    $stmt = $pdo->prepare($sql);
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

function eliminar_usuario($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM Usuarios WHERE id_usuario = ?");
    return $stmt->execute([$id]);
}