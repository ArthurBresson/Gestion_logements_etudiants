<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25)]
    private ?string $nomUtil = null;

    #[ORM\Column(length: 25)]
    private ?string $prenomUtil = null;

    #[ORM\Column(length: 5)]
    private ?string $cpUtil = null;

    #[ORM\Column(length: 50)]
    private ?string $adresseUtil = null;

    #[ORM\Column(length: 50)]
    private ?string $villeUtil = null;

    #[ORM\Column(length: 50)]
    private ?string $mailUtil = null;

    /**
     * @var Collection<int, Tarif>
     */
    #[ORM\OneToMany(targetEntity: Tarif::class, mappedBy: 'utilisateur')]
    private Collection $tarif;

    /**
     * @var Collection<int, Espace>
     */
    #[ORM\ManyToMany(targetEntity: Espace::class, inversedBy: 'utilisateurs')]
    private Collection $espaces;

    /**
     * @var Collection<int, self>
     */
    #[ORM\ManyToMany(targetEntity: self::class)]
    private Collection $utilisateurs;

    #[ORM\Column(length: 100)]
    private ?string $mdpUtil = null;

    public function __construct()
    {
        $this->tarif = new ArrayCollection();
        $this->espaces = new ArrayCollection();
        $this->utilisateurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNomUtil(): ?string
    {
        return $this->nomUtil;
    }

    public function setNomUtil(string $nomUtil): static
    {
        $this->nomUtil = $nomUtil;

        return $this;
    }

    public function getPrenomUtil(): ?string
    {
        return $this->prenomUtil;
    }

    public function setPrenomUtil(string $prenomUtil): static
    {
        $this->prenomUtil = $prenomUtil;

        return $this;
    }

    public function getCpUtil(): ?string
    {
        return $this->cpUtil;
    }

    public function setCpUtil(string $cpUtil): static
    {
        $this->cpUtil = $cpUtil;

        return $this;
    }

    public function getAdresseUtil(): ?string
    {
        return $this->adresseUtil;
    }

    public function setAdresseUtil(string $adresseUtil): static
    {
        $this->adresseUtil = $adresseUtil;

        return $this;
    }

    public function getVilleUtil(): ?string
    {
        return $this->villeUtil;
    }

    public function setVilleUtil(string $villeUtil): static
    {
        $this->villeUtil = $villeUtil;

        return $this;
    }

    public function getMailUtil(): ?string
    {
        return $this->mailUtil;
    }

    public function setMailUtil(string $mailUtil): static
    {
        $this->mailUtil = $mailUtil;

        return $this;
    }

    /**
     * @return Collection<int, Tarif>
     */
    public function getTarif(): Collection
    {
        return $this->tarif;
    }

    public function addTarif(Tarif $tarif): static
    {
        if (!$this->tarif->contains($tarif)) {
            $this->tarif->add($tarif);
            $tarif->setUtilisateur($this);
        }

        return $this;
    }

    public function removeTarif(Tarif $tarif): static
    {
        if ($this->tarif->removeElement($tarif)) {
            // set the owning side to null (unless already changed)
            if ($tarif->getUtilisateur() === $this) {
                $tarif->setUtilisateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Espace>
     */
    public function getEspaces(): Collection
    {
        return $this->espaces;
    }

    public function addEspace(Espace $espace): static
    {
        if (!$this->espaces->contains($espace)) {
            $this->espaces->add($espace);
        }

        return $this;
    }

    public function removeEspace(Espace $espace): static
    {
        $this->espaces->removeElement($espace);

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getUtilisateurs(): Collection
    {
        return $this->utilisateurs;
    }

    public function addUtilisateur(self $utilisateur): static
    {
        if (!$this->utilisateurs->contains($utilisateur)) {
            $this->utilisateurs->add($utilisateur);
        }

        return $this;
    }

    public function removeUtilisateur(self $utilisateur): static
    {
        $this->utilisateurs->removeElement($utilisateur);

        return $this;
    }

    public function getMdpUtil(): ?string
    {
        return $this->mdpUtil;
    }

    public function setMdpUtil(string $mdpUtil): static
    {
        $this->mdpUtil = $mdpUtil;

        return $this;
    }
}
