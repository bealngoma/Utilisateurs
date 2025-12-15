<?php
header("Content-Type: application/json");
$pdo = new PDO("mysql:host=localhost;dbname=pharmacie", "root", "");

$stmt = $pdo->query("SELECT id, nom, email, role, date_creation FROM utilisateurs");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($users);
?>