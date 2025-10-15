<?php

namespace App\Entity;


use App\Repository\InscriptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Form\ResponsableLegalType;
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

    #[ORM\Column(type: Types::TEXT, nullable: false)]
    private ?string $type_cours = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_creation = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptions')]
    #[Assert\Valid]
    #[ORM\JoinColumn(nullable: false)]
    private ?Eleve $eleve = null;

    #[ORM\ManyToOne(targetEntity: ResponsableLegal::class, cascade: ['persist'])]
    private ?ResponsableLegal $responsableLegal = null;

    public function getResponsableLegal(): ?ResponsableLegal
    {
        return $this->responsableLegal;
    }

    public function setResponsableLegal(?ResponsableLegal $responsableLegal): self
    {
        $this->responsableLegal = $responsableLegal;
        return $this;
    }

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
}
