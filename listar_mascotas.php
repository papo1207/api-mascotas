<?php
require_once "conexion.php";

$tipo = $_GET["tipo"] ?? "";
$buscar = trim($_GET["buscar"] ?? "");

$sql = "SELECT m.*, u.nombre AS nombre_usuario
        FROM mascota m
        INNER JOIN usuarios u ON m.usuario_id = u.id
        WHERE m.estatus = 'ACTIVO' AND u.estado = 'ACTIVO'";

$params = [];

if ($tipo === "PERDIDO" || $tipo === "ADOPCION") {
    $sql .= " AND m.tipo = :tipo";
    $params[':tipo'] = $tipo;
}

if ($buscar !== "") {
    $sql .= " AND (m.nombre LIKE :buscar OR m.ubicacion LIKE :buscar OR m.especie LIKE :buscar OR m.descripcion LIKE :buscar)";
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
