<?php
require_once "conexion.php";

$id = $_GET["id"] ?? "";

if (empty($id)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Falta el ID de la publicación"
    ]);
    exit;
}

$sql = "SELECT * FROM mascota WHERE id = :id LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->execute([':id' => $id]);
$mascota = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mascota) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Publicación no encontrada"
    ]);
    exit;
}

http_response_code(200);
echo json_encode([
    "success" => true,
    "mascota" => $mascota
]);
?>
