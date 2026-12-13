<?php
// Exercice 6 : formulaire étudiant avec POST
// Le traitement affiche toutes les informations reçues

$specialites = [
    "IA"            => "Intelligence Artificielle",
    "Cybersecurite" => "Cybersecurite",
    "Cloud"         => "Cloud Computing"
];

$niveaux = [
    "1" => "1ere annee",
    "2" => "2eme annee",
    "3" => "3eme annee"
];

if (
    empty($_POST["nom"]) ||
    empty($_POST["prenom"]) ||
    empty($_POST["email"]) ||
    empty($_POST["age"]) ||
    empty($_POST["specialite"]) ||
    empty($_POST["niveau"])
) {

    echo "Tous les champs sont obligatoires";
    echo "<br><a href=\"formulaire_etudiant.html\">Retour au formulaire</a>";

} else {

    $nom        = htmlspecialchars($_POST["nom"]);
    $prenom     = htmlspecialchars($_POST["prenom"]);
    $email      = htmlspecialchars($_POST["email"]);
    $age        = htmlspecialchars($_POST["age"]);
    $specialite = $_POST["specialite"];
    $niveau     = $_POST["niveau"];

    // On affiche le libellé si la valeur est connue, sinon la valeur échappée
    $specialite = isset($specialites[$specialite]) ? $specialites[$specialite] : htmlspecialchars($specialite);
    $niveau     = isset($niveaux[$niveau]) ? $niveaux[$niveau] : htmlspecialchars($niveau);

    echo "<h2>Informations recues</h2>";

    echo "Nom : " . $nom . "<br>";
    echo "Prenom : " . $prenom . "<br>";
    echo "Email : " . $email . "<br>";
    echo "Age : " . $age . " ans<br>";
    echo "Specialite : " . $specialite . "<br>";
    echo "Niveau : " . $niveau;

}
?>
