<?php

namespace App\Entity;

use App\Repository\EspaceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EspaceRepository::class)]
class Espace
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 5)]
    private ?string $cpEsp = null;

    #[ORM\Column(length: 50)]
    private ?string $adresseEsp = null;

    #[ORM\Column(length: 50)]
    private ?string $villeEsp = null;

    #[ORM\ManyToOne(inversedBy: 'espaces')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeEspace $typeEspace = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCpEsp(): ?string
    {
        return $this->cpEsp;
    }

    public function setCpEsp(string $cpEsp): static
    {
        $this->cpEsp = $cpEsp;

        return $this;
    }

    public function getAdresseEsp(): ?string
    {
        return $this->adresseEsp;
    }

    public function setAdresseEsp(string $adresseEsp): static
    {
        $this->adresseEsp = $adresseEsp;

        return $this;
    }

    public function getVilleEsp(): ?string
    {
        return $this->villeEsp;
    }

    public function setVilleEsp(string $villeEsp): static
    {
        $this->villeEsp = $villeEsp;

        return $this;
    }

    public function getTypeEspace(): ?TypeEspace
    {
        return $this->typeEspace;
    }

    public function setTypeEspace(?TypeEspace $typeEspace): static
    {
        $this->typeEspace = $typeEspace;

        return $this;
    }
}
