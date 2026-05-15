<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$_PUT = [];
parse_str(file_get_contents('php://input'), $_PUT);

$id       = (int) ($_PUT['id'] ?? 0);
$nombre   = trim($_PUT['nombre'] ?? '');
$correo   = trim($_PUT['correo'] ?? '');
$ciudad   = trim($_PUT['ciudad'] ?? '');
$pais     = trim($_PUT['pais'] ?? '');
$telefono = trim($_PUT['telefono'] ?? '');

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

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
        'UPDATE personas SET nombre = :nombre, correo = :correo, ciudad = :ciudad, pais = :pais, telefono = :telefono WHERE id = :id'
    );
    $stmt->execute([
        ':nombre'   => $nombre,
        ':correo'   => $correo,
        ':ciudad'   => $ciudad,
        ':pais'     => $pais,
        ':telefono' => $telefono,
        ':id'       => $id,
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Registro no encontrado o sin cambios']);
        exit;
    }

    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Registro actualizado exitosamente']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al actualizar el registro: ' . $e->getMessage()]);
}
