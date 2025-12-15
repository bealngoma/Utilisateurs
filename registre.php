<?php
header("Content-Type: application/json");
$pdo = new PDO("mysql:host=localhost;dbname=pharmacie", "root", "");

$data = json_decode(file_get_contents("php://input"), true);

$nom = $data['nom'];
$email = $data['email'];
$mot_de_passe = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
$stmt->execute([$nom, $email, $mot_de_passe]);

echo json_encode(["message" => "Utilisateur créé avec succès"]);
?>