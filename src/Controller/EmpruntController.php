<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Form\EmpruntType;
use App\Repository\EmpruntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmpruntController extends AbstractController
{
    #[Route('/emprunts', name: 'emprunt_index')]
    public function index(EmpruntRepository $repository): Response
    {
        return $this->render('emprunt/index.html.twig', [
            'emprunts' => $repository->findBy([], ['dateEmprunt' => 'DESC']),
        ]);
    }

    #[Route('/emprunts/nouveau', name: 'emprunt_new')]
    public function new(Request $request, EmpruntRepository $repository, EntityManagerInterface $em): Response
    {
        $emprunt = (new Emprunt())->setDateEmprunt(new \DateTimeImmutable('today'));
        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        // Règles métier
        $materiel = $emprunt->getMateriel();
        if ($form->isSubmitted() && $materiel) {
            if ($materiel->getEtat() !== 'en_service') {
                $form->get('materiel')->addError(new FormError('Ce matériel est en réparation ou hors service.'));
            } elseif ($repository->findOneBy(['materiel' => $materiel, 'dateRetour' => null])) {
                $form->get('materiel')->addError(new FormError('Ce matériel est déjà emprunté.'));
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emprunt);
            $em->flush();
            $this->addFlash('success', 'Emprunt enregistré.');

            return $this->redirectToRoute('emprunt_index');
        }

        return $this->render('formulaire.html.twig', ['form' => $form, 'titre' => 'Nouvel emprunt']);
    }

    #[Route('/emprunts/{id}/retour', name: 'emprunt_retour', methods: ['POST'])]
    public function retour(Emprunt $emprunt, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('retour'.$emprunt->getId(), $request->request->getString('_token'))
            && $emprunt->getDateRetour() === null) {
            $emprunt->setDateRetour(new \DateTimeImmutable('today'));
            $em->flush();
            $this->addFlash('success', 'Retour enregistré.');
        } else {
            $this->addFlash('danger', 'Retour impossible.');
        }

        return $this->redirectToRoute('emprunt_index');
    }

    #[Route('/emprunts/retards', name: 'emprunt_retards')]
    public function retards(EmpruntRepository $repository): Response
    {
        return $this->render('emprunt/retards.html.twig', [
            'emprunts' => $repository->findRetards(),
        ]);
    }
}