<?php

namespace App\Repository;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Editeur;
use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    public function search(?string $q, ?Categorie $cat, ?Auteur $auteur, ?Editeur $editeur): array
    {
        $qb = $this->createQueryBuilder('l')
            ->leftJoin('l.auteurs', 'a')->addSelect('a')
            ->leftJoin('l.categorie', 'c')->addSelect('c')
            ->leftJoin('l.editeur', 'e')->addSelect('e');

        if ($q) {
            $qb->andWhere('l.titre LIKE :q')->setParameter('q', '%'.$q.'%');
        }
        if ($cat) {
            $qb->andWhere('l.categorie = :cat')->setParameter('cat', $cat);
        }
        if ($auteur) {
            $qb->andWhere(':auteur MEMBER OF l.auteurs')->setParameter('auteur', $auteur);
        }
        if ($editeur) {
            $qb->andWhere('l.editeur = :ed')->setParameter('ed', $editeur);
        }

        return $qb->orderBy('l.titre', 'ASC')->getQuery()->getResult();
    }
    public function findByKeywords(string $q, int $limit = 8): array
{
    return $this->createQueryBuilder('l')
        ->leftJoin('l.auteurs', 'a')->addSelect('a')
        ->leftJoin('l.categorie', 'c')->addSelect('c')
        ->andWhere('l.titre LIKE :q OR c.designation LIKE :q OR c.description LIKE :q OR a.nom LIKE :q OR a.prenom LIKE :q')
        ->setParameter('q', '%'.$q.'%')
        ->setMaxResults($limit)
        ->getQuery()->getResult();
}
}