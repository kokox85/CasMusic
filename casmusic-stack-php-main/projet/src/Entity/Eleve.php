<?php

namespace App\Entity;

use App\Repository\EleveRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EleveRepository::class)]
class Eleve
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
    private ?\DateTimeInterface $date_naissance = null;

    #[ORM\Column]
    private ?bool $mineur = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse_principale = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $cycle_musical = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\NotBlank(message: 'Le téléphone portable est obligatoire', normalizer: 'trim')]
    #[Assert\Regex(
        pattern: '/^(?:(?:\+|00)33|0)[1-9][0-9]{8}$/',
        message: 'Le numéro de téléphone portable doit être au format français valide (ex: 0612345678 ou +33612345678)'
    )]
    private ?string $telephone_portable = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Regex(
        pattern: '/^(?:(?:\+|00)33|0)[1-9][0-9]{8}$/',
        message: 'Le numéro de téléphone domicile doit être au format français valide (ex: 0123456789 ou +33123456789)'
    )]
    private ?string $telephone_domicile = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Regex(
        pattern: '/^(?:(?:\+|00)33|0)[1-9][0-9]{8}$/',
        message: 'Le numéro de téléphone professionnel doit être au format français valide (ex: 0123456789 ou +33123456789)'
    )]
    private ?string $telephone_professionnel = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'L\'email {{ value }} n\'est pas valide')]
    private ?string $email = null;

    /**
     * @var Collection<int, LienEleveRepresentant>
     */
    #[ORM\OneToMany(targetEntity: LienEleveRepresentant::class, mappedBy: 'eleve', orphanRemoval: true, cascade: ['persist', 'remove'])]
    private Collection $lienEleveRepresentants;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'eleve', orphanRemoval: true)]
    private Collection $inscriptions;

    public function __construct()
    {
        $this->lienEleveRepresentants = new ArrayCollection();
        $this->inscriptions = new ArrayCollection();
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

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->date_naissance;
    }

    public function setDateNaissance(\DateTimeInterface $date_naissance): static
    {
        $this->date_naissance = $date_naissance;
        
        // Calculer automatiquement si mineur
        $age = $date_naissance->diff(new \DateTime())->y;
        $this->mineur = ($age < 18);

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

    public function getAdressePrincipale(): ?string
    {
        return $this->adresse_principale;
    }

    public function setAdressePrincipale(string $adresse_principale): static
    {
        $this->adresse_principale = $adresse_principale;

        return $this;
    }

    public function getCycleMusical(): ?string
    {
        return $this->cycle_musical;
    }

    public function setCycleMusical(?string $cycle_musical): static
    {
        $this->cycle_musical = $cycle_musical;

        return $this;
    }

    public function getTelephonePortable(): ?string
    {
        return $this->telephone_portable;
    }

    public function setTelephonePortable(?string $telephone_portable): static
    {
        $this->telephone_portable = $telephone_portable;

        return $this;
    }

    public function getTelephoneDomicile(): ?string
    {
        return $this->telephone_domicile;
    }

    public function setTelephoneDomicile(?string $telephone_domicile): static
    {
        $this->telephone_domicile = $telephone_domicile;

        return $this;
    }

    public function getTelephoneProfessionnel(): ?string
    {
        return $this->telephone_professionnel;
    }

    public function setTelephoneProfessionnel(?string $telephone_professionnel): static
    {
        $this->telephone_professionnel = $telephone_professionnel;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return Collection<int, LienEleveRepresentant>
     */
    public function getLienEleveRepresentants(): Collection
    {
        return $this->lienEleveRepresentants;
    }

    public function addLienEleveRepresentant(LienEleveRepresentant $lienEleveRepresentant): static
    {
        if (!$this->lienEleveRepresentants->contains($lienEleveRepresentant)) {
            $this->lienEleveRepresentants->add($lienEleveRepresentant);
            $lienEleveRepresentant->setEleve($this);
        }

        return $this;
    }

    public function removeLienEleveRepresentant(LienEleveRepresentant $lienEleveRepresentant): static
    {
        if ($this->lienEleveRepresentants->removeElement($lienEleveRepresentant)) {
            // set the owning side to null (unless already changed)
            if ($lienEleveRepresentant->getEleve() === $this) {
                $lienEleveRepresentant->setEleve(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Inscription>
     */
    public function getInscriptions(): Collection
    {
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): static
    {
        if (!$this->inscriptions->contains($inscription)) {
            $this->inscriptions->add($inscription);
            $inscription->setEleve($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            // set the owning side to null (unless already changed)
            if ($inscription->getEleve() === $this) {
                $inscription->setEleve(null);
            }
        }

        return $this;
    }
}
