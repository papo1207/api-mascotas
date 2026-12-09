<?php
require_once "conexion.php";

$usuario_id = $_GET["usuario_id"] ?? "";

if (empty($usuario_id)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Falta el ID de usuario"
    ]);
    exit;
}

// Verificar que el usuario siga activo
$sqlUser = "SELECT id, estado FROM usuarios WHERE id = :id LIMIT 1";
$stmtUser = $conexion->prepare($sqlUser);
$stmtUser->execute([':id' => $usuario_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user || $user["estado"] !== "ACTIVO") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Tu cuenta no está activa"
    ]);
    exit;
}

$sql = "SELECT *
        FROM mascota
        WHERE usuario_id = :usuario_id AND estatus != 'ELIMINADO'
        ORDER BY creado_en DESC, id DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute([':usuario_id' => $usuario_id]);
$mascotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

http_response_code(200);
echo json_encode([
    "success" => true,
    "mascotas" => $mascotas
]);
?>
