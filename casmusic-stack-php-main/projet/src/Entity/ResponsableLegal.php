<?php

namespace App\Entity;

use App\Repository\ResponsableLegalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ResponsableLegalRepository::class)]
class ResponsableLegal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone_portable = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone_professionnel = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    /**
     * @var Collection<int, LienEleveRepresentant>
     */
    #[ORM\OneToMany(targetEntity: LienEleveRepresentant::class, mappedBy: 'representant', orphanRemoval: true)]
    private Collection $lienEleveRepresentants;

    public function __construct()
    {
        $this->lienEleveRepresentants = new ArrayCollection();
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

    public function getTelephonePortable(): ?string
    {
        return $this->telephone_portable;
    }

    public function setTelephonePortable(string $telephone_portable): static
    {
        $this->telephone_portable = $telephone_portable;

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
            $lienEleveRepresentant->setRepresentant($this);
        }

        return $this;
    }

    public function removeLienEleveRepresentant(LienEleveRepresentant $lienEleveRepresentant): static
    {
        if ($this->lienEleveRepresentants->removeElement($lienEleveRepresentant)) {
            // set the owning side to null (unless already changed)
            if ($lienEleveRepresentant->getRepresentant() === $this) {
                $lienEleveRepresentant->setRepresentant(null);
            }
        }

        return $this;
    }
}
