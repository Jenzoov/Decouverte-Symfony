<?php

namespace App\Entity;

use App\Repository\AnnonceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnnonceRepository::class)]
class Annonce
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 100)]
    private ?string $auteur = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $contenu = null;

    #[ORM\OneToOne(inversedBy: 'monAnnonce', cascade: ['persist', 'remove'])]
    private ?Image $monImage = null;

    #[ORM\ManyToOne(inversedBy: 'mesAnnonces')]
    private ?Categorie $maCategorie = null;

    /**
     * @var Collection<int, livraison>
     */
    #[ORM\ManyToMany(targetEntity: livraison::class, inversedBy: 'lesAnnonces')]
    private Collection $lesLivraisons;

    public function __construct()
    {
        $this->lesLivraisons = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getAuteur(): ?string
    {
        return $this->auteur;
    }

    public function setAuteur(string $auteur): static
    {
        $this->auteur = $auteur;

        return $this;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): static
    {
        $this->contenu = $contenu;

        return $this;
    }

    public function getMonImage(): ?Image
    {
        return $this->monImage;
    }

    public function setMonImage(?Image $monImage): static
    {
        $this->monImage = $monImage;

        return $this;
    }

    public function getMaCategorie(): ?Categorie
    {
        return $this->maCategorie;
    }

    public function setMaCategorie(?Categorie $maCategorie): static
    {
        $this->maCategorie = $maCategorie;

        return $this;
    }

    /**
     * @return Collection<int, livraison>
     */
    public function getLesLivraisons(): Collection
    {
        return $this->lesLivraisons;
    }

    public function addLesLivraison(livraison $lesLivraison): static
    {
        if (!$this->lesLivraisons->contains($lesLivraison)) {
            $this->lesLivraisons->add($lesLivraison);
        }

        return $this;
    }

    public function removeLesLivraison(livraison $lesLivraison): static
    {
        $this->lesLivraisons->removeElement($lesLivraison);

        return $this;
    }

}
