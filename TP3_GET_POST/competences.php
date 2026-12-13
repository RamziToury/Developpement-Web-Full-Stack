<?php
// Exercice 7 : plusieurs valeurs avec les cases à cocher

if (isset($_POST["competences"]) && is_array($_POST["competences"])) {

    echo "<h2>Competences selectionnees</h2>";

    foreach ($_POST["competences"] as $competence) {

        echo htmlspecialchars($competence) . "<br>";

    }

} else {

    echo "Aucune competence selectionnee";

}

echo "<br><a href=\"competences.html\">Retour</a>";
?>
