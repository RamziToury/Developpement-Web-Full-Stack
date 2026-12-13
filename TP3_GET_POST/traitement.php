<?php
// Exercices 3 et 4 : traitement du formulaire d'inscription (POST)
// avec validation (empty) et affichage sécurisé (htmlspecialchars)

if (
    empty($_POST["nom"]) ||
    empty($_POST["prenom"]) ||
    empty($_POST["email"])
) {

    echo "Tous les champs sont obligatoires";
    echo "<br><a href=\"inscription.html\">Retour au formulaire</a>";

} else {

    $nom    = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email  = htmlspecialchars($_POST["email"]);

    echo "Inscription effectuee avec succes";
    echo "<br><br>";

    echo "Nom : " . $nom;
    echo "<br>";

    echo "Prenom : " . $prenom;
    echo "<br>";

    echo "Email : " . $email;

}
?>
