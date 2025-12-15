<?php
header("Content-Type: application/json");
$pdo = new PDO("mysql:host=localhost;dbname=pharmacie", "root", "");

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$mot_de_passe = $data['mot_de_passe'];

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
    echo json_encode([
        "message" => "Connexion réussie",
        "utilisateur" => [
            "id" => $user['id'],
            "nom" => $user['nom'],
            "email" => $user['email'],
            "role" => $user['role']
        ]
    ]);
} else {
    echo json_encode(["message" => "Email ou mot de passe incorrect"]);
}
?>