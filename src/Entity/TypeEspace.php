<?php

namespace App\Entity;

use App\Repository\TypeEspaceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeEspaceRepository::class)]
class TypeEspace
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $cdTpEspace = null;

    #[ORM\Column(length: 25)]
    private ?string $tpEspLib = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCdTpEspace(): ?int
    {
        return $this->cdTpEspace;
    }

    public function setCdTpEspace(int $cdTpEspace): static
    {
        $this->cdTpEspace = $cdTpEspace;

        return $this;
    }

    public function getTpEspLib(): ?string
    {
        return $this->tpEspLib;
    }

    public function setTpEspLib(string $tpEspLib): static
    {
        $this->tpEspLib = $tpEspLib;

        return $this;
    }
}
