<?php
require_once "conexion.php";

$admin_id = $_GET["admin_id"] ?? "";
$buscar = trim($_GET["buscar"] ?? "");

if (empty($admin_id)) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Acceso denegado"
    ]);
    exit;
}

// Verificar en MySQL que quien consulta sea ADMIN y esté ACTIVO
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

if ($buscar !== "") {
    $sql = "SELECT id, nombre, email, rol, estado, creado_en
            FROM usuarios
            WHERE nombre LIKE :buscar OR email LIKE :buscar
            ORDER BY id DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':buscar' => "%" . $buscar . "%"]);
} else {
    $sql = "SELECT id, nombre, email, rol, estado, creado_en
            FROM usuarios
            ORDER BY id DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
}

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

http_response_code(200);
echo json_encode([
    "success" => true,
    "usuarios" => $usuarios
]);
?>
