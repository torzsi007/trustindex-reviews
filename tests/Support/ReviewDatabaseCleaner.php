<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;

trait ReviewDatabaseCleaner
{
    protected function clearReviews(): void
    {
        $container = static::getContainer();

        /** @var ReviewRepository $repository */
        $repository = $container->get(ReviewRepository::class);

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);

        foreach ($repository->findAll() as $review) {
            $entityManager->remove($review);
        }

        $entityManager->flush();
    }
}
