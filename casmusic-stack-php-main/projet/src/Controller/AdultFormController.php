<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Inscription;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\FormError;

final class AdultFormController extends AbstractController
{
    #[Route('/formAdult', name: 'app_formAdult')]
    public function formAdult(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inscription = new Inscription();
        $form = $this->createForm(\App\Form\AdultType::class, $inscription);

        $form->handleRequest($request);
    if ($form->isSubmitted()) {
            $eleve = $inscription->getEleve();
            if ($eleve) {
                $eleveForm = $form->get('eleve');
                $pattern = '/^(?:(?:\+|00)33|0)[1-9][0-9]{8}$/';

                $portable = $eleve->getTelephonePortable();
                $domicile = $eleve->getTelephoneDomicile();
                $pro = $eleve->getTelephoneProfessionnel();

                $portable = $portable !== null ? trim($portable) : null;
                $domicile = $domicile !== null ? trim($domicile) : null;
                $pro = $pro !== null ? trim($pro) : null;

                // Portable: obligatoire + format
                if ($portable === null || $portable === '') {
                    $eleveForm->get('telephone_portable')->addError(new FormError('Le téléphone portable est obligatoire.'));
                } elseif (!preg_match($pattern, $portable)) {
                    $eleveForm->get('telephone_portable')->addError(new FormError('Téléphone portable invalide (ex: 0612345678 ou +33612345678).'));
                }

                // Domicile: optionnel mais format si présent
                if ($domicile !== null && $domicile !== '' && !preg_match($pattern, $domicile)) {
                    $eleveForm->get('telephone_domicile')->addError(new FormError('Téléphone domicile invalide (format français attendu).'));
                }

                // Professionnel: optionnel mais format si présent
                if ($pro !== null && $pro !== '' && !preg_match($pattern, $pro)) {
                    $eleveForm->get('telephone_professionnel')->addError(new FormError('Téléphone professionnel invalide (format français attendu).'));
                }

                // Exemple supplémentaire comme dans l'image: bloquer un email particulier
                if ($eleve->getEmail() === 'email@interdit.com') {
                    $eleveForm->get('email')->addError(new FormError("Cet email n'est pas autorisé."));
                }
            }

            // Maintenant on teste isValid() (devient false si on a ajouté des erreurs ci-dessus)
            if ($form->isValid()) {
                $anneeScolaire = (new \DateTime())->format('Y'); // ou le format souhaité
                $inscription->setAnneeScolaire($anneeScolaire);
                $inscription->setDateInscription(new \DateTime('now'));

                // Persiste l'élève lié
                $eleve = $inscription->getEleve();
                $entityManager->persist($eleve);
                // Persiste l'inscription
                $entityManager->persist($inscription);
                $entityManager->flush();
                $this->addFlash('success', 'Inscription enregistrée avec succès.');
                // Redirige vers le formulaire 
                return $this->redirectToRoute('app_formAdult');
            }
        }

    // regarder l'appell ajax car la page ne se rafraichi pas mais l'erreur est presente

        // Affiche le formulaire (avec les erreurs si invalide)
        return $this->render('casmusic_controller/formAdult.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
