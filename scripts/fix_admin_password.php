<?php
require_once 'config/config.php';

// Generate new password hash for admin
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Update admin password
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@admin.com'");
$stmt->execute([$hash]);

echo "Admin password updated successfully!\n";
echo "Email: admin@admin.com\n";
echo "Password: admin123\n";
?>