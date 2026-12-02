<?php

namespace App\Service;

use App\Entity\Livre;
use App\Entity\Reservation;
use App\Entity\User;
use App\Repository\EmpruntRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;

class ReservationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private EmpruntRepository $empruntRepo,
        private ReservationRepository $reservationRepo,
    ) {}

    public function disponibles(Livre $livre): int
    {
        return $livre->getNbExemplaires()
            - $this->empruntRepo->countEnCours($livre)
            - $this->reservationRepo->countActives($livre);
    }

    public function reserver(Livre $livre, User $user): Reservation
    {
        if ($this->reservationRepo->findActive($livre, $user)) {
            throw new \DomainException('Vous avez déjà réservé ce livre.');
        }
        if ($this->disponibles($livre) <= 0) {
            throw new \DomainException('Aucun exemplaire disponible.');
        }

        $r = (new Reservation())->setLivre($livre)->setUser($user);
        $this->em->persist($r);
        $this->em->flush();

        return $r;
    }
}