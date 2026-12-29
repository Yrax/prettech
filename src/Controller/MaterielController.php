<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Repository\MaterielRepository;
use App\Repository\CategorieRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'materiel_index')]
    public function index(Request $request, MaterielRepository $repository, CategorieRepository $categories): Response
    {
        $motCle = trim($request->query->getString('q'));
        $categorie = (int) $request->query->getString('categorie');
        $etat = $request->query->getString('etat');

        return $this->render('materiel/index.html.twig', [
            'materiels' => $repository->findByFilters($motCle, $categorie, $etat),
            'categories' => $categories->countMateriels(),
            'q' => $motCle,
            'categorie' => $categorie,
            'etat' => $etat,
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}
