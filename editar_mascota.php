<?php
require_once "conexion.php";

function limpiar($valor)
{
    $valor = trim($valor);
    $valor = strip_tags($valor);
    $valor = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    return $valor;
}

$id = $_POST["id"] ?? "";
$usuario_id = $_POST["usuario_id"] ?? "";
$tipo = $_POST["tipo"] ?? "";
$nombre = limpiar($_POST["nombre"] ?? "");
$especie = limpiar($_POST["especie"] ?? "");
$tamano = limpiar($_POST["tamano"] ?? "");
$ubicacion = limpiar($_POST["ubicacion"] ?? "");
$descripcion = limpiar($_POST["descripcion"] ?? "");
$fechaInput = $_POST["fecha"] ?? "";

if (
    empty($id) ||
    empty($usuario_id) ||
    !in_array($tipo, ["PERDIDO", "ADOPCION"]) ||
    empty($nombre) ||
    empty($especie) ||
    empty($tamano) ||
    empty($ubicacion) ||
    empty($descripcion) ||
    empty($fechaInput)
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Completa todos los campos obligatorios"
    ]);
    exit;
}

// Verificar usuario activo y que la publicación sea suya
$sqlCheck = "SELECT m.id, m.imagen
             FROM mascota m
             INNER JOIN usuarios u ON m.usuario_id = u.id
             WHERE m.id = :id AND m.usuario_id = :usuario_id AND u.estado = 'ACTIVO'
             LIMIT 1";
$stmtCheck = $conexion->prepare($sqlCheck);
$stmtCheck->execute([
    ':id' => $id,
    ':usuario_id' => $usuario_id
]);
$actual = $stmtCheck->fetch(PDO::FETCH_ASSOC);

if (!$actual) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "No tienes permiso para editar esta publicación"
    ]);
    exit;
}

$fecha = date("Y-m-d H:i:s", strtotime($fechaInput));
$rutaImagen = $actual["imagen"];

if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
    $extension = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
    $permitidas = ["jpg", "jpeg", "png", "webp", "gif"];

    if (!in_array($extension, $permitidas)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Formato de imagen no permitido"
        ]);
        exit;
    }

    if (!is_dir(__DIR__ . "/uploads")) {
        mkdir(__DIR__ . "/uploads", 0777, true);
    }

    $nombreArchivo = uniqid("mascota_") . "." . $extension;
    $destino = __DIR__ . "/uploads/" . $nombreArchivo;

    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $destino)) {
        $rutaImagen = "uploads/" . $nombreArchivo;
    }
}

$sql = "UPDATE mascota
        SET tipo = :tipo,
            nombre = :nombre,
            especie = :especie,
            tamano = :tamano,
            ubicacion = :ubicacion,
            descripcion = :descripcion,
            fecha = :fecha,
            imagen = :imagen
        WHERE id = :id AND usuario_id = :usuario_id";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':tipo' => $tipo,
    ':nombre' => $nombre,
    ':especie' => $especie,
    ':tamano' => $tamano,
    ':ubicacion' => $ubicacion,
    ':descripcion' => $descripcion,
    ':fecha' => $fecha,
    ':imagen' => $rutaImagen,
    ':id' => $id,
    ':usuario_id' => $usuario_id
]);

http_response_code(200);
echo json_encode([
    "success" => true,
    "message" => "Publicación actualizada correctamente"
]);
?>
