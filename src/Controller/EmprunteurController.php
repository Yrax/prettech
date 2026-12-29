<?php

namespace App\Controller;

use App\Entity\Emprunteur;
use App\Form\EmprunteurType;
use App\Repository\EmprunteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmprunteurController extends AbstractController
{
    #[Route('/emprunteurs', name: 'emprunteur_index')]
    public function index(EmprunteurRepository $repository): Response
    {
        return $this->render('emprunteur/index.html.twig', ['emprunteurs' => $repository->findAll()]);
    }

    #[Route('/emprunteurs/nouveau', name: 'emprunteur_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $emprunteur = new Emprunteur();
        $form = $this->createForm(EmprunteurType::class, $emprunteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emprunteur);
            $em->flush();
            $this->addFlash('success', 'Emprunteur créé.');

            return $this->redirectToRoute('emprunteur_index');
        }

        return $this->render('formulaire.html.twig', ['form' => $form, 'titre' => 'Nouvel emprunteur']);
    }
}