<?php
require_once "conexion.php";

$admin_id = $_GET["admin_id"] ?? "";
$estatus = $_GET["estatus"] ?? "";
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

$sql = "SELECT m.*, u.nombre AS nombre_usuario, u.email AS email_usuario, u.estado AS estado_usuario
        FROM mascota m
        INNER JOIN usuarios u ON m.usuario_id = u.id
        WHERE 1=1";

$params = [];

if (in_array($estatus, ["ACTIVO", "RESUELTO", "ELIMINADO"])) {
    $sql .= " AND m.estatus = :estatus";
    $params[':estatus'] = $estatus;
}

if ($buscar !== "") {
    $sql .= " AND (m.nombre LIKE :buscar OR m.ubicacion LIKE :buscar OR u.nombre LIKE :buscar OR u.email LIKE :buscar)";
    $params[':buscar'] = "%" . $buscar . "%";
}

$sql .= " ORDER BY m.creado_en DESC, m.id DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$mascotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

http_response_code(200);
echo json_encode([
    "success" => true,
    "mascotas" => $mascotas
]);
?>
