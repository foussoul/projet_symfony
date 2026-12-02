<?php

namespace App\Service;

use App\Entity\Emprunt;
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;

class EmpruntService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function emprunter(Reservation $reservation, int $joursPret = 14): Emprunt
    {
        if ($reservation->getStatut() !== Reservation::STATUT_ACTIVE) {
            throw new \DomainException("Ce livre n'est pas réservé (réservation inactive).");
        }
        if ($reservation->isExpiree()) {
            $reservation->setStatut(Reservation::STATUT_ANNULEE);
            $this->em->flush();
            throw new \DomainException('La réservation a expiré (24h dépassées).');
        }

        $now = new \DateTimeImmutable();
        $emprunt = (new Emprunt())
            ->setLivre($reservation->getLivre())
            ->setUser($reservation->getUser())
            ->setReservation($reservation)
            ->setDateEmprunt($now)
            ->setDateRetourPrevue($now->modify("+$joursPret days"));

        $reservation->setStatut(Reservation::STATUT_HONOREE);

        $this->em->persist($emprunt);
        $this->em->flush();

        return $emprunt;
    }

    public function retourner(Emprunt $emprunt): void
    {
        if ($emprunt->isRetourne()) {
            throw new \DomainException('Ce livre a déjà été retourné.');
        }
        $emprunt->setDateRetourEffective(new \DateTimeImmutable());
        $this->em->flush();
    }
}