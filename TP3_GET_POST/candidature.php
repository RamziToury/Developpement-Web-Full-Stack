<?php
// Mini-projet : formulaire de candidature
// 1. vérifier que les champs obligatoires sont remplis
// 2. récupérer les données avec $_POST
// 3. utiliser htmlspecialchars()
// 4. afficher un résumé de la candidature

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

// La page doit être appelée par le formulaire
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "Veuillez passer par le <a href=\"candidature.html\">formulaire de candidature</a>.";
    exit;
}

// 1. Vérification des champs obligatoires
$erreurs = [];

if (empty($_POST["nom"])) {
    $erreurs[] = "Le nom est obligatoire";
}

if (empty($_POST["prenom"])) {
    $erreurs[] = "Le prenom est obligatoire";
}

if (empty($_POST["email"])) {
    $erreurs[] = "L'email est obligatoire";
} elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'email n'est pas valide";
}

if (empty($_POST["age"])) {
    $erreurs[] = "L'age est obligatoire";
} elseif (!is_numeric($_POST["age"]) || $_POST["age"] <= 0) {
    $erreurs[] = "L'age doit etre un nombre positif";
}

if (empty($_POST["specialite"]) || !isset($specialites[$_POST["specialite"]])) {
    $erreurs[] = "La specialite est obligatoire";
}

if (empty($_POST["niveau"]) || !isset($niveaux[$_POST["niveau"]])) {
    $erreurs[] = "Le niveau est obligatoire";
}

if (empty($_POST["motivation"])) {
    $erreurs[] = "Le message de motivation est obligatoire";
}

if (!empty($erreurs)) {

    echo "<h2>Candidature incomplete</h2>";

    foreach ($erreurs as $erreur) {
        echo $erreur . "<br>";
    }

    echo "<br><a href=\"candidature.html\">Retour au formulaire</a>";
    exit;
}

// 2 et 3. Récupération et sécurisation des données
$nom        = htmlspecialchars($_POST["nom"]);
$prenom     = htmlspecialchars($_POST["prenom"]);
$email      = htmlspecialchars($_POST["email"]);
$age        = htmlspecialchars($_POST["age"]);
$specialite = $specialites[$_POST["specialite"]];
$niveau     = $niveaux[$_POST["niveau"]];
$motivation = htmlspecialchars($_POST["motivation"]);

// 4. Résumé de la candidature
echo "<h2>Candidature recue avec succes</h2>";

echo "Nom : " . $prenom . " " . $nom . "<br>";
echo "Email : " . $email . "<br>";
echo "Age : " . $age . " ans<br>";
echo "Specialite : " . $specialite . "<br>";
echo "Niveau : " . $niveau . "<br>";

echo "<br>Competences :<br>";

if (isset($_POST["competences"]) && is_array($_POST["competences"])) {

    foreach ($_POST["competences"] as $competence) {
        echo htmlspecialchars($competence) . "<br>";
    }

} else {

    echo "Aucune competence selectionnee<br>";

}

echo "<br>Motivation :<br>";
echo nl2br($motivation);
?>
