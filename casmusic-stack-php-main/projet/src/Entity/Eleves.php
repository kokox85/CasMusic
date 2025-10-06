<?php

namespace App\Entity;

use App\Repository\ElevesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ElevesRepository::class)]
class Eleves
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_naissance = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column]
    private ?int $telephone = null;

    #[ORM\Column(nullable: true)]
    private ?int $telephone_domicile = null;

    #[ORM\Column(nullable: true)]
    private ?int $telephone_professionnel = null;

    #[ORM\Column]
    private ?bool $mineur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cours = null;

    #[ORM\Column]
    private ?int $cycle_musical = null;

    #[ORM\Column]
    private ?float $coeff_famiial = null;

    #[ORM\Column]
    private ?string $numero_assurance = null;

    /**
     * @var Collection<int, ResponsableLegal>
     */
    #[ORM\ManyToMany(targetEntity: ResponsableLegal::class, inversedBy: 'eleves')]
    private Collection $Lien_Eleve_Representant;

    public function __construct()
    {
        $this->Lien_Eleve_Representant = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getDateNaissance(): ?\DateTime
    {
        return $this->date_naissance;
    }

    public function setDateNaissance(\DateTime $date_naissance): static
    {
        $this->date_naissance = $date_naissance;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getTelephone(): ?int
    {
        return $this->telephone;
    }

    public function setTelephone(int $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getTelephoneDomicile(): ?int
    {
        return $this->telephone_domicile;
    }

    public function setTelephoneDomicile(?int $telephone_domicile): static
    {
        $this->telephone_domicile = $telephone_domicile;

        return $this;
    }

    public function getTelephoneProfessionnel(): ?int
    {
        return $this->telephone_professionnel;
    }

    public function setTelephoneProfessionnel(?int $telephone_professionnel): static
    {
        $this->telephone_professionnel = $telephone_professionnel;

        return $this;
    }

    public function isMineur(): ?bool
    {
        return $this->mineur;
    }

    public function setMineur(bool $mineur): static
    {
        $this->mineur = $mineur;

        return $this;
    }

    public function getCours(): ?string
    {
        return $this->cours;
    }

    public function setCours(?string $cours): static
    {
        $this->cours = $cours;

        return $this;
    }

    public function getCycleMusical(): ?int
    {
        return $this->cycle_musical;
    }

    public function setCycleMusical(int $cycle_musical): static
    {
        $this->cycle_musical = $cycle_musical;

        return $this;
    }

    public function getCoeffFamiial(): ?float
    {
        return $this->coeff_famiial;
    }

    public function setCoeffFamiial(float $coeff_famiial): static
    {
        $this->coeff_famiial = $coeff_famiial;

        return $this;
    }

    public function getNumeroAssurance(): ?string
    {
        return $this->numero_assurance;
    }

    public function setNumeroAssurance(string $numero_assurance): static
    {
        $this->numero_assurance = $numero_assurance;

        return $this;
    }

    /**
     * @return Collection<int, ResponsableLegal>
     */
    public function getLienEleveRepresentant(): Collection
    {
        return $this->Lien_Eleve_Representant;
    }

    public function addLienEleveRepresentant(ResponsableLegal $lienEleveRepresentant): static
    {
        if (!$this->Lien_Eleve_Representant->contains($lienEleveRepresentant)) {
            $this->Lien_Eleve_Representant->add($lienEleveRepresentant);
        }

        return $this;
    }

    public function removeLienEleveRepresentant(ResponsableLegal $lienEleveRepresentant): static
    {
        $this->Lien_Eleve_Representant->removeElement($lienEleveRepresentant);

        return $this;
    }
}
