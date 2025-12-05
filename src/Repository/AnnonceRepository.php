<?php

namespace App\Repository;

use App\Entity\Annonce;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Annonce>
 */
class AnnonceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Annonce::class);
    }

       /**
        * @return Annonce[] Returns an array of Annonce objects
        */
       public function findByExampleField(): array
       {
           return $this->createQueryBuilder('a')
               ->andWhere('a.contenu LIKE :val')
               ->setParameter('val', '%vend%')
               ->orderBy('a.titre', 'ASC')
               ->setMaxResults(2)
               ->getQuery()
               ->getResult()
           ;
       }

       public function findOneBySomeField(): ?Annonce
       {
           return $this->createQueryBuilder('a')
            ->andWhere('a.titre = :titre')
            ->andWhere('a.maCategorie = :categorieId')
            ->setParameter('titre', 'Voiture')
            ->setParameter('categorieId', 1)
            ->getQuery()
            ->getOneOrNullResult();
       }

       public function countTotalAnnonces(): int
    {
        return $this->createQueryBuilder('a')
            ->select('count(a.id) as total')
            ->getQuery()
            ->getSingleScalarResult(); 
    }

    public function countByCategorie(): array
    {
        return $this->createQueryBuilder('a')
            ->select('c.libelle as nom, count(a.id) as total') 
            ->join('a.maCategorie', 'c') 
            ->groupBy('c.id') 
            ->getQuery()
            ->getResult();
    }
}
