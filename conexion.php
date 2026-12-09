<?php
// Cabeceras CORS para permitir peticiones desde Ionic en el navegador
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Responder de inmediato a las peticiones preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = "bnc9kvbwi0sl3ri2zwm1-mysql.services.clever-cloud.com";
$dbname = "bnc9kvbwi0sl3ri2zwm1";
$user = "uw6gb1amco80wbbn";
$password = "yZ8nisBhWlW4iXBI0QO";
$port = "20729";

try {
    $conexion = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error de conexión: " . $e->getMessage()
    ]);
    exit();
}
?>