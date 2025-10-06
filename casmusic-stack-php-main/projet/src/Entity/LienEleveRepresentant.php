<?php

namespace App\Entity;

use App\Repository\LienEleveRepresentantRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LienEleveRepresentantRepository::class)]
class LienEleveRepresentant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $type_responsable = null;

    #[ORM\Column]
    private ?bool $est_principal = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_creation = null;

    #[ORM\ManyToOne(inversedBy: 'lienEleveRepresentants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Eleve $eleve = null;

    #[ORM\ManyToOne(inversedBy: 'lienEleveRepresentants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ResponsableLegal $representant = null;

    public function __construct()
    {
        $this->date_creation = new \DateTime();
        $this->est_principal = false;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeResponsable(): ?string
    {
        return $this->type_responsable;
    }

    public function setTypeResponsable(string $type_responsable): static
    {
        $this->type_responsable = $type_responsable;

        return $this;
    }

    public function isEstPrincipal(): ?bool
    {
        return $this->est_principal;
    }

    public function setEstPrincipal(bool $est_principal): static
    {
        $this->est_principal = $est_principal;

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

    public function getRepresentant(): ?ResponsableLegal
    {
        return $this->representant;
    }

    public function setRepresentant(?ResponsableLegal $representant): static
    {
        $this->representant = $representant;

        return $this;
    }
}
