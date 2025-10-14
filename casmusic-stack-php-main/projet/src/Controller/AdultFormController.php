<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Inscription;
use App\Entity\Eleve;
use App\Entity\ResponsableLegal;
use App\Form\EleveType;
use App\Form\AdultType;
use Symfony\Component\HttpFoundation\Request;

final class AdultFormController extends AbstractController
{
    #[Route('/formAdult', name: 'app_formAdult')]
    public function formAdult(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inscription = new Inscription();
        $form = $this->createForm(\App\Form\AdultType::class, $inscription);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $anneeScolaire = (new \DateTime())->format('Y'); // ou le format souhaité
            $inscription->setAnneeScolaire($anneeScolaire);
            $inscription->setDateInscription(new \DateTime('now'));

            // Persiste l'élève lié
            $eleve = $inscription->getEleve();
            $entityManager->persist($eleve);
            // Persiste l'inscription
            $entityManager->persist($inscription);
            $entityManager->flush();
            return $this->redirectToRoute('app_home');
        }

        // Affiche le formulaire (avec les erreurs si invalide)
        return $this->render('casmusic_controller/formAdult.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
