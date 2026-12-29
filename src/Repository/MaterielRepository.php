<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    public function findByFilters(string $motCle, int $categorie, string $etat): array
    {
        $qb = $this->createQueryBuilder('m')->orderBy('m.nom');

        if ($motCle !== '') {
            $qb->andWhere('m.nom LIKE :motCle OR m.reference LIKE :motCle OR m.description LIKE :motCle')
            ->setParameter('motCle', '%'.$motCle.'%');
        }
        if ($categorie > 0) {
            $qb->andWhere('m.categorie = :categorie')->setParameter('categorie', $categorie);
        }
        if ($etat !== '') {
            $qb->andWhere('m.etat = :etat')->setParameter('etat', $etat);
        }

        return $qb->getQuery()->getResult();
    }
//    /**
//     * @return Materiel[] Returns an array of Materiel objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Materiel
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
