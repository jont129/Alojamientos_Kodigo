<?php
// Database setup script
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conectado a MySQL exitosamente.\n";

    // Read and execute SQL file
    $sql = file_get_contents(__DIR__ . '/database/init.sql');

    // Split by semicolons and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }

    echo "Base de datos inicializada exitosamente!\n";
    echo "Puedes iniciar sesión con:\n";
    echo "  Email: admin@admin.com\n";
    echo "  Contraseña: admin123\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
?>