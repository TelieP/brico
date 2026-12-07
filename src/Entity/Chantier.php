<?php

namespace App\Entity;

use App\Repository\ChantierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChantierRepository::class)]
class Chantier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $codeChantier = null;

    #[ORM\Column(length: 255)]
    private ?string $chefDeChantier = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $client = null;

    /**
     * @var Collection<int, Mouvement>
     */
    #[ORM\OneToMany(targetEntity: Mouvement::class, mappedBy: 'chantier')]
    private Collection $mouvements;

    public function __construct()
    {
        $this->mouvements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeChantier(): ?string
    {
        return $this->codeChantier;
    }

    public function setCodeChantier(string $codeChantier): static
    {
        $this->codeChantier = $codeChantier;

        return $this;
    }

    public function getChefDeChantier(): ?string
    {
        return $this->chefDeChantier;
    }

    public function setChefDeChantier(string $chefDeChantier): static
    {
        $this->chefDeChantier = $chefDeChantier;

        return $this;
    }

    public function getClient(): ?string
    {
        return $this->client;
    }

    public function setClient(?string $client): static
    {
        $this->client = $client;

        return $this;
    }

    /**
     * @return Collection<int, Mouvement>
     */
    public function getMouvements(): Collection
    {
        return $this->mouvements;
    }

    public function addMouvement(Mouvement $mouvement): static
    {
        if (!$this->mouvements->contains($mouvement)) {
            $this->mouvements->add($mouvement);
            $mouvement->setChantier($this);
        }

        return $this;
    }

    public function removeMouvement(Mouvement $mouvement): static
    {
        if ($this->mouvements->removeElement($mouvement)) {
            // set the owning side to null (unless already changed)
            if ($mouvement->getChantier() === $this) {
                $mouvement->setChantier(null);
            }
        }

        return $this;
    }
}
