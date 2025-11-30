<?php
require_once '../config/config.php';

// Get all accommodations
$stmt = $pdo->query("SELECT * FROM accommodations ORDER BY created_at DESC");
$accommodations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alojamientos - Encuentra tu lugar perfecto</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="logo">🏠 Alojamientos</div>
            <div class="nav-links">
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo isAdmin() ? 'admin.php' : 'dashboard.php'; ?>">Mi Cuenta</a>
                    <a href="logout.php">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="login.php">Iniciar Sesión</a>
                    <a href="register.php" class="btn btn-primary">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero fade-in">
            <h1>Encuentra tu Alojamiento Perfecto</h1>
            <p>Descubre los mejores lugares para hospedarte en destinos increíbles</p>
            <?php if (!isLoggedIn()): ?>
                <div style="margin-top: 2rem;">
                    <a href="register.php" class="btn btn-primary" style="margin-right: 1rem;">Comenzar Ahora</a>
                    <a href="login.php" class="btn btn-secondary">Iniciar Sesión</a>
                </div>
            <?php endif; ?>
        </div>

        <h2 class="section-title">Alojamientos Disponibles</h2>

        <div class="cards-grid">
            <?php foreach ($accommodations as $accommodation): ?>
                <div class="card fade-in">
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

                        <?php if (isLoggedIn() && !isAdmin()): ?>
                            <div class="card-actions">
                                <button onclick="addToMyAccommodations(<?php echo $accommodation['id']; ?>)"
                                    class="btn btn-primary" style="width: 100%;">
                                    Agregar a Mi Lista
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($accommodations)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">🏠</div>
                <h3>No hay alojamientos disponibles</h3>
                <p>Vuelve pronto para ver nuevas opciones</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function addToMyAccommodations(accommodationId) {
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
                        alert('¡Alojamiento agregado a tu lista!');
                    } else {
                        alert(data.message || 'Error al agregar el alojamiento');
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