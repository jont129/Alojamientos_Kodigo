<?php
// Test admin password
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password\n";
echo "New Hash: $hash\n";

// Test verification with the hash from init.sql
$db_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
echo "\nDB Hash: $db_hash\n";
echo "Verification: " . (password_verify($password, $db_hash) ? 'SUCCESS' : 'FAILED') . "\n";
?>