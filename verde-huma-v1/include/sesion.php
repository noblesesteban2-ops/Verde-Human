<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
if (isset($_SESSION['usuario'])) {
    echo json_encode(['ok' => true, 'usuario' => $_SESSION['usuario']], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['ok' => true, 'usuario' => null], JSON_UNESCAPED_UNICODE);
}
