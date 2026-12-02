<?php
namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\OneToOne]
    private ?Reservation $reservation = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateEmprunt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateRetourPrevue = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dateRetourEffective = null;

    public function getId(): ?int { return $this->id; }
    public function getLivre(): ?Livre { return $this->livre; }
    public function setLivre(?Livre $l): static { $this->livre = $l; return $this; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }
    public function getReservation(): ?Reservation { return $this->reservation; }
    public function setReservation(?Reservation $r): static { $this->reservation = $r; return $this; }
    public function getDateEmprunt(): ?\DateTimeImmutable { return $this->dateEmprunt; }
    public function setDateEmprunt(\DateTimeImmutable $d): static { $this->dateEmprunt = $d; return $this; }
    public function getDateRetourPrevue(): ?\DateTimeImmutable { return $this->dateRetourPrevue; }
    public function setDateRetourPrevue(\DateTimeImmutable $d): static { $this->dateRetourPrevue = $d; return $this; }
    public function getDateRetourEffective(): ?\DateTimeImmutable { return $this->dateRetourEffective; }
    public function setDateRetourEffective(?\DateTimeImmutable $d): static { $this->dateRetourEffective = $d; return $this; }

    public function isRetourne(): bool { return $this->dateRetourEffective !== null; }

    public function isEnRetard(): bool
    {
        return !$this->isRetourne() && $this->dateRetourPrevue < new \DateTimeImmutable();
    }
}