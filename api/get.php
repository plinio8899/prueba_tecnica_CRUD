<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo  = getConnection();
    $stmt = $pdo->prepare('SELECT id, nombre, correo, ciudad, pais, telefono FROM personas WHERE id = :id');
    $stmt->execute([':id' => (int) $_GET['id']]);
    $row = $stmt->fetch();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Registro no encontrado']);
        exit;
    }

    http_response_code(200);
    echo json_encode(['success' => true, 'data' => $row]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al obtener el registro: ' . $e->getMessage()]);
}
