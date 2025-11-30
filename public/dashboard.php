<?php
require_once '../config/config.php';

// Check if user is logged in
if (!isLoggedIn() || isAdmin()) {
    redirect('index.php');
}

// Get user's accommodations
$stmt = $pdo->prepare("
    SELECT a.*, ua.added_at 
    FROM accommodations a
    INNER JOIN user_accommodations ua ON a.id = ua.accommodation_id
    WHERE ua.user_id = ?
    ORDER BY ua.added_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$myAccommodations = $stmt->fetchAll();

// Get available accommodations (not in user's list)
$stmt = $pdo->prepare("
    SELECT * FROM accommodations 
    WHERE id NOT IN (
        SELECT accommodation_id FROM user_accommodations WHERE user_id = ?
    )
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$availableAccommodations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Dashboard - Alojamientos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="logo">🏠 Alojamientos</div>
            <div class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="dashboard.php">Mi Cuenta</a>
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header fade-in">
            <div>
                <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h1>
                <p style="color: var(--text-secondary);">Gestiona tus alojamientos favoritos</p>
            </div>
        </div>

        <!-- My Accommodations Section -->
        <h2 class="section-title">Mis Alojamientos Seleccionados</h2>

        <div class="cards-grid" id="myAccommodations">
            <?php if (empty($myAccommodations)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <div class="empty-state-icon">📋</div>
                    <h3>No tienes alojamientos seleccionados</h3>
                    <p>Explora los alojamientos disponibles abajo y agrégalos a tu lista</p>
                </div>
            <?php else: ?>
                <?php foreach ($myAccommodations as $accommodation): ?>
                    <div class="card fade-in" id="my-accommodation-<?php echo $accommodation['id']; ?>">
                        <img src="<?php echo htmlspecialchars($accommodation['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($accommodation['title']); ?>" class="card-image"
                            onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800'">
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($accommodation['title']); ?></h3>
                            <div class="card-location">
                                📍 <?php echo htmlspecialchars($accommodation['location']); ?>
                            </div>
                            <div class="card-price">$<?php echo number_format($accommodation['price'], 2); ?> <span
                                    style="font-size: 1rem; color: var(--text-muted);">/ noche</span></div>
                            <p class="card-description"><?php echo htmlspecialchars($accommodation['description']); ?></p>
                            <div class="card-actions">
                                <button onclick="removeAccommodation(<?php echo $accommodation['id']; ?>)"
                                    class="btn btn-danger" style="width: 100%;">
                                    🗑️ Eliminar de Mi Lista
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Available Accommodations Section -->
        <h2 class="section-title" style="margin-top: 4rem;">Explorar Más Alojamientos</h2>

        <div class="cards-grid" id="availableAccommodations">
            <?php if (empty($availableAccommodations)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <div class="empty-state-icon">✅</div>
                    <h3>¡Has agregado todos los alojamientos disponibles!</h3>
                </div>
            <?php else: ?>
                <?php foreach ($availableAccommodations as $accommodation): ?>
                    <div class="card fade-in" id="available-accommodation-<?php echo $accommodation['id']; ?>">
                        <img src="<?php echo htmlspecialchars($accommodation['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($accommodation['title']); ?>" class="card-image"
                            onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800'">
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($accommodation['title']); ?></h3>
                            <div class="card-location">
                                📍 <?php echo htmlspecialchars($accommodation['location']); ?>
                            </div>
                            <div class="card-price">$<?php echo number_format($accommodation['price'], 2); ?> <span
                                    style="font-size: 1rem; color: var(--text-muted);">/ noche</span></div>
                            <p class="card-description"><?php echo htmlspecialchars($accommodation['description']); ?></p>
                            <div class="card-actions">
                                <button onclick="addAccommodation(<?php echo $accommodation['id']; ?>)" class="btn btn-success"
                                    style="width: 100%;">
                                    ➕ Agregar a Mi Lista
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function addAccommodation(accommodationId) {
            fetch('api/add_accommodation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ accommodation_id: accommodationId })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error al agregar el alojamiento');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al procesar la solicitud');
                });
        }

        function removeAccommodation(accommodationId) {
            if (!confirm('¿Estás seguro de que quieres eliminar este alojamiento de tu lista?')) {
                return;
            }

            fetch('api/remove_accommodation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ accommodation_id: accommodationId })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error al eliminar el alojamiento');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al procesar la solicitud');
                });
        }
    </script>
</body>

</html>