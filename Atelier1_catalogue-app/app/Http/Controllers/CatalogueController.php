<?php

namespace App\Http\Controllers;

class CatalogueController extends Controller
{
    /**
     * Liste des produits du catalogue.
     * Les produits sont stockés dans un tableau PHP (pas de base de données dans cet atelier).
     * La clé du tableau correspond à l'identifiant du produit.
     */
    private function listeProduits(): array
    {
        return [
            1 => [
                'id' => 1,
                'nom' => 'Ordinateur portable',
                'categorie' => 'Ordinateurs',
                'description' => 'Ordinateur portable 15 pouces, 16 Go de RAM et SSD de 512 Go.',
                'prix' => 8500,
                'stock' => 10,
            ],
            2 => [
                'id' => 2,
                'nom' => 'Souris sans fil',
                'categorie' => 'Peripheriques',
                'description' => 'Souris optique sans fil avec recepteur USB.',
                'prix' => 150,
                'stock' => 25,
            ],
            3 => [
                'id' => 3,
                'nom' => 'Clavier mecanique',
                'categorie' => 'Peripheriques',
                'description' => 'Clavier mecanique retroeclaire, disposition AZERTY.',
                'prix' => 450,
                'stock' => 0,
            ],
            4 => [
                'id' => 4,
                'nom' => 'Ecran 24 pouces',
                'categorie' => 'Ecrans',
                'description' => 'Ecran Full HD 24 pouces, dalle IPS, 75 Hz.',
                'prix' => 1800,
                'stock' => 8,
            ],
            5 => [
                'id' => 5,
                'nom' => 'Imprimante laser',
                'categorie' => 'Impression',
                'description' => 'Imprimante laser monochrome avec Wi-Fi et recto verso.',
                'prix' => 2200,
                'stock' => 4,
            ],
            6 => [
                'id' => 6,
                'nom' => 'Disque SSD 1 To',
                'categorie' => 'Stockage',
                'description' => 'Disque SSD NVMe de 1 To pour ordinateur portable ou fixe.',
                'prix' => 900,
                'stock' => 15,
            ],
            7 => [
                'id' => 7,
                'nom' => 'Station de travail',
                'categorie' => 'Ordinateurs',
                'description' => 'Station de travail pour le calcul et le rendu 3D, 64 Go de RAM.',
                'prix' => 24000,
                'stock' => 2,
            ],
        ];
    }

    public function accueil()
    {
        $titre = "Catalogue informatique";
        $ecole = "HESTIM";
        $formation = "3IIR";
        $annee = "2026/2027";

        return view('accueil', [
            'titre' => $titre,
            'ecole' => $ecole,
            'formation' => $formation,
            'annee' => $annee,
        ]);
    }

    public function produits()
    {
        return view('produits', [
            'produits' => $this->listeProduits(),
        ]);
    }

    public function detail($id)
    {
        $produits = $this->listeProduits();

        if (!isset($produits[$id])) {
            abort(404);
        }

        return view('detail', [
            'produit' => $produits[$id],
        ]);
    }

    public function apropos()
    {
        return view('apropos', [
            'technologies' => ['PHP', 'Laravel', 'Blade', 'HTML', 'CSS'],
        ]);
    }
}
