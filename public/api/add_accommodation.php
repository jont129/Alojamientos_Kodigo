<?php
require_once '../config/config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn() || isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$accommodation_id = $input['accommodation_id'] ?? null;

if (!$accommodation_id) {
    echo json_encode(['success' => false, 'message' => 'ID de alojamiento requerido']);
    exit;
}

try {
    // Check if accommodation exists
    $stmt = $pdo->prepare("SELECT id FROM accommodations WHERE id = ?");
    $stmt->execute([$accommodation_id]);

    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Alojamiento no encontrado']);
        exit;
    }

    // Add to user's accommodations
    $stmt = $pdo->prepare("INSERT INTO user_accommodations (user_id, accommodation_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $accommodation_id]);

    echo json_encode(['success' => true, 'message' => 'Alojamiento agregado exitosamente']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // Duplicate entry
        echo json_encode(['success' => false, 'message' => 'Este alojamiento ya está en tu lista']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al agregar el alojamiento']);
    }
}
?>