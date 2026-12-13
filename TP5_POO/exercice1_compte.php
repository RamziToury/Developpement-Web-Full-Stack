<?php
// TP 5 - Exercice 1 : classe Compte

class Compte
{
    private $num;
    private $solde;

    // Constructeur : initialise le numéro et le solde
    public function __construct($num, $solde)
    {
        $this->num = $num;
        $this->solde = $solde;
    }

    // Retire un montant du solde après vérification
    public function retirer($montant)
    {
        if ($montant <= 0) {
            echo "Compte " . $this->num . " : le montant a retirer doit etre positif<br>";
        } elseif ($montant > $this->solde) {
            echo "Compte " . $this->num . " : retrait de " . $montant . " impossible, solde insuffisant !<br>";
        } else {
            $this->solde -= $montant;
        }
    }

    // Ajoute un montant au solde
    public function verser($montant)
    {
        if ($montant <= 0) {
            echo "Compte " . $this->num . " : le montant a verser doit etre positif<br>";
        } else {
            $this->solde += $montant;
        }
    }

    // Retourne le numéro et le solde du compte dans une chaîne
    public function __toString()
    {
        return "Compte numero : " . $this->num . " | Solde : " . $this->solde . " DH";
    }
}

// 2. Compte C1 : numéro 11111, solde 2000
echo "<h3>Compte C1</h3>";

$c1 = new Compte(11111, 2000);
$c1->verser(1000);
$c1->retirer(2500);

echo $c1 . "<br>";

// 3. Compte C2 : numéro 22222, solde 30000
echo "<h3>Compte C2</h3>";

$c2 = new Compte(22222, 30000);
$c2->verser(2000);
$c2->retirer(40000);

echo $c2 . "<br>";
?>
