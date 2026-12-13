<?php
// Connexion à la base de données MySQL avec PDO
// Paramètres par défaut de XAMPP : utilisateur root, sans mot de passe

$hote = "localhost";
$base = "tp4_etudiants";
$utilisateur = "root";
$motDePasse = "";

try {

    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $motDePasse
    );

    // Les erreurs SQL déclenchent des exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Les résultats sont retournés sous forme de tableaux associatifs
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Erreur de connexion a la base de donnees : " . htmlspecialchars($e->getMessage()));

}

// Liste des spécialités proposées dans les formulaires
$specialites = [
    "IA"            => "Intelligence Artificielle",
    "Cybersecurite" => "Cybersecurite",
    "Cloud"         => "Cloud Computing"
];
?>
