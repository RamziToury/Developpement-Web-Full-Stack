<?php
// Exercice 5 : calculatrice avec GET
// Ajouts demandés : la division + le cas où le deuxième nombre vaut 0

if (isset($_GET["n1"]) && isset($_GET["n2"])) {

    if (!is_numeric($_GET["n1"]) || !is_numeric($_GET["n2"])) {

        echo "Veuillez saisir deux nombres valides";

    } else {

        $n1 = $_GET["n1"] + 0;
        $n2 = $_GET["n2"] + 0;

        echo "Somme : " . ($n1 + $n2);
        echo "<br>";

        echo "Difference : " . ($n1 - $n2);
        echo "<br>";

        echo "Produit : " . ($n1 * $n2);
        echo "<br>";

        if ($n2 == 0) {

            echo "Division : impossible (division par zero)";

        } else {

            echo "Division : " . ($n1 / $n2);

        }

    }

} else {

    echo "Les deux nombres sont obligatoires";

}

echo "<br><br><a href=\"calculatrice.html\">Nouveau calcul</a>";
?>
