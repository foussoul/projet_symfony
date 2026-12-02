<?php
namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    public const STATUT_ACTIVE  = 'ACTIVE';
    public const STATUT_ANNULEE = 'ANNULEE';
    public const STATUT_HONOREE = 'HONOREE'; // transformée en emprunt

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateReservation = null;

    #[ORM\Column(length: 20)]
    private string $statut = self::STATUT_ACTIVE;

    public function __construct()
    {
        $this->dateReservation = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getLivre(): ?Livre { return $this->livre; }
    public function setLivre(?Livre $livre): static { $this->livre = $livre; return $this; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }
    public function getDateReservation(): ?\DateTimeImmutable { return $this->dateReservation; }
    public function setDateReservation(\DateTimeImmutable $d): static { $this->dateReservation = $d; return $this; }
    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getDateExpiration(): \DateTimeImmutable
    {
        return $this->dateReservation->modify('+24 hours');
    }

    public function isExpiree(): bool
    {
        return $this->statut === self::STATUT_ACTIVE
            && $this->getDateExpiration() < new \DateTimeImmutable();
    }
}