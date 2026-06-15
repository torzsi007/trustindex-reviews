<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Review;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class ReviewTest extends TestCase
{
    public function testPrePersistSetsCreatedAndUpdatedTimestamps(): void
    {
        $review = new Review();

        $this->assertNull($review->getCreatedAt());
        $this->assertNull($review->getUpdatedAt());

        $review->onPrePersist();

        $this->assertInstanceOf(DateTimeImmutable::class, $review->getCreatedAt());
        $this->assertInstanceOf(DateTimeImmutable::class, $review->getUpdatedAt());
        $this->assertSame(
            $review->getCreatedAt()->getTimestamp(),
            $review->getUpdatedAt()->getTimestamp(),
        );
    }

    public function testPreUpdateRefreshesUpdatedAtOnly(): void
    {
        $review = new Review();
        $review->onPrePersist();

        $originalCreatedAt = $review->getCreatedAt();

        $review->onPreUpdate();

        $this->assertSame($originalCreatedAt, $review->getCreatedAt());
        $this->assertGreaterThanOrEqual(
            $originalCreatedAt->getTimestamp(),
            $review->getUpdatedAt()->getTimestamp(),
        );
    }

    public function testFluentSettersReturnSameInstance(): void
    {
        $review = new Review();

        $this->assertSame($review, $review->setCompanyName('Teszt Kft.'));
        $this->assertSame($review, $review->setRating(4));
        $this->assertSame($review, $review->setReviewText('Szöveg'));
        $this->assertSame($review, $review->setAuthorEmail('a@b.hu'));
    }
}
