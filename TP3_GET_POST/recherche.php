<?php
// GET avec un formulaire HTML

if (isset($_GET["q"]) && !empty($_GET["q"])) {

    $mot = htmlspecialchars($_GET["q"]);

    echo "Vous recherchez : " . $mot;

} else {

    echo "Veuillez saisir un mot-cle";

}
?>
