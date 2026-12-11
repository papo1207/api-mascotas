<?php
require_once "conexion.php";

function limpiar($valor)
{
    $valor = trim($valor);
    $valor = strip_tags($valor);
    $valor = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    return $valor;
}

$usuario_id = $_POST["usuario_id"] ?? "";
$tipo = $_POST["tipo"] ?? "";
$nombre = limpiar($_POST["nombre"] ?? "");
$especie = limpiar($_POST["especie"] ?? "");
$tamano = limpiar($_POST["tamano"] ?? "");
$ubicacion = limpiar($_POST["ubicacion"] ?? "");
$descripcion = limpiar($_POST["descripcion"] ?? "");
$fechaInput = $_POST["fecha"] ?? "";

if (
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

// Verificar que el usuario exista y esté ACTIVO
$sqlUser = "SELECT id FROM usuarios WHERE id = :id AND estado = 'ACTIVO' LIMIT 1";
$stmtUser = $conexion->prepare($sqlUser);
$stmtUser->execute([':id' => $usuario_id]);

if (!$stmtUser->fetch()) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Usuario no autorizado o suspendido"
    ]);
    exit;
}

$fecha = date("Y-m-d H:i:s", strtotime($fechaInput));
$rutaImagen = null;

// Procesar imagen si se envió archivo
if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
    $extension = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
    $permitidas = ["jpg", "jpeg", "png", "webp", "gif"];

    if (!in_array($extension, $permitidas)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Formato de imagen no permitido (usa jpg, png o webp)"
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

$sql = "INSERT INTO mascota
        (usuario_id, tipo, nombre, especie, tamano, ubicacion, descripcion, fecha, imagen, estatus)
        VALUES
        (:usuario_id, :tipo, :nombre, :especie, :tamano, :ubicacion, :descripcion, :fecha, :imagen, 'ACTIVO')";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':usuario_id' => $usuario_id,
    ':tipo' => $tipo,
    ':nombre' => $nombre,
    ':especie' => $especie,
    ':tamano' => $tamano,
    ':ubicacion' => $ubicacion,
    ':descripcion' => $descripcion,
    ':fecha' => $fecha,
    ':imagen' => $rutaImagen
]);

http_response_code(201);
echo json_encode([
    "success" => true,
    "message" => "Publicación creada correctamente"
]);
?>
