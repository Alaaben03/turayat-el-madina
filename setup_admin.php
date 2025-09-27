<?php
require_once 'includes/db.php';

$username = 'admin';
$password = 'admin123';

// Create the hash properly
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->execute([$username, $hashed_password]);

echo "Admin user created successfully!<br>";
echo "Username: admin<br>";
echo "Password: admin123<br>";
echo "Hash: " . $hashed_password;
?>