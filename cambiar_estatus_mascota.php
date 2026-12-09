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

$id = $datos["id"] ?? "";
$usuario_id = $datos["usuario_id"] ?? "";
$estatus = $datos["estatus"] ?? "";

if (empty($id) || empty($usuario_id) || !in_array($estatus, ["ACTIVO", "RESUELTO", "ELIMINADO"])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Datos inválidos"
    ]);
    exit;
}

// Verificar usuario activo y su rol
$sqlUser = "SELECT id, rol, estado FROM usuarios WHERE id = :id LIMIT 1";
$stmtUser = $conexion->prepare($sqlUser);
$stmtUser->execute([':id' => $usuario_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user || $user["estado"] !== "ACTIVO") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Usuario no autorizado"
    ]);
    exit;
}

if ($user["rol"] === "ADMIN") {
    $sql = "UPDATE mascota SET estatus = :estatus WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':estatus' => $estatus,
        ':id' => $id
    ]);
} else {
    $sql = "UPDATE mascota SET estatus = :estatus WHERE id = :id AND usuario_id = :usuario_id";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':estatus' => $estatus,
        ':id' => $id,
        ':usuario_id' => $usuario_id
    ]);
}

http_response_code(200);
echo json_encode([
    "success" => true,
    "message" => "Estatus actualizado a " . $estatus
]);
?>
