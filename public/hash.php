<?php
require_once '../App/Core/DbConnect.php';

$hash = password_hash('admin123', PASSWORD_BCRYPT);

$pdo = App\Core\DbConnect::getInstance();
$stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['Admin', 'CEFII', 'admin@cefii.fr', $hash, 'admin']);

echo "Créé ! Hash : " . $hash;