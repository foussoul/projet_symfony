<?php

namespace App\Repository;
use App\Entity\User;
use App\Entity\Livre;
use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    public function countActives(Livre $livre): int
    {
        return (int) $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->andWhere('r.livre = :livre')
            ->andWhere('r.statut = :s')
            ->setParameter('livre', $livre)
            ->setParameter('s', Reservation::STATUT_ACTIVE)
            ->getQuery()->getSingleScalarResult();
    }
    public function findActives(): array
{
    return $this->createQueryBuilder('r')
        ->join('r.livre', 'l')->addSelect('l')
        ->join('r.user', 'u')->addSelect('u')
        ->andWhere('r.statut = :s')
        ->setParameter('s', Reservation::STATUT_ACTIVE)
        ->orderBy('r.dateReservation', 'ASC')
        ->getQuery()->getResult();
}

public function findActive(Livre $livre, User $user): ?Reservation
{
    return $this->createQueryBuilder('r')
        ->andWhere('r.livre = :livre')
        ->andWhere('r.user = :user')
        ->andWhere('r.statut = :s')
        ->setParameter('livre', $livre)
        ->setParameter('user', $user)
        ->setParameter('s', Reservation::STATUT_ACTIVE)
        ->getQuery()->getOneOrNullResult();
}

public function findExpirees(): array
{
    return $this->createQueryBuilder('r')
        ->andWhere('r.statut = :s')
        ->andWhere('r.dateReservation < :limite')
        ->setParameter('s', Reservation::STATUT_ACTIVE)
        ->setParameter('limite', new \DateTimeImmutable('-24 hours'))
        ->getQuery()->getResult();
}
public function findByUser(User $user): array
{
    return $this->createQueryBuilder('r')
        ->join('r.livre', 'l')->addSelect('l')
        ->andWhere('r.user = :user')
        ->setParameter('user', $user)
        ->orderBy('r.dateReservation', 'DESC')
        ->getQuery()->getResult();
}
}