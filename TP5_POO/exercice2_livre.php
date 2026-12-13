<?php
// TP 5 - Exercice 2 : classe Livre

class Livre
{
    private string $titre;
    private string $auteur;
    private float $prix;
    private bool $disponible;

    // Constructeur : passe par les setters pour profiter des validations
    public function __construct(string $titre, string $auteur, float $prix, bool $disponible = true)
    {
        $this->setTitre($titre);
        $this->setAuteur($auteur);
        $this->setPrix($prix);
        $this->setDisponible($disponible);
    }

    // ----- Getters -----

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function getDisponible(): bool
    {
        return $this->disponible;
    }

    // ----- Setters avec validations -----

    public function setTitre(string $titre): void
    {
        if (trim($titre) == "") {
            throw new InvalidArgumentException("Le titre ne doit pas etre vide");
        }

        $this->titre = trim($titre);
    }

    public function setAuteur(string $auteur): void
    {
        if (trim($auteur) == "") {
            throw new InvalidArgumentException("L'auteur ne doit pas etre vide");
        }

        $this->auteur = trim($auteur);
    }

    public function setPrix(float $prix): void
    {
        if ($prix <= 0) {
            throw new InvalidArgumentException("Le prix doit etre positif");
        }

        $this->prix = $prix;
    }

    public function setDisponible(bool $disponible): void
    {
        $this->disponible = $disponible;
    }

    // ----- Autres méthodes -----

    // Marque le livre comme non disponible
    public function vendre(): void
    {
        if (!$this->disponible) {
            echo "Le livre \"" . $this->titre . "\" n'est deja plus disponible<br>";
        } else {
            $this->disponible = false;
        }
    }

    // Marque le livre comme disponible
    public function restituer(): void
    {
        $this->disponible = true;
    }

    public function __toString(): string
    {
        $etat = $this->disponible ? "Disponible" : "Non disponible";

        return "Titre : " . $this->titre .
            " | Auteur : " . $this->auteur .
            " | Prix : " . $this->prix . " DH" .
            " | Etat : " . $etat;
    }

    // Destructeur : message lors de la suppression de l'objet
    public function __destruct()
    {
        echo "Le livre \"" . $this->titre . "\" est supprime de la memoire<br>";
    }
}

// ----- Tests -----

$livre1 = new Livre("Le Petit Prince", "Antoine de Saint-Exupery", 85.5);
echo $livre1 . "<br>";

// Vente puis restitution
$livre1->vendre();
echo "Apres la vente : " . $livre1 . "<br>";

$livre1->vendre();

$livre1->restituer();
echo "Apres la restitution : " . $livre1 . "<br>";

// Modification avec les setters
$livre1->setPrix(99.9);
echo "Nouveau prix : " . $livre1->getPrix() . " DH<br>";

// Validation : un prix négatif est refusé
try {
    $livre1->setPrix(-20);
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . "<br>";
}

// Validation : un titre vide est refusé
try {
    $livre2 = new Livre("", "Inconnu", 50);
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . "<br>";
}

// Suppression explicite de l'objet : le destructeur est appelé
$livre3 = new Livre("L'Etranger", "Albert Camus", 60);
echo $livre3 . "<br>";
unset($livre3);

echo "Fin du script<br>";
// Le destructeur de $livre1 est appelé automatiquement à la fin du script
?>
