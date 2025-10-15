<?php

namespace App\Entity;


use App\Repository\InscriptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;





#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
class Inscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $annee_scolaire = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_inscription = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numero_contrat_assurance = null;

    #[ORM\Column(length: 20)]
    private ?string $coefficient_familial = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $discipline_souhaitee = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $type_cours = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_creation = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptions')]
    #[Assert\Valid]
    #[ORM\JoinColumn(nullable: false)]
    private ?Eleve $eleve = null;

    public function __construct()
    {
        $this->date_creation = new \DateTime();
        $this->statut = 'en_attente';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnneeScolaire(): ?string
    {
        return $this->annee_scolaire;
    }

    public function setAnneeScolaire(string $annee_scolaire): static
    {
        $this->annee_scolaire = $annee_scolaire;

        return $this;
    }

    public function getDateInscription(): ?\DateTimeInterface
    {
        return $this->date_inscription;
    }

    public function setDateInscription(\DateTimeInterface $date_inscription): static
    {
        $this->date_inscription = $date_inscription;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getNumeroContratAssurance(): ?string
    {
        return $this->numero_contrat_assurance;
    }

    public function setNumeroContratAssurance(?string $numero_contrat_assurance): static
    {
        $this->numero_contrat_assurance = $numero_contrat_assurance;

        return $this;
    }

    public function getCoefficientFamilial(): ?string
    {
        return $this->coefficient_familial;
    }

    public function setCoefficientFamilial(string $coefficient_familial): static
    {
        $this->coefficient_familial = $coefficient_familial;

        return $this;
    }

    public function getDisciplineSouhaitee(): ?string
    {
        return $this->discipline_souhaitee;
    }

    public function setDisciplineSouhaitee(?string $discipline_souhaitee): static
    {
        $this->discipline_souhaitee = $discipline_souhaitee;

        return $this;
    }

    public function getTypeCours(): ?string
    {
        return $this->type_cours;
    }

    public function setTypeCours(?string $type_cours): static
    {
        $this->type_cours = $type_cours;

        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->date_creation;
    }

    public function setDateCreation(\DateTimeInterface $date_creation): static
    {
        $this->date_creation = $date_creation;

        return $this;
    }

    public function getEleve(): ?Eleve
    {
        return $this->eleve;
    }

    public function setEleve(?Eleve $eleve): static
    {
        $this->eleve = $eleve;

        return $this;
    }

    /**
     * Calcule le coût estimé de l'inscription basé sur la grille tarifaire 2024/25
     * Grille basée sur: Parcours (Éveil/Labo/CURSUS), Quotient Familial, Âge, Type de cours
     */
    public function calculerCoutEstime(): ?float
    {
        // Grille tarifaire complète - TARIFS ANNUELS 2024/25
        // Structure: [Parcours][QF][Type] => tarif
        
        $grilleTarifaire = [
            'Éveil' => [
                'inf_570' => ['standard' => 195, 'collectif' => 210, 'hors_cda' => 270],
                '571_960' => ['standard' => 210, 'collectif' => 210, 'hors_cda' => 270],
                '961_1300' => ['standard' => 225, 'collectif' => 210, 'hors_cda' => 270],
                'plein' => ['standard' => 240, 'collectif' => 210, 'hors_cda' => 270],
            ],
            'Labo' => [
                'inf_570' => ['standard' => 225, 'collectif' => 240, 'hors_cda' => 300],
                '571_960' => ['standard' => 240, 'collectif' => 240, 'hors_cda' => 300],
                '961_1300' => ['standard' => 255, 'collectif' => 240, 'hors_cda' => 300],
                'plein' => ['standard' => 270, 'collectif' => 240, 'hors_cda' => 300],
            ],
            'CURSUS' => [
                'inf_570' => ['standard' => 450, 'collectif' => 465, 'plus_25ans' => 630, 'hors_cda' => 660],
                '571_960' => ['standard' => 465, 'collectif' => 465, 'plus_25ans' => 630, 'hors_cda' => 660],
                '961_1300' => ['standard' => 480, 'collectif' => 465, 'plus_25ans' => 630, 'hors_cda' => 660],
                'plein' => ['standard' => 495, 'collectif' => 465, 'plus_25ans' => 630, 'hors_cda' => 660],
            ],
        ];

        // Déterminer le parcours basé sur la discipline
        $discipline = $this->discipline_souhaitee;
        $typeCours = $this->type_cours;
        
        // Mapper la discipline vers un parcours
        $parcours = $this->determinerParcours($discipline);
        
        if (!$parcours || !isset($grilleTarifaire[$parcours])) {
            return null;
        }

        // Déterminer la tranche de QF
        $trancheQF = $this->determinerTrancheQF();
        
        if (!isset($grilleTarifaire[$parcours][$trancheQF])) {
            return null;
        }

        // Déterminer le type (standard, collectif, plus_25ans, hors_cda)
        $typeCategorie = $this->determinerTypeCategorie($typeCours);
        
        // Récupérer le tarif
        $tarifs = $grilleTarifaire[$parcours][$trancheQF];
        
        if (isset($tarifs[$typeCategorie])) {
            return (float) $tarifs[$typeCategorie];
        }
        
        // Par défaut, retourner le tarif standard si disponible
        return isset($tarifs['standard']) ? (float) $tarifs['standard'] : null;
    }

    /**
     * Détermine le parcours (Éveil, Labo, CURSUS) basé sur la discipline
     */
    private function determinerParcours(?string $discipline): ?string
    {
        if (!$discipline) {
            return 'CURSUS'; // Par défaut
        }

        $discipline = strtolower($discipline);

        // Éveil musical
        if (strpos($discipline, 'éveil') !== false || strpos($discipline, 'eveil') !== false) {
            return 'Éveil';
        }

        // Labo (ateliers, pratiques collectives)
        if (strpos($discipline, 'labo') !== false || 
            strpos($discipline, 'atelier') !== false ||
            strpos($discipline, 'ensemble') !== false) {
            return 'Labo';
        }

        // CURSUS par défaut (cours d'instrument)
        return 'CURSUS';
    }

    /**
     * Détermine la tranche de Quotient Familial
     */
    private function determinerTrancheQF(): string
    {
        $qf = $this->coefficient_familial;
        
        if (!$qf) {
            return 'plein';
        }

        // Si c'est un nombre, on détermine la tranche
        if (is_numeric($qf)) {
            $qfNum = (float) $qf;
            
            if ($qfNum < 570) {
                return 'inf_570';
            } elseif ($qfNum >= 571 && $qfNum <= 960) {
                return '571_960';
            } elseif ($qfNum >= 961 && $qfNum <= 1300) {
                return '961_1300';
            } else {
                return 'plein';
            }
        }

        // Si c'est un code (1, 2, 3, 4, 5), mapper vers les tranches
        $mapping = [
            '1' => 'inf_570',
            '2' => '571_960',
            '3' => '961_1300',
            '4' => 'plein',
            '5' => 'plein',
        ];

        return $mapping[$qf] ?? 'plein';
    }

    /**
     * Détermine la catégorie de type (standard, collectif, plus_25ans, hors_cda)
     */
    private function determinerTypeCategorie(?string $typeCours): string
    {
        if (!$typeCours) {
            return 'standard';
        }

        $type = strtolower($typeCours);

        // Cours collectif ou 2ème enfant/instrument
        if (strpos($type, 'collectif') !== false || 
            strpos($type, '2ème') !== false ||
            strpos($type, '2eme') !== false) {
            return 'collectif';
        }

        // Plus de 25 ans
        if (strpos($type, '25') !== false || strpos($type, 'adulte') !== false) {
            return 'plus_25ans';
        }

        // Hors CDA
        if (strpos($type, 'hors') !== false || strpos($type, 'extérieur') !== false) {
            return 'hors_cda';
        }

        return 'standard';
    }
}
