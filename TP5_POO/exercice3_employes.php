<?php
// TP 5 - Exercice 3 : gestion des employés avec l'héritage

// 1. Classe de base
class Employe
{
    protected string $nom;
    protected string $prenom;
    protected float $salaire;

    public function __construct(string $nom, string $prenom, float $salaire)
    {
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setSalaire($salaire);
    }

    // ----- Getters -----

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getSalaire(): float
    {
        return $this->salaire;
    }

    // ----- Setters avec validations -----

    public function setNom(string $nom): void
    {
        if (trim($nom) == "") {
            throw new InvalidArgumentException("Le nom ne doit pas etre vide");
        }

        $this->nom = trim($nom);
    }

    public function setPrenom(string $prenom): void
    {
        if (trim($prenom) == "") {
            throw new InvalidArgumentException("Le prenom ne doit pas etre vide");
        }

        $this->prenom = trim($prenom);
    }

    public function setSalaire(float $salaire): void
    {
        if ($salaire <= 0) {
            throw new InvalidArgumentException("Le salaire doit etre positif");
        }

        $this->salaire = $salaire;
    }

    // Retourne le salaire de base
    public function calculerSalaire(): float
    {
        return $this->salaire;
    }

    public function __toString(): string
    {
        return $this->prenom . " " . $this->nom .
            " | Salaire de base : " . $this->salaire . " DH" .
            " | Salaire calcule : " . $this->calculerSalaire() . " DH";
    }
}

// 2. Classe dérivée : Manager
class Manager extends Employe
{
    private string $domaine;

    public function __construct(string $nom, string $prenom, float $salaire, string $domaine)
    {
        parent::__construct($nom, $prenom, $salaire);
        $this->setDomaine($domaine);
    }

    public function getDomaine(): string
    {
        return $this->domaine;
    }

    public function setDomaine(string $domaine): void
    {
        if (trim($domaine) == "") {
            throw new InvalidArgumentException("Le domaine ne doit pas etre vide");
        }

        $this->domaine = trim($domaine);
    }

    // Salaire avec une augmentation de 15 %
    public function calculerSalaire(): float
    {
        return $this->salaire * 1.15;
    }

    public function __toString(): string
    {
        return "Manager : " . parent::__toString() . " | Domaine : " . $this->domaine;
    }
}

// 3. Classe dérivée : Developpeur
class Developpeur extends Employe
{
    private string $specialite;

    public function __construct(string $nom, string $prenom, float $salaire, string $specialite)
    {
        parent::__construct($nom, $prenom, $salaire);
        $this->setSpecialite($specialite);
    }

    public function getSpecialite(): string
    {
        return $this->specialite;
    }

    public function setSpecialite(string $specialite): void
    {
        if (trim($specialite) == "") {
            throw new InvalidArgumentException("La specialite ne doit pas etre vide");
        }

        $this->specialite = trim($specialite);
    }

    // Salaire avec une augmentation de 20 %
    public function calculerSalaire(): float
    {
        return $this->salaire * 1.20;
    }

    public function __toString(): string
    {
        return "Developpeur : " . parent::__toString() . " | Specialite : " . $this->specialite;
    }
}

// ----- Tests -----

$employe = new Employe("Alaoui", "Ahmed", 8000);
$manager = new Manager("Bennani", "Sara", 15000, "Ressources humaines");
$developpeur = new Developpeur("Idrissi", "Youssef", 12000, "Back-end PHP");

echo "Employe : " . $employe . "<br>";
echo $manager . "<br>";
echo $developpeur . "<br>";

// Polymorphisme : la même méthode donne un résultat différent selon la classe
echo "<h3>Masse salariale</h3>";

$employes = [$employe, $manager, $developpeur];
$total = 0;

foreach ($employes as $e) {
    echo $e->getPrenom() . " " . $e->getNom() . " : " . $e->calculerSalaire() . " DH<br>";
    $total += $e->calculerSalaire();
}

echo "Total : " . $total . " DH<br>";

// Setters
$developpeur->setSpecialite("Full Stack Laravel");
echo "Nouvelle specialite : " . $developpeur->getSpecialite() . "<br>";

// Validation : un salaire négatif est refusé
try {
    $employe->setSalaire(-500);
} catch (InvalidArgumentException $ex) {
    echo "Erreur : " . $ex->getMessage() . "<br>";
}
?>
