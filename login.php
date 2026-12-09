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

$email = trim($datos["email"] ?? "");
$password = $datos["password"] ?? "";

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Ingresa correo y contraseña"
    ]);
    exit;
}

$sql = "SELECT id, nombre, email, password, rol, estado
        FROM usuarios
        WHERE email = :email
        LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->execute([':email' => $email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario || !password_verify($password, $usuario["password"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Correo o contraseña incorrectos"
    ]);
    exit;
}

if ($usuario["estado"] !== "ACTIVO") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Tu cuenta está suspendida. Contacta al administrador."
    ]);
    exit;
}

http_response_code(200);
echo json_encode([
    "success" => true,
    "message" => "Inicio de sesión exitoso",
    "usuario" => [
        "id" => (int)$usuario["id"],
        "nombre" => $usuario["nombre"],
        "email" => $usuario["email"],
        "rol" => $usuario["rol"],
        "estado" => $usuario["estado"]
    ]
]);
?>
