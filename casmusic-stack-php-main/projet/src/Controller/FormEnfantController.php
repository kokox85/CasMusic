<?php

namespace App\Controller;

use App\Entity\Eleve;
use App\Entity\Inscription;
use App\Entity\LienEleveRepresentant;
use App\Entity\ResponsableLegal;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FormEnfantController extends AbstractController
{
    #[Route('/form-enfant/mineur', name: 'app_form_enfant_mineur')]
    public function mineur(): Response
    {
        return $this->render('form_enfant/mineur.html.twig');
    }

    #[Route('/form-enfant/mineur/submit', name: 'app_form_enfant_mineur_submit', methods: ['POST'])]
    public function submitMineur(Request $request, EntityManagerInterface $em): Response
    {
        // Récupération des données du formulaire
        $data = $request->request->all();

        // Validation des données
        $errors = $this->validateFormMineur($data);
        
        if (!empty($errors)) {
            return $this->render('form_enfant/mineur.html.twig', [
                'errors' => $errors,
                'data' => $data
            ]);
        }

        try {
            // Créer l'élève
            $eleve = new Eleve();
            $eleve->setNom($data['nom']);
            $eleve->setPrenom($data['prenom']);
            $eleve->setDateNaissance(new \DateTime($data['date_naissance']));
            $eleve->setMineur(true);
            $eleve->setAdressePrincipale($data['adresse']);
            $eleve->setEmail($data['email'] ?? null);
            $eleve->setTelephonePortable($data['telephone'] ?? null);
            $eleve->setTelephoneDomicile($data['telephone_domicile'] ?? null);
            $eleve->setTelephoneProfessionnel($data['telephone_professionnel'] ?? null);
            $eleve->setCycleMusical($data['cycle_musical'] ?? null);

            $em->persist($eleve);

            // Créer le responsable légal
            $responsable = new ResponsableLegal();
            $responsable->setNom($data['responsable_nom']);
            $responsable->setPrenom($data['responsable_prenom']);
            $responsable->setEmail($data['responsable_email']);
            $responsable->setTelephonePortable($data['responsable_telephone']);
            $responsable->setTelephoneProfessionnel(null);

            $em->persist($responsable);

            // Créer le lien entre l'élève et le responsable
            $lien = new LienEleveRepresentant();
            $lien->setEleve($eleve);
            $lien->setResponsableLegal($responsable);
            $lien->setLien($data['responsable_lien']);
            $lien->setRepresentantPrincipal(true);

            $em->persist($lien);

            // Créer l'inscription
            $inscription = new Inscription();
            $inscription->setEleve($eleve);
            $inscription->setAnneeScolaire($data['annee_scolaire'] ?? '2024-2025');
            $inscription->setDateInscription(new \DateTime());
            $inscription->setStatut('en_attente');
            $inscription->setCoefficientFamilial($data['coefficient_familial']);
            $inscription->setDisciplineSouhaitee($data['discipline_souhaitee'] ?? null);
            $inscription->setTypeCours($data['type_cours'] ?? null);

            $em->persist($inscription);
            $em->flush();

            // Redirection vers la page de confirmation
            return $this->redirectToRoute('app_form_enfant_confirmation', [
                'id' => $inscription->getId()
            ]);

        } catch (\Exception $e) {
            return $this->render('form_enfant/mineur.html.twig', [
                'errors' => ['Une erreur est survenue lors de l\'enregistrement : ' . $e->getMessage()],
                'data' => $data
            ]);
        }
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

    private function validateFormMineur(array $data): array
    {
        $errors = [];

        // Validation élève
        if (empty($data['nom'])) {
            $errors[] = 'Le nom de l\'élève est obligatoire.';
        }
        if (empty($data['prenom'])) {
            $errors[] = 'Le prénom de l\'élève est obligatoire.';
        }
        if (empty($data['date_naissance'])) {
            $errors[] = 'La date de naissance est obligatoire.';
        }
        if (empty($data['adresse'])) {
            $errors[] = 'L\'adresse est obligatoire.';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse e-mail invalide.';
        }
        if (empty($data['coefficient_familial'])) {
            $errors[] = 'Le coefficient familial est obligatoire.';
        }

        // Validation responsable légal (obligatoire pour mineur)
        if (empty($data['responsable_nom'])) {
            $errors[] = 'Un élève mineur doit obligatoirement avoir un responsable légal. Le nom du responsable est obligatoire.';
        }
        if (empty($data['responsable_prenom'])) {
            $errors[] = 'Le prénom du responsable légal est obligatoire.';
        }
        if (empty($data['responsable_adresse'])) {
            $errors[] = 'L\'adresse du responsable légal est obligatoire.';
        }
        if (empty($data['responsable_email'])) {
            $errors[] = 'L\'e-mail du responsable légal est obligatoire.';
        } elseif (!filter_var($data['responsable_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse e-mail du responsable légal invalide.';
        }
        if (empty($data['responsable_telephone'])) {
            $errors[] = 'Le téléphone du responsable légal est obligatoire.';
        }
        if (empty($data['responsable_lien'])) {
            $errors[] = 'Le lien de parenté est obligatoire.';
        }

        return $errors;
    }
}
