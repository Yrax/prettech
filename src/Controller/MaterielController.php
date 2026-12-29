<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Repository\MaterielRepository;
use App\Repository\CategorieRepository;
use App\Form\MaterielType;
use Doctrine\ORM\EntityManagerInterface;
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

    #[Route('/materiels/nouveau', name: 'materiel_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        return $this->formulaire(new Materiel(), 'Nouveau matériel', $request, $em);
    }

    #[Route('/materiels/{id}/modifier', name: 'materiel_edit')]
    public function edit(Materiel $materiel, Request $request, EntityManagerInterface $em): Response
    {
        return $this->formulaire($materiel, 'Modifier le matériel', $request, $em);
    }

    private function formulaire(Materiel $materiel, string $titre, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($materiel);
            $em->flush();
            $this->addFlash('success', 'Matériel enregistré.');

            return $this->redirectToRoute('materiel_index');
        }

        return $this->render('formulaire.html.twig', ['form' => $form, 'titre' => $titre]);
    }

    #[Route('/materiels/{id}/supprimer', name: 'materiel_delete', methods: ['POST'])]
    public function delete(Materiel $materiel, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$materiel->getId(), $request->request->getString('_token'))) {
            $this->addFlash('danger', 'Jeton invalide.');
        } elseif (!$materiel->getEmprunts()->isEmpty()) {
            $this->addFlash('danger', 'Suppression impossible : ce matériel possède des emprunts.');
        } else {
            $em->remove($materiel);
            $em->flush();
            $this->addFlash('success', 'Matériel supprimé.');
        }

        return $this->redirectToRoute('materiel_index');
    }
}
