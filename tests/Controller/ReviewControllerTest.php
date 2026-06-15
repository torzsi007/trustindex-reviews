<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use App\Tests\Support\ReviewDatabaseCleaner;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ReviewControllerTest extends WebTestCase
{
    use ReviewDatabaseCleaner;

    protected function setUp(): void
    {
        parent::setUp();

        self::ensureKernelShutdown();
    }

    private function bootClientAndClearDatabase(): void
    {
        $client = static::createClient();
        $this->clearReviews();

        self::ensureKernelShutdown();
    }

    public function testHomepageDisplaysReviewFormAndList(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Új vélemény');
        $this->assertSelectorExists('form');
    }

    public function testSubmitReviewShowsFlashMessageAndPersistsData(): void
    {
        $this->bootClientAndClearDatabase();
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $form = $crawler->selectButton('Vélemény beküldése')->form([
            'review[companyName]' => 'Trustindex Kft.',
            'review[rating]' => 5,
            'review[reviewText]' => 'Kiváló szolgáltatás, ajánlom mindenkinek!',
            'review[authorEmail]' => 'user@example.com',
        ]);

        $client->submit($form);
        $client->followRedirect();

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.alert-success', 'Köszönjük a véleményed!');

        /** @var ReviewRepository $repository */
        $repository = static::getContainer()->get(ReviewRepository::class);
        $review = $repository->findOneBy(['companyName' => 'Trustindex Kft.']);

        $this->assertInstanceOf(Review::class, $review);
        $this->assertSame(5, $review->getRating());
        $this->assertSame('user@example.com', $review->getAuthorEmail());
    }

    public function testSubmitInvalidReviewShowsValidationErrorsAndDoesNotPersist(): void
    {
        $this->bootClientAndClearDatabase();
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $form = $crawler->selectButton('Vélemény beküldése')->form([
            'review[companyName]' => '',
            'review[rating]' => 9,
            'review[reviewText]' => '',
            'review[authorEmail]' => 'ervenytelen-email',
        ]);

        $client->submit($form);

        $this->assertSelectorTextContains('body', 'Add meg a cég nevét.');
        $this->assertSelectorTextContains('body', 'Az értékelés 1 és 5 közötti egész szám lehet.');
        $this->assertSelectorTextContains('body', 'Érvényes e-mail címet adj meg.');

        /** @var ReviewRepository $repository */
        $repository = static::getContainer()->get(ReviewRepository::class);
        $this->assertCount(0, $repository->findAll());
    }

    public function testReviewDetailPageIsAccessible(): void
    {
        $this->bootClientAndClearDatabase();
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);

        $review = (new Review())
            ->setCompanyName('Részletes Cég')
            ->setRating(4)
            ->setReviewText('Részletes vélemény szövege.')
            ->setAuthorEmail('detail@example.com');

        $entityManager->persist($review);
        $entityManager->flush();

        $client->request('GET', '/review/'.$review->getId());

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Részletes Cég');
        $this->assertSelectorTextContains('p.lead', 'Részletes vélemény szövege.');
    }

    public function testCompanyStatisticsPageDisplaysAggregatedData(): void
    {
        $this->bootClientAndClearDatabase();
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);

        $review = (new Review())
            ->setCompanyName('Stat Cég')
            ->setRating(5)
            ->setReviewText('Statisztika teszt')
            ->setAuthorEmail('stat@example.com');

        $entityManager->persist($review);
        $entityManager->flush();

        $client->request('GET', '/companies');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Stat Cég');
        $this->assertSelectorTextContains('.badge.text-bg-success', '5');
    }
}
