<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    private function donneesProduits()
    {
        return [
            1 => [
                'id' => 1,
                'nom' => 'Ordinateur portable',
                'categorie' => 'Ordinateurs',
                'description' => 'Ordinateur portable 15 pouces, processeur multicœur, 16 Go RAM et SSD 512 Go.',
                'prix' => 8500,
                'stock' => 10
            ],
            2 => [
                'id' => 2,
                'nom' => 'Souris sans fil',
                'categorie' => 'Peripheriques',
                'description' => 'Souris optique ergonomique sans fil 2.4 GHz avec autonomie prolongee.',
                'prix' => 150,
                'stock' => 25
            ],
            3 => [
                'id' => 3,
                'nom' => 'Clavier mecanique',
                'categorie' => 'Peripheriques',
                'description' => 'Clavier mecanique compact a frappe tactile et retroeclairage blanc.',
                'prix' => 450,
                'stock' => 0
            ],
            4 => [
                'id' => 4,
                'nom' => 'Ecran 24 pouces',
                'categorie' => 'Moniteurs',
                'description' => 'Moniteur Full HD IPS 24 pouces avec bords fins et entree HDMI.',
                'prix' => 1800,
                'stock' => 8
            ],
            5 => [
                'id' => 5,
                'nom' => 'Station d accueil USB-C',
                'categorie' => 'Accessoires',
                'description' => 'Station USB-C avec sortie HDMI, port Ethernet, ports USB et charge rapide.',
                'prix' => 1200,
                'stock' => 6
            ],
            6 => [
                'id' => 6,
                'nom' => 'Serveur mini rack',
                'categorie' => 'Infrastructure',
                'description' => 'Serveur compact adapte aux travaux pratiques reseau, virtualisation et stockage.',
                'prix' => 14500,
                'stock' => 2
            ]
        ];
    }

    public function accueil()
    {
        $titre = "Catalogue informatique";
        $ecole = "HESTIM";
        $formation = "3IIIA";
        $annee = "2026-2027";

        return view('accueil', [
            'titre' => $titre,
            'ecole' => $ecole,
            'formation' => $formation,
            'annee' => $annee
        ]);
    }

    public function produits(Request $request)
    {
        $produits = $this->donneesProduits();

        $colonnesAutorisees = ['nom', 'prix'];
        $ordresAutorises = ['asc', 'desc'];

        $tri = in_array($request->query('tri'), $colonnesAutorisees, true)
            ? $request->query('tri')
            : 'nom';

        $ordre = in_array($request->query('ordre'), $ordresAutorises, true)
            ? $request->query('ordre')
            : 'asc';

        usort($produits, function ($a, $b) use ($tri, $ordre) {
            if ($tri === 'prix') {
                $comparaison = $a['prix'] <=> $b['prix'];
            } else {
                $comparaison = strcasecmp($a['nom'], $b['nom']);
            }

            return $ordre === 'desc' ? -$comparaison : $comparaison;
        });

        return view('produits', [
            'produits' => $produits,
            'tri' => $tri,
            'ordre' => $ordre
        ]);
    }

    public function detail($id)
    {
        $produits = $this->donneesProduits();

        if (!isset($produits[$id])) {
            abort(404);
        }

        return view('detail', [
            'produit' => $produits[$id]
        ]);
    }

    public function apropos()
    {
        return view('apropos', [
            'titre' => 'A propos',
            'description' => 'Application de catalogue informatique developpee avec Laravel dans le cadre du module Developpement Web Full Stack (3IIIA - HESTIM).'
        ]);
    }
}