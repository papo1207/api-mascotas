<?php
require_once "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "JSON inválido"
    ]);
    exit;
}

$admin_id = $datos["admin_id"] ?? "";
$usuario_id = $datos["usuario_id"] ?? "";
$estado = $datos["estado"] ?? "";

if (empty($admin_id) || empty($usuario_id) || !in_array($estado, ["ACTIVO", "SUSPENDIDO"])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Datos inválidos"
    ]);
    exit;
}

// Verificar en MySQL que quien solicita sea ADMIN y esté ACTIVO
$sqlAdmin = "SELECT id FROM usuarios WHERE id = :id AND rol = 'ADMIN' AND estado = 'ACTIVO' LIMIT 1";
$stmtAdmin = $conexion->prepare($sqlAdmin);
$stmtAdmin->execute([':id' => $admin_id]);

if (!$stmtAdmin->fetch()) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "No tienes permisos de administrador"
    ]);
    exit;
}

if ((int)$admin_id === (int)$usuario_id) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "No puedes suspender tu propia cuenta"
    ]);
    exit;
}

$sql = "UPDATE usuarios SET estado = :estado WHERE id = :usuario_id";
$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':estado' => $estado,
    ':usuario_id' => $usuario_id
]);

http_response_code(200);
echo json_encode([
    "success" => true,
    "message" => "Estado del usuario actualizado a " . $estado
]);
?>
