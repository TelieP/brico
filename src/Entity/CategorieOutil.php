<?php

namespace App\Entity;

use App\Repository\CategorieOutilRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategorieOutilRepository::class)]
class CategorieOutil
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $code = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    /**
     * @var Collection<int, Outil>
     */
    #[ORM\OneToMany(targetEntity: Outil::class, mappedBy: 'categorie')]
    private Collection $outils;

    public function __construct()
    {
        $this->outils = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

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

    /**
     * @return Collection<int, Outil>
     */
    public function getOutils(): Collection
    {
        return $this->outils;
    }

    public function addOutil(Outil $outil): static
    {
        if (!$this->outils->contains($outil)) {
            $this->outils->add($outil);
            $outil->setCategorie($this);
        }

        return $this;
    }

    public function removeOutil(Outil $outil): static
    {
        if ($this->outils->removeElement($outil)) {
            // set the owning side to null (unless already changed)
            if ($outil->getCategorie() === $this) {
                $outil->setCategorie(null);
            }
        }

        return $this;
    }
}
