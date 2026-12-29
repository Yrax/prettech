<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    private const MATERIELS = [
        1 => ['id' => 1, 'reference' => 'PC-001', 'nom' => 'Ordinateur portable', 'description' => 'PC 15 pouces', 'dateAchat' => '2025-09-01', 'valeur' => 800, 'etat' => 'en_service', 'categorie' => 'Informatique'],
        2 => ['id' => 2, 'reference' => 'CAM-001', 'nom' => 'Caméra', 'description' => 'Caméra 4K', 'dateAchat' => '2024-03-15', 'valeur' => 450, 'etat' => 'en_reparation', 'categorie' => 'Vidéo'],
        3 => ['id' => 3, 'reference' => 'VP-001', 'nom' => 'Vidéoprojecteur', 'description' => 'Full HD', 'dateAchat' => '2023-01-10', 'valeur' => 600, 'etat' => 'en_service', 'categorie' => 'Vidéo'],
        4 => ['id' => 4, 'reference' => 'RES-001', 'nom' => 'Kit réseau', 'description' => 'Switch et câbles', 'dateAchat' => '2022-11-20', 'valeur' => 250, 'etat' => 'hors_service', 'categorie' => 'Réseau'],
        5 => ['id' => 5, 'reference' => 'PC-002', 'nom' => 'Ordinateur portable', 'description' => 'PC 14 pouces', 'dateAchat' => '2026-02-05', 'valeur' => 950, 'etat' => 'en_service', 'categorie' => 'Informatique'],
    ];

    #[Route('/materiels', name: 'materiel_index')]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => self::MATERIELS,
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $materiel = self::MATERIELS[$id] ?? throw $this->createNotFoundException('Matériel introuvable');

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}
