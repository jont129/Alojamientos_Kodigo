<?php
require_once '../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('index.php');
}

// Get all accommodations
$stmt = $pdo->query("SELECT * FROM accommodations ORDER BY created_at DESC");
$accommodations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Alojamientos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="logo">🏠 Alojamientos Admin</div>
            <div class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="admin.php">Panel Admin</a>
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header fade-in">
            <div>
                <h1>Panel de Administración 👨‍💼</h1>
                <p style="color: var(--text-secondary);">Gestiona los alojamientos del sistema</p>
            </div>
        </div>

        <!-- Create Accommodation Form -->
        <div class="form-container" style="max-width: 800px; margin: 2rem auto;">
            <h2 class="form-title">Crear Nuevo Alojamiento</h2>

            <div id="formMessage"></div>

            <form id="createAccommodationForm">
                <div class="form-group">
                    <label for="title">Título *</label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="location">Ubicación *</label>
                    <input type="text" id="location" name="location" required>
                </div>

                <div class="form-group">
                    <label for="price">Precio por Noche (USD) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="description">Descripción</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label for="image_url">URL de Imagen</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://ejemplo.com/imagen.jpg">
                    <small style="color: var(--text-muted);">Opcional - Se usará una imagen por defecto si se deja
                        vacío</small>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    ➕ Crear Alojamiento
                </button>
            </form>
        </div>

        <!-- All Accommodations List -->
        <h2 class="section-title" style="margin-top: 4rem;">Todos los Alojamientos</h2>

        <div class="alert alert-info">
            ℹ️ Como administrador, puedes crear nuevos alojamientos pero no eliminarlos.
        </div>

        <div class="cards-grid" id="accommodationsList">
            <?php if (empty($accommodations)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <div class="empty-state-icon">🏠</div>
                    <h3>No hay alojamientos en el sistema</h3>
                    <p>Crea el primer alojamiento usando el formulario arriba</p>
                </div>
            <?php else: ?>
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
                            <div
                                style="margin-top: 1rem; padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: var(--border-radius); color: var(--text-muted); font-size: 0.875rem;">
                                📅 Creado: <?php echo date('d/m/Y', strtotime($accommodation['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.getElementById('createAccommodationForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = {
                title: document.getElementById('title').value,
                location: document.getElementById('location').value,
                price: document.getElementById('price').value,
                description: document.getElementById('description').value,
                image_url: document.getElementById('image_url').value
            };

            fetch('api/create_accommodation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
                .then(response => response.json())
                .then(data => {
                    const messageDiv = document.getElementById('formMessage');

                    if (data.success) {
                        messageDiv.innerHTML = '<div class="alert alert-success">✅ ' + data.message + '</div>';
                        document.getElementById('createAccommodationForm').reset();

                        // Reload page after 1.5 seconds to show new accommodation
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        messageDiv.innerHTML = '<div class="alert alert-error">❌ ' + data.message + '</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('formMessage').innerHTML =
                        '<div class="alert alert-error">❌ Error al procesar la solicitud</div>';
                });
        });
    </script>
</body>

</html>