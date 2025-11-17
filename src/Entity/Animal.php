<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Animal
{
    #[ORM\Id]
    #[ORM\Column(length: 14, unique: true)]
    #[Assert\Length(
        exactMessage: 'Le numéro d\'identification doit contenir exactement 14 chiffres.',
        min: 14,
        max: 14
    )]
    #[Assert\Regex(pattern: '/^\d{14}$/', message: 'L\'identifiant doit contenir uniquement des chiffres.')]
    private ?string $idAnimal = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateArrivee = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $dateDepart = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['Mâle', 'Femelle', 'Non déterminé'], message: 'Genre invalide.')]
    private ?string $genre = null;

    #[ORM\Column(length: 100)]
    private ?string $espece = null;

    #[ORM\Column(type: 'boolean')]
    private bool $sterilise = false;

    #[ORM\Column(type: 'boolean')]
    private bool $quarantaine = false;

    #[ORM\ManyToOne(targetEntity: Enclos::class, inversedBy: 'animaux')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Enclos $enclos = null;

    public function getIdAnimal(): ?string
    {
        return $this->idAnimal;
    }

    public function setIdAnimal(string $idAnimal): self
    {
        $this->idAnimal = $idAnimal;
        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeInterface $dateNaissance): self
    {
        if ($dateNaissance && $this->dateArrivee && $dateNaissance > $this->dateArrivee) {
            throw new \InvalidArgumentException('La date de naissance ne peut pas être supérieure à la date d\'arrivée.');
        }
        $this->dateNaissance = $dateNaissance;
        return $this;
    }

    public function getDateArrivee(): ?\DateTimeInterface
    {
        return $this->dateArrivee;
    }

    public function setDateArrivee(\DateTimeInterface $dateArrivee): self
    {
        $this->dateArrivee = $dateArrivee;
        return $this;
    }

    public function getDateDepart(): ?\DateTimeInterface
    {
        return $this->dateDepart;
    }

    public function setDateDepart(?\DateTimeInterface $dateDepart): self
    {
        if ($dateDepart && $this->dateArrivee && $dateDepart <= $this->dateArrivee) {
            throw new \InvalidArgumentException('La date de départ doit être supérieure à la date d\'arrivée.');
        }
        $this->dateDepart = $dateDepart;
        return $this;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(?string $genre): self
    {
        $this->genre = $genre;
        return $this;
    }

    public function getEspece(): ?string
    {
        return $this->espece;
    }

    public function setEspece(?string $espece): self
    {
        $this->espece = $espece;
        return $this;
    }

    public function isSterilise(): bool
    {
        return $this->sterilise;
    }

    public function setSterilise(bool $sterilise): self
    {
        if ($this->genre === 'Non déterminé' && $sterilise) {
            throw new \InvalidArgumentException('Un animal non déterminé ne peut pas être stérilisé.');
        }
        $this->sterilise = $sterilise;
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

    public function getEnclos(): ?Enclos
    {
        return $this->enclos;
    }

    public function setEnclos(?Enclos $enclos): self
    {
        $this->enclos = $enclos;
        return $this;
    }
}
