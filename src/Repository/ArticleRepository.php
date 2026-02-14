<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

   /**
    * @return Article[] Returns an array of Article objects
    */
   public function getArticles(): array
   {
       return $this->createQueryBuilder('a')
        //    ->andWhere('a.exampleField = :val')
        //    ->setParameter('val')
           ->orderBy('a.id', 'ASC')
        //    ->setMaxResults(10)
           ->getQuery()
           ->getResult()
       ;
   }

      public function getArticlebySlug(string $slug): array
   {
       return $this->createQueryBuilder('a')
            ->andWhere('a.slug = :val')
           ->setParameter('val', $slug)
           ->orderBy('a.id', 'ASC')
        //    ->setMaxResults(10)
           ->getQuery()
           ->getResult()
       ;
   }

   public function findOneBySomeField($value): ?Article
   {
       return $this->createQueryBuilder('a')
           ->andWhere('a.exampleField = :val')
           ->setParameter('val', $value)
           ->getQuery()
           ->getOneOrNullResult()
       ;
   }

   public function getArticlesByUserId(int $userId): array
{
    return $this->createQueryBuilder('a')
        ->andWhere('a.user = :user_Id')
        ->setParameter('user_Id', $userId)
        ->orderBy('a.id', 'ASC')
        ->getQuery()
        ->getResult();
}
}
