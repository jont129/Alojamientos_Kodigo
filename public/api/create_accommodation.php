<?php
require_once '../config/config.php';

header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$title = trim($input['title'] ?? '');
$description = trim($input['description'] ?? '');
$location = trim($input['location'] ?? '');
$price = $input['price'] ?? null;
$image_url = trim($input['image_url'] ?? '');

// Validation
if (empty($title) || empty($location) || empty($price)) {
    echo json_encode(['success' => false, 'message' => 'Título, ubicación y precio son requeridos']);
    exit;
}

if (!is_numeric($price) || $price <= 0) {
    echo json_encode(['success' => false, 'message' => 'El precio debe ser un número positivo']);
    exit;
}

// Default image if not provided
if (empty($image_url)) {
    $image_url = 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800';
}

try {
    $stmt = $pdo->prepare("INSERT INTO accommodations (title, description, location, price, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $location, $price, $image_url]);

    echo json_encode([
        'success' => true,
        'message' => 'Alojamiento creado exitosamente',
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al crear el alojamiento']);
}
?>