<?php

namespace App\Entity;

use App\Repository\ImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ImageRepository::class)]
class Image
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nom = null;

    #[ORM\OneToOne(mappedBy: 'monImage', cascade: ['persist', 'remove'])]
    private ?Annonce $monAnnonce = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getMonAnnonce(): ?Annonce
    {
        return $this->monAnnonce;
    }

    public function setMonAnnonce(?Annonce $monAnnonce): static
    {
        // unset the owning side of the relation if necessary
        if ($monAnnonce === null && $this->monAnnonce !== null) {
            $this->monAnnonce->setMonImage(null);
        }

        // set the owning side of the relation if necessary
        if ($monAnnonce !== null && $monAnnonce->getMonImage() !== $this) {
            $monAnnonce->setMonImage($this);
        }

        $this->monAnnonce = $monAnnonce;

        return $this;
    }
}
