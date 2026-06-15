<?php

declare(strict_types=1);

namespace App\Tests\Repository;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ReviewRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    private ReviewRepository $repository;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $this->entityManager = $container->get(EntityManagerInterface::class);
        $this->repository = $container->get(ReviewRepository::class);

        foreach ($this->repository->findAll() as $review) {
            $this->entityManager->remove($review);
        }

        $this->entityManager->flush();
    }

    public function testFindCompanyStatisticsCalculatesAverageAndSortsDescending(): void
    {
        $this->persistReview('Alpha Kft.', 5);
        $this->persistReview('Alpha Kft.', 3);
        $this->persistReview('Beta Zrt.', 4);
        $this->persistReview('Beta Zrt.', 4);
        $this->persistReview('Gamma Bt.', 2);

        $statistics = $this->repository->findCompanyStatistics();

        $this->assertCount(3, $statistics);

        $this->assertSame('Alpha Kft.', $statistics[0]['companyName']);
        $this->assertSame(2, $statistics[0]['reviewCount']);
        $this->assertSame(4.0, $statistics[0]['averageRating']);

        $this->assertSame('Beta Zrt.', $statistics[1]['companyName']);
        $this->assertSame(2, $statistics[1]['reviewCount']);
        $this->assertSame(4.0, $statistics[1]['averageRating']);

        $this->assertSame('Gamma Bt.', $statistics[2]['companyName']);
        $this->assertSame(1, $statistics[2]['reviewCount']);
        $this->assertSame(2.0, $statistics[2]['averageRating']);
    }

    public function testFindLatestFiltersByCompanyName(): void
    {
        $this->persistReview('Trustindex Kft.', 5, 'Első');
        $this->persistReview('Másik Cég', 4, 'Második');
        $this->persistReview('Trustindex Kft.', 3, 'Harmadik');

        $results = $this->repository->findLatest('trustindex');

        $this->assertCount(2, $results);
        $this->assertSame('Harmadik', $results[0]->getReviewText());
        $this->assertSame('Első', $results[1]->getReviewText());
    }

    public function testFindOverallSummaryAggregatesAcrossCompanies(): void
    {
        $this->persistReview('Alpha Kft.', 5);
        $this->persistReview('Alpha Kft.', 3);
        $this->persistReview('Beta Zrt.', 4);

        $summary = $this->repository->findOverallSummary();

        $this->assertSame(2, $summary['companyCount']);
        $this->assertSame(3, $summary['reviewCount']);
        $this->assertSame(4.0, $summary['averageRating']);
    }

    private function persistReview(string $companyName, int $rating, string $reviewText = 'Teszt vélemény'): void
    {
        $review = (new Review())
            ->setCompanyName($companyName)
            ->setRating($rating)
            ->setReviewText($reviewText)
            ->setAuthorEmail('test@example.com');

        $this->entityManager->persist($review);
        $this->entityManager->flush();
    }
}
