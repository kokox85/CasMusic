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

                // Validation nom
                $nom = $eleve->getNom();
                if ($nom === null || trim($nom) === '') {
                    $eleveForm->get('nom')->addError(new FormError('Le nom est obligatoire.'));
                }

                // Validation prénom
                $prenom = $eleve->getPrenom();
                if ($prenom === null || trim($prenom) === '') {
                    $eleveForm->get('prenom')->addError(new FormError('Le prénom est obligatoire.'));
                }

                // Validation adresse
                $adresse = $eleve->getAdressePrincipale();
                if ($adresse === null || trim($adresse) === '') {
                    $eleveForm->get('adresse_principale')->addError(new FormError('L\'adresse est obligatoire.'));
                }

                // Validation email
                $email = $eleve->getEmail();
                if ($email === null || trim($email) === '') {
                    $eleveForm->get('email')->addError(new FormError('L\'email est obligatoire.'));
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $eleveForm->get('email')->addError(new FormError('L\'email n\'est pas valide.'));
                } elseif ($email === 'email@interdit.com') {
                    $eleveForm->get('email')->addError(new FormError("Cet email n'est pas autorisé."));
                }

                // Validation date de naissance
                $dateNaissance = $eleve->getDateNaissance();
                if ($dateNaissance === null) {
                    $eleveForm->get('date_naissance')->addError(new FormError('La date de naissance est obligatoire.'));
                }

                // Validation cycle musical
                $cycleMusical = $eleve->getCycleMusical();
                if ($cycleMusical === null || trim($cycleMusical) === '') {
                    $eleveForm->get('cycle_musical')->addError(new FormError('Le cycle musical est obligatoire.'));
                }
            }

            // Validation des champs Inscription
            $numeroContrat = $inscription->getNumeroContratAssurance();
            if ($numeroContrat === null || trim($numeroContrat) === '') {
                $form->get('numero_contrat_assurance')->addError(new FormError('Le numéro de contrat d\'assurance est obligatoire.'));
            }

            $coefficientFamilial = $inscription->getCoefficientFamilial();
            if ($coefficientFamilial === null || trim($coefficientFamilial) === '') {
                $form->get('coefficient_familial')->addError(new FormError('Le coefficient familial est obligatoire.'));
            }

            $disciplineSouhaitee = $inscription->getDisciplineSouhaitee();
            if ($disciplineSouhaitee === null || trim($disciplineSouhaitee) === '') {
                $form->get('discipline_souhaitee')->addError(new FormError('La discipline souhaitée est obligatoire.'));
            }

            $typeCours = $inscription->getTypeCours();
            if ($typeCours === null || trim($typeCours) === '') {
                $form->get('type_cours')->addError(new FormError('Le type de cours est obligatoire.'));
            }

            // Maintenant on teste isValid() (devient false si on a ajouté des erreurs ci-dessus)
            if ($form->isValid()) {
                $anneeScolaire = (new \DateTime())->format('Y'); // ou le format souhaité
                $inscription->setAnneeScolaire($anneeScolaire);
                $inscription->setDateInscription(new \DateTime('now'));
                $inscription->setStatut('en_attente');

                // Persiste l'élève lié
                $eleve = $inscription->getEleve();
                $entityManager->persist($eleve);
                // Persiste l'inscription
                $entityManager->persist($inscription);
                $entityManager->flush();
                $this->addFlash('success', 'Inscription enregistrée avec succès.');
                // Redirige vers la page de confirmation
                return $this->redirectToRoute('app_formAdult_confirmation', ['id' => $inscription->getId()]);
            }
        }

        // Affiche le formulaire (avec les erreurs si invalide)
        return $this->render('form_adulte/formAdult.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/formAdult/confirmation/{id}', name: 'app_formAdult_confirmation')]
    public function confirmation(int $id, EntityManagerInterface $entityManager): Response
    {
        $inscription = $entityManager->getRepository(Inscription::class)->find($id);

        if (!$inscription) {
            throw $this->createNotFoundException('Inscription non trouvée');
        }

        return $this->render('form_adulte/formAdultConfirmation.html.twig', [
            'inscription' => $inscription
        ]);
    }
}
    
