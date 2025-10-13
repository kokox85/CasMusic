<?php

namespace App\Controller;

use App\Entity\Inscription;
use App\Entity\Eleve;
use App\Entity\ResponsableLegal;
use App\Form\EnfantType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EnfantFromController extends AbstractController
{
    #[Route('/formEnfant', name: 'formEnfant')]
    public function inscrire(Request $request, ManagerRegistry $doctrine): Response
    {
        // 1️⃣ Création des entités principales
        $inscription = new Inscription();
        $inscription->setDateCreation(new \DateTime());
        $inscription->setDateInscription(new \DateTime());
        $inscription->setStatut('en_attente');
        $inscription->setAnneeScolaire(date('Y') . '-' . (date('Y') + 1));

        // 2️⃣ Création du formulaire lié à l'entité Inscription
        $form = $this->createForm(EnfantType::class, $inscription);
        $form->handleRequest($request);

        // 3️⃣ Vérification de la soumission et de la validité du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();

            // 4️⃣ Récupération des entités liées
            $eleve = $inscription->getEleve();
            $responsable = $inscription->getResponsableLegal();

            // 5️⃣ Vérification et persistance de l'élève
            if ($eleve instanceof Eleve) {
                $eleve->setMineur(true);
                $em->persist($eleve);
            } else {
                throw new \Exception('Aucun élève valide trouvé dans le formulaire.');
            }

            // 6️⃣ Vérification et persistance du responsable légal
            if ($responsable instanceof ResponsableLegal) {
                $em->persist($responsable);
            } else {
                throw new \Exception('Aucun responsable légal valide trouvé dans le formulaire.');
            }

            // 7️⃣ Liaison explicite pour éviter les incohérences
            $inscription->setEleve($eleve);
            $inscription->setResponsableLegal($responsable);

            // 8️⃣ Sauvegarde de l’inscription
            $em->persist($inscription);
            $em->flush();

            // 9️⃣ Message de succès
            $this->addFlash('success', 'Inscription enregistrée avec succès !');

            return $this->redirectToRoute('app_home');
        }

        // 🔟 Affichage du formulaire
        return $this->render('casmusic_controller/formEnfant.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
