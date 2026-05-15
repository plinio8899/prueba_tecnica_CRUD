<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$nombre   = trim($_POST['nombre'] ?? '');
$correo   = trim($_POST['correo'] ?? '');
$ciudad   = trim($_POST['ciudad'] ?? '');
$pais     = trim($_POST['pais'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');

if ($nombre === '' || $correo === '' || $ciudad === '' || $pais === '' || $telefono === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Correo electrónico inválido']);
    exit;
}

try {
    $pdo  = getConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO personas (nombre, correo, ciudad, pais, telefono) VALUES (:nombre, :correo, :ciudad, :pais, :telefono)'
    );
    $stmt->execute([
        ':nombre'   => $nombre,
        ':correo'   => $correo,
        ':ciudad'   => $ciudad,
        ':pais'     => $pais,
        ':telefono' => $telefono,
    ]);

    http_response_code(201);
    echo json_encode(['success' => true, 'message' => 'Registro creado exitosamente']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al crear el registro: ' . $e->getMessage()]);
}
