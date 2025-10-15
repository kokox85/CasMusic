<?php

namespace App\Controller;

use App\Entity\Eleve;
use App\Entity\Inscription;
use App\Entity\LienEleveRepresentant;
use App\Entity\ResponsableLegal;
use App\Form\InscriptionMineurType;
use App\Form\ResponsableLegalType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\FormError;

class FormEnfantController extends AbstractController
{
    #[Route('/form-enfant/mineur', name: 'app_form_enfant_mineur')]
    public function mineur(Request $request, EntityManagerInterface $em): Response
    {
        $inscription = new Inscription();
        
        $form = $this->createForm(InscriptionMineurType::class, $inscription);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted()) {
            $eleve = $inscription->getEleve();
            $responsableData = $form->get('responsable')->getData();
            $lienParente = $form->get('lien_parente')->getData();
            
            if ($eleve) {
                $eleveForm = $form->get('eleve');
                $pattern = '/^(?:(?:\+|00)33|0)[1-9][0-9]{8}$/';
                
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
                
                // Validation date de naissance
                $dateNaissance = $eleve->getDateNaissance();
                if ($dateNaissance === null) {
                    $eleveForm->get('date_naissance')->addError(new FormError('La date de naissance est obligatoire.'));
                }
                
                // Validation téléphones (optionnels mais format si présent)
                $portable = $eleve->getTelephonePortable();
                $domicile = $eleve->getTelephoneDomicile();
                
                if ($portable !== null && trim($portable) !== '' && !preg_match($pattern, trim($portable))) {
                    $eleveForm->get('telephone_portable')->addError(new FormError('Téléphone portable invalide (format français attendu).'));
                }
                
                if ($domicile !== null && trim($domicile) !== '' && !preg_match($pattern, trim($domicile))) {
                    $eleveForm->get('telephone_domicile')->addError(new FormError('Téléphone domicile invalide (format français attendu).'));
                }
                
                // Validation email élève (optionnel)
                $email = $eleve->getEmail();
                if ($email !== null && trim($email) !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $eleveForm->get('email')->addError(new FormError('L\'email n\'est pas valide.'));
                }
            }
            
            // Validation responsable légal
            $responsableForm = $form->get('responsable');
            if ($responsableData) {
                $nomResp = $responsableData->getNom();
                if ($nomResp === null || trim($nomResp) === '') {
                    $responsableForm->get('nom')->addError(new FormError('Le nom du responsable est obligatoire.'));
                }
                
                $prenomResp = $responsableData->getPrenom();
                if ($prenomResp === null || trim($prenomResp) === '') {
                    $responsableForm->get('prenom')->addError(new FormError('Le prénom du responsable est obligatoire.'));
                }
                
                $emailResp = $responsableData->getEmail();
                if ($emailResp === null || trim($emailResp) === '') {
                    $responsableForm->get('email')->addError(new FormError('L\'email du responsable est obligatoire.'));
                } elseif (!filter_var($emailResp, FILTER_VALIDATE_EMAIL)) {
                    $responsableForm->get('email')->addError(new FormError('L\'email du responsable n\'est pas valide.'));
                }
                
                $telResp = $responsableData->getTelephonePortable();
                if ($telResp === null || trim($telResp) === '') {
                    $responsableForm->get('telephone_portable')->addError(new FormError('Le téléphone du responsable est obligatoire.'));
                } elseif (!preg_match($pattern, trim($telResp))) {
                    $responsableForm->get('telephone_portable')->addError(new FormError('Téléphone invalide (ex: 0612345678 ou +33612345678).'));
                }
            } else {
                $this->addFlash('error', 'Le responsable légal est obligatoire pour un élève mineur.');
            }
            
            // Validation lien de parenté
            if ($lienParente === null || trim($lienParente) === '') {
                $form->get('lien_parente')->addError(new FormError('Le lien de parenté est obligatoire.'));
            }
            
            // Validation inscription
            $coefficientFamilial = $inscription->getCoefficientFamilial();
            if ($coefficientFamilial === null || trim($coefficientFamilial) === '') {
                $form->get('coefficient_familial')->addError(new FormError('Le coefficient familial est obligatoire.'));
            }
            
            // Si tout est valide, on persiste
            if ($form->isValid()) {
                $anneeScolaire = (new \DateTime())->format('Y');
                $inscription->setAnneeScolaire($anneeScolaire);
                $inscription->setDateInscription(new \DateTime('now'));
                $inscription->setStatut('en_attente');
                
                // Marquer l'élève comme mineur
                $eleve->setMineur(true);
                
                $em->persist($eleve);
                $em->persist($responsableData);
                
                // Créer le lien
                $lien = new LienEleveRepresentant();
                $lien->setEleve($eleve);
                $lien->setRepresentant($responsableData);
                $lien->setTypeResponsable($lienParente);
                $lien->setEstPrincipal(true);
                
                $em->persist($lien);
                $em->persist($inscription);
                $em->flush();
                
                $this->addFlash('success', 'Inscription enregistrée avec succès.');
                return $this->redirectToRoute('app_form_enfant_confirmation', ['id' => $inscription->getId()]);
            }
        }
        
        return $this->render('form_enfant/EleveMineurForm.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/form-enfant/confirmation/{id}', name: 'app_form_enfant_confirmation')]
    public function confirmation(int $id, EntityManagerInterface $em): Response
    {
        $inscription = $em->getRepository(Inscription::class)->find($id);

        if (!$inscription) {
            throw $this->createNotFoundException('Inscription non trouvée');
        }

        return $this->render('form_enfant/confirmation.html.twig', [
            'inscription' => $inscription
        ]);
    }
}
