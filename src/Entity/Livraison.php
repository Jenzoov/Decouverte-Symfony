<?php

namespace App\Entity;

use App\Repository\LivraisonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LivraisonRepository::class)]
class Livraison
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $ModeLivraison = null;

    /**
     * @var Collection<int, Annonce>
     */
    #[ORM\ManyToMany(targetEntity: Annonce::class, mappedBy: 'lesLivraisons')]
    private Collection $lesAnnonces;

    public function __construct()
    {
        $this->lesAnnonces = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getModeLivraison(): ?string
    {
        return $this->ModeLivraison;
    }

    public function setModeLivraison(?string $ModeLivraison): static
    {
        $this->ModeLivraison = $ModeLivraison;

        return $this;
    }

    /**
     * @return Collection<int, Annonce>
     */
    public function getLesAnnonces(): Collection
    {
        return $this->lesAnnonces;
    }

    public function addLesAnnonce(Annonce $lesAnnonce): static
    {
        if (!$this->lesAnnonces->contains($lesAnnonce)) {
            $this->lesAnnonces->add($lesAnnonce);
            $lesAnnonce->addLesLivraison($this);
        }

        return $this;
    }

    public function removeLesAnnonce(Annonce $lesAnnonce): static
    {
        if ($this->lesAnnonces->removeElement($lesAnnonce)) {
            $lesAnnonce->removeLesLivraison($this);
        }

        return $this;
    }
}
