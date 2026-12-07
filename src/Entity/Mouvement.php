<?php

namespace App\Entity;

use App\Repository\MouvementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MouvementRepository::class)]
class Mouvement
{
    public const TYPE_SORTIE = 'Sortie';
    public const TYPE_ENTREE = 'Entrée';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaireSortie = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaireRetour = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $statutMouvement = null;

    #[ORM\ManyToOne(inversedBy: 'mouvements')]
    private ?Outil $outil = null;

    #[ORM\ManyToOne(inversedBy: 'mouvements')]
    private ?Utilisateur $utilisateur = null;

    #[ORM\ManyToOne(inversedBy: 'mouvements')]
    private ?Chantier $chantier = null;

    #[ORM\Column]
    private ?\DateTime $dateEmprunt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $dateRetourEffective = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCommentaireSortie(): ?string
    {
        return $this->commentaireSortie;
    }

    public function setCommentaireSortie(?string $commentaireSortie): static
    {
        $this->commentaireSortie = $commentaireSortie;

        return $this;
    }

    public function getCommentaireRetour(): ?string
    {
        return $this->commentaireRetour;
    }

    public function setCommentaireRetour(?string $commentaireRetour): static
    {
        $this->commentaireRetour = $commentaireRetour;

        return $this;
    }

    public function getStatutMouvement(): ?string
    {
        return $this->statutMouvement;
    }

    public function setStatutMouvement(?string $statutMouvement): static
    {
        $this->statutMouvement = $statutMouvement;

        return $this;
    }

    public function getOutil(): ?Outil
    {
        return $this->outil;
    }

    public function setOutil(?Outil $outil): static
    {
        $this->outil = $outil;

        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }

    public function getChantier(): ?Chantier
    {
        return $this->chantier;
    }

    public function setChantier(?Chantier $chantier): static
    {
        $this->chantier = $chantier;

        return $this;
    }

    public function getDateEmprunt(): ?\DateTime
    {
        return $this->dateEmprunt;
    }

    public function setDateEmprunt(\DateTime $dateEmprunt): static
    {
        $this->dateEmprunt = $dateEmprunt;

        return $this;
    }

    public function getDateRetourEffective(): ?\DateTime
    {
        return $this->dateRetourEffective;
    }

    public function setDateRetourEffective(?\DateTime $dateRetourEffective): static
    {
        $this->dateRetourEffective = $dateRetourEffective;

        return $this;
    }
}
