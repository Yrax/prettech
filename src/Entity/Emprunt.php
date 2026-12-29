<?php

namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Materiel $materiel = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Emprunteur $emprunteur = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $dateEmprunt = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull]
    #[Assert\GreaterThan(propertyPath: 'dateEmprunt', message: 'La date de retour prévue doit être après la date d\'emprunt.')]
    private ?\DateTimeImmutable $dateRetourPrevue = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateRetour = null;

    public function getId(): ?int { return $this->id; }
    public function getMateriel(): ?Materiel { return $this->materiel; }
    public function setMateriel(?Materiel $materiel): static { $this->materiel = $materiel; return $this; }
    public function getEmprunteur(): ?Emprunteur { return $this->emprunteur; }
    public function setEmprunteur(?Emprunteur $emprunteur): static { $this->emprunteur = $emprunteur; return $this; }
    public function getDateEmprunt(): ?\DateTimeImmutable { return $this->dateEmprunt; }
    public function setDateEmprunt(?\DateTimeImmutable $date): static { $this->dateEmprunt = $date; return $this; }
    public function getDateRetourPrevue(): ?\DateTimeImmutable { return $this->dateRetourPrevue; }
    public function setDateRetourPrevue(?\DateTimeImmutable $date): static { $this->dateRetourPrevue = $date; return $this; }
    public function getDateRetour(): ?\DateTimeImmutable { return $this->dateRetour; }
    public function setDateRetour(?\DateTimeImmutable $date): static { $this->dateRetour = $date; return $this; }
}