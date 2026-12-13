<?php
// GET avec un lien HTML (voir index.html)

if (isset($_GET["id"])) {

    $id = htmlspecialchars($_GET["id"]);

    echo "Profil de l'etudiant numero : " . $id;

} else {

    echo "Aucun etudiant selectionne";

}

echo "<br><a href=\"index.html\">Retour a la liste</a>";
?>
