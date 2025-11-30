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
    // Remove from user's accommodations
    $stmt = $pdo->prepare("DELETE FROM user_accommodations WHERE user_id = ? AND accommodation_id = ?");
    $stmt->execute([$_SESSION['user_id'], $accommodation_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Alojamiento eliminado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Alojamiento no encontrado en tu lista']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar el alojamiento']);
}
?>