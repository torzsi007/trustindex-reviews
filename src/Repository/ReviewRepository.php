<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    /**
     * @return Review[]
     */
    public function findLatest(?string $companyName = null): array
    {
        $queryBuilder = $this->createQueryBuilder('r')
            ->orderBy('r.createdAt', 'DESC')
            ->addOrderBy('r.id', 'DESC');

        if (null !== $companyName && '' !== trim($companyName)) {
            $queryBuilder
                ->andWhere('LOWER(r.companyName) LIKE LOWER(:companyName)')
                ->setParameter('companyName', '%'.trim($companyName).'%');
        }

        return $queryBuilder
            ->getQuery()
            ->getResult();
    }

    /**
     * @return array<int, array{companyName: string, reviewCount: int, averageRating: float}>
     */
    public function findCompanyStatistics(): array
    {
        $rows = $this->createQueryBuilder('r')
            ->select('r.companyName AS companyName')
            ->addSelect('COUNT(r.id) AS reviewCount')
            ->addSelect('AVG(r.rating) AS averageRating')
            ->groupBy('r.companyName')
            ->orderBy('averageRating', 'DESC')
            ->addOrderBy('r.companyName', 'ASC')
            ->getQuery()
            ->getArrayResult();

        return array_map(
            static fn (array $row): array => [
                'companyName' => (string) $row['companyName'],
                'reviewCount' => (int) $row['reviewCount'],
                'averageRating' => round((float) $row['averageRating'], 2),
            ],
            $rows,
        );
    }

    /**
     * @return array{companyCount: int, reviewCount: int, averageRating: float}
     */
    public function findOverallSummary(): array
    {
        $row = $this->createQueryBuilder('r')
            ->select('COUNT(DISTINCT r.companyName) AS companyCount')
            ->addSelect('COUNT(r.id) AS reviewCount')
            ->addSelect('AVG(r.rating) AS averageRating')
            ->getQuery()
            ->getSingleResult();

        return [
            'companyCount' => (int) $row['companyCount'],
            'reviewCount' => (int) $row['reviewCount'],
            'averageRating' => round((float) $row['averageRating'], 2),
        ];
    }
}
