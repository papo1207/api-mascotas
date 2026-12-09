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

function limpiar($valor)
{
    $valor = trim($valor);
    $valor = strip_tags($valor);
    $valor = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    return $valor;
}

$nombre = limpiar($datos["nombre"] ?? "");
$email = limpiar($datos["email"] ?? "");
$password = $datos["password"] ?? "";

if (empty($nombre) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Todos los campos son obligatorios"
    ]);
    exit;
}

$sql = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->execute([':email' => $email]);

if ($stmt->fetch()) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "El correo ya está registrado"
    ]);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios (nombre, email, password, rol, estado)
        VALUES (:nombre, :email, :password, 'USER', 'ACTIVO')";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':nombre' => $nombre,
    ':email' => $email,
    ':password' => $passwordHash
]);

http_response_code(201);
echo json_encode([
    "success" => true,
    "message" => "Usuario registrado correctamente"
]);
?>
