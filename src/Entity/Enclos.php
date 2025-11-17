<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Enclos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(type: 'float')]
    private ?float $superficie = null;

    #[ORM\Column(type: 'integer')]
    private ?int $nbMaxAnimaux = null;

    #[ORM\Column(type: 'boolean')]
    private bool $quarantaine = false;

    #[ORM\OneToMany(mappedBy: 'enclos', targetEntity: Animal::class)]
    private Collection $animaux;

    #[ORM\ManyToOne(targetEntity: Espace::class, inversedBy: 'enclos')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Espace $espace = null;

    public function __construct()
    {
        $this->animaux = new ArrayCollection();
    }

    public function getEspace(): ?Espace
    {
        return $this->espace;
    }

    public function setEspace(?Espace $espace): self
    {
        $this->espace = $espace;
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getSuperficie(): ?float
    {
        return $this->superficie;
    }

    public function setSuperficie(float $superficie): self
    {
        $this->superficie = $superficie;
        return $this;
    }

    public function getnbMaxAnimaux(): ?int
    {
        return $this->nbMaxAnimaux;
    }

    public function setnbMaxAnimaux(int $nbMaxAnimaux): self
    {
        $this->nbMaxAnimaux = $nbMaxAnimaux;
        return $this;
    }

    public function isQuarantaine(): bool
    {
        return $this->quarantaine;
    }

    public function setQuarantaine(bool $quarantaine): self
    {
        $this->quarantaine = $quarantaine;
        return $this;
    }

    public function getAnimaux(): Collection
    {
        return $this->animaux;
    }

    public function addAnimal(Animal $animal): self
    {
        if (!$this->animaux->contains($animal)) {
            $this->animaux[] = $animal;
            $animal->setEnclos($this);
        }
        return $this;
    }

    public function removeAnimal(Animal $animal): self
    {
        if ($this->animaux->removeElement($animal)) {
            if ($animal->getEnclos() === $this) {
                $animal->setEnclos(null);
            }
        }
        return $this;
    }

    public function peutAccueillirAnimal(): bool
    {
        return $this->animaux->count() < $this->nbMaxAnimaux;
    }
}
