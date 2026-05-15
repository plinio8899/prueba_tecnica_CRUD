<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {
    $pdo  = getConnection();
    $stmt = $pdo->query('SELECT id, nombre, correo, ciudad, pais, telefono, created_at FROM personas ORDER BY created_at ASC');
    $data = $stmt->fetchAll();

    http_response_code(200);
    echo json_encode(['success' => true, 'data' => $data]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al obtener los registros: ' . $e->getMessage()]);
}
