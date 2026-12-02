<?php

namespace App\Repository;
use App\Entity\User;
use App\Entity\Emprunt;
use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Emprunt>
 */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    public function countEnCours(Livre $livre): int
    {
        return (int) $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->andWhere('e.livre = :livre')
            ->andWhere('e.dateRetourEffective IS NULL')
            ->setParameter('livre', $livre)
            ->getQuery()->getSingleScalarResult();
    }
    public function findAllOrdered(): array
{
    return $this->createQueryBuilder('e')
        ->join('e.livre', 'l')->addSelect('l')
        ->join('e.user', 'u')->addSelect('u')
        ->orderBy('e.dateEmprunt', 'DESC')
        ->getQuery()->getResult();
}

public function findNonRetournes(): array
{
    return $this->createQueryBuilder('e')
        ->join('e.livre', 'l')->addSelect('l')
        ->join('e.user', 'u')->addSelect('u')
        ->andWhere('e.dateRetourEffective IS NULL')
        ->orderBy('e.dateRetourPrevue', 'ASC')
        ->getQuery()->getResult();
}

public function findEnRetard(): array
{
    return $this->createQueryBuilder('e')
        ->join('e.livre', 'l')->addSelect('l')
        ->join('e.user', 'u')->addSelect('u')
        ->andWhere('e.dateRetourEffective IS NULL')
        ->andWhere('e.dateRetourPrevue < :now')
        ->setParameter('now', new \DateTimeImmutable())
        ->getQuery()->getResult();
}
public function findByUser(User $user): array
{
    return $this->createQueryBuilder('e')
        ->join('e.livre', 'l')->addSelect('l')
        ->andWhere('e.user = :user')
        ->setParameter('user', $user)
        ->orderBy('e.dateEmprunt', 'DESC')
        ->getQuery()->getResult();
}
}