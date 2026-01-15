<?php

namespace App\Entity;

use App\Entity\Utilisateur;
use App\Repository\HousingRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: HousingRepository::class)]
class Housing
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 150)]
    private ?string $city = null;

    #[ORM\Column(length: 255)]
    private ?string $address = null;

    #[ORM\Column(length: 5, nullable: true)]
    private ?string $cp = null;

    #[ORM\Column]
    private ?int $rent = null;

    #[ORM\Column(length: 80)]
    private ?string $type = null;

    #[ORM\Column]
    private ?int $maxColoc = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $availableFrom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $availableTo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(nullable: true)]
    private ?array $amenities = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Utilisateur $owner = null;

    #[ORM\OneToMany(mappedBy: 'housing', targetEntity: HousingPhoto::class, cascade: ['persist', 'remove'])]
    private Collection $photos;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getCp(): ?string
    {
        return $this->cp;
    }

    public function setCp(?string $cp): static
    {
        $this->cp = $cp;

        return $this;
    }

    public function getRent(): ?int
    {
        return $this->rent;
    }

    public function setRent(int $rent): static
    {
        $this->rent = $rent;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getMaxColoc(): ?int
    {
        return $this->maxColoc;
    }

    public function setMaxColoc(int $maxColoc): static
    {
        $this->maxColoc = $maxColoc;

        return $this;
    }

    public function getAvailableFrom(): ?\DateTime
    {
        return $this->availableFrom;
    }

    public function setAvailableFrom(\DateTime $availableFrom): static
    {
        $this->availableFrom = $availableFrom;

        return $this;
    }

    public function getAvailableTo(): ?\DateTime
    {
        return $this->availableTo;
    }

    public function setAvailableTo(?\DateTime $availableTo): static
    {
        $this->availableTo = $availableTo;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getAmenities(): ?array
    {
        return $this->amenities;
    }

    public function setAmenities(?array $amenities): static
    {
        $this->amenities = $amenities;

        return $this;
    }

    public function getOwner(): ?Utilisateur
    {
        return $this->owner;
    }

    public function setOwner(?Utilisateur $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function __construct()
    {
        $this->photos = new ArrayCollection();
    }

    public function getPhotos(): Collection
    {
        return $this->photos;
    }

    public function addPhoto(HousingPhoto $photo): static
    {
        if (!$this->photos->contains($photo)) {
            $this->photos->add($photo);
            $photo->setHousing($this);
        }

        return $this;
    }

    public function removePhoto(HousingPhoto $photo): static
    {
        if ($this->photos->removeElement($photo)) {
            if ($photo->getHousing() === $this) {
                $photo->setHousing(null);
            }
        }

        return $this;
    }
}
