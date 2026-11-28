<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/conexion.php';

function responder(int $codigo, array $datos): never {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(405, ['ok' => false, 'mensaje' => 'Método no permitido.']);
$entrada = json_decode(file_get_contents('php://input'), true);
if (!is_array($entrada)) $entrada = $_POST;
$correo = strtolower(trim((string)($entrada['correo'] ?? '')));
$contrasena = (string)($entrada['contrasena'] ?? '');
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $contrasena === '') {
    responder(422, ['ok' => false, 'mensaje' => 'Ingresa un correo y una contraseña válidos.']);
}

$consulta = $pdo->prepare('SELECT id_documento, nombre, apellido, correo, contrasena, rol FROM usuario WHERE correo = :correo LIMIT 1');
$consulta->execute(['correo' => $correo]);
$usuario = $consulta->fetch();
if (!$usuario) responder(401, ['ok' => false, 'mensaje' => 'Correo o contraseña incorrectos.']);

$guardada = (string)$usuario['contrasena'];
$valida = password_verify($contrasena, $guardada);
// Compatibilidad temporal con los usuarios de prueba del SQL original, que tienen contraseñas sin hash.
// Tras un inicio válido, su contraseña se reemplaza inmediatamente por un hash seguro.
if (!$valida && !str_starts_with($guardada, '$2y$') && !str_starts_with($guardada, '$argon2')) {
    if (hash_equals($guardada, $contrasena)) {
        $valida = true;
        $nuevoHash = password_hash($contrasena, PASSWORD_DEFAULT);
        $actualizar = $pdo->prepare('UPDATE usuario SET contrasena = :hash WHERE id_documento = :id');
        $actualizar->execute(['hash' => $nuevoHash, 'id' => $usuario['id_documento']]);
    }
}
if (!$valida) responder(401, ['ok' => false, 'mensaje' => 'Correo o contraseña incorrectos.']);

session_regenerate_id(true);
$_SESSION['usuario'] = [
    'id' => (int)$usuario['id_documento'],
    'name' => trim($usuario['nombre'] . ' ' . ($usuario['apellido'] ?? '')),
    'email' => $usuario['correo'],
    'role' => $usuario['rol'],
];
responder(200, ['ok' => true, 'mensaje' => 'Inicio de sesión correcto.', 'usuario' => $_SESSION['usuario']]);
