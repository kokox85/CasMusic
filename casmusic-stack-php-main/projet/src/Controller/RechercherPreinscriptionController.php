<?php

namespace App\Controller;

use App\Repository\InscriptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RechercherPreinscriptionController extends AbstractController
{
    #[Route('/rechercher_preinscription', name: 'app_rechercher_preinscription')]
    public function index(InscriptionRepository $inscriptionRepository): Response
    {
        // Récupérer toutes les inscriptions, triées par date de création (plus récentes en premier)
        $inscriptions = $inscriptionRepository->findBy([], ['date_creation' => 'DESC']);

        return $this->render('rechercher_preinscription/index.html.twig', [
            'inscriptions' => $inscriptions,
        ]);
    }

    #[Route('/preinscription/valider/{id}', name: 'app_preinscription_valider')]
    public function valider(int $id, InscriptionRepository $inscriptionRepository, EntityManagerInterface $em): Response
    {
        $inscription = $inscriptionRepository->find($id);
        
        if (!$inscription) {
            $this->addFlash('error', 'Préinscription non trouvée.');
            return $this->redirectToRoute('app_rechercher_preinscription');
        }

        $inscription->setStatut('validee');
        $em->flush();

        $this->addFlash('success', 'Préinscription validée avec succès.');
        return $this->redirectToRoute('app_rechercher_preinscription');
    }

    #[Route('/preinscription/refuser/{id}', name: 'app_preinscription_refuser')]
    public function refuser(int $id, InscriptionRepository $inscriptionRepository, EntityManagerInterface $em): Response
    {
        $inscription = $inscriptionRepository->find($id);
        
        if (!$inscription) {
            $this->addFlash('error', 'Préinscription non trouvée.');
            return $this->redirectToRoute('app_rechercher_preinscription');
        }

        $inscription->setStatut('refusee');
        $em->flush();

        $this->addFlash('warning', 'Préinscription refusée.');
        return $this->redirectToRoute('app_rechercher_preinscription');
    }
}
