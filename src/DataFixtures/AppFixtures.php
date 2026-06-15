<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    /**
     * @var list<array{company: string, rating: int, text: string, email: string}>
     */
    private const REVIEWS = [
        ['company' => 'Trustindex Kft.', 'rating' => 5, 'text' => 'Kiváló szolgáltatás, a widget pár perc alatt fent volt az oldalunkon. Az ügyfélszolgálat is gyors és segítőkész.', 'email' => 'anna.kovacs@example.com'],
        ['company' => 'Trustindex Kft.', 'rating' => 4, 'text' => 'Nagyon elégedett vagyok, csak a kezdeti beállítás volt kicsit körülményes. Egyébként minden tökéletes.', 'email' => 'peter.nagy@example.com'],
        ['company' => 'Trustindex Kft.', 'rating' => 5, 'text' => 'A vélemények automatikus szinkronizálása óriási időmegtakarítás. Ajánlom minden webshopnak.', 'email' => 'gabor.toth@example.com'],
        ['company' => 'WebStudio Bt.', 'rating' => 4, 'text' => 'Profi csapat, határidőre dolgoznak. A kommunikáció lehetne kicsit gördülékenyebb.', 'email' => 'eszter.szabo@example.com'],
        ['company' => 'WebStudio Bt.', 'rating' => 3, 'text' => 'Az elkészült oldal rendben van, de néhány apró hibát utólag kellett javítani.', 'email' => 'laszlo.kis@example.com'],
        ['company' => 'CloudHost Zrt.', 'rating' => 5, 'text' => 'Stabil tárhely, gyors szerverek, kifogástalan rendelkezésre állás. Egy éve használjuk, soha nem volt leállás.', 'email' => 'monika.varga@example.com'],
        ['company' => 'CloudHost Zrt.', 'rating' => 5, 'text' => 'A support 0-24 elérhető és tényleg ért is hozzá. Korrekt árak.', 'email' => 'tamas.feher@example.com'],
        ['company' => 'CloudHost Zrt.', 'rating' => 4, 'text' => 'Megbízható szolgáltató, csak a kezelőfelület tűnik kicsit elavultnak.', 'email' => 'judit.balogh@example.com'],
        ['company' => 'QuickShip Logisztika', 'rating' => 2, 'text' => 'A csomag két nappal a vállalt határidő után érkezett, és az ügyfélszolgálatot nehéz volt elérni.', 'email' => 'zoltan.molnar@example.com'],
        ['company' => 'QuickShip Logisztika', 'rating' => 3, 'text' => 'Az ár-érték arány rendben van, de a kiszállítás pontossága javításra szorul.', 'email' => 'reka.horvath@example.com'],
        ['company' => 'GreenGarden Kertészet', 'rating' => 5, 'text' => 'Gyönyörű, egészséges növényeket kaptam, gondosan becsomagolva. Visszatérő vásárló lettem.', 'email' => 'krisztina.papp@example.com'],
        ['company' => 'GreenGarden Kertészet', 'rating' => 4, 'text' => 'Széles választék és kedves kiszolgálás. A weboldal kereshetősége fejleszthető lenne.', 'email' => 'andras.juhasz@example.com'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::REVIEWS as $data) {
            $review = (new Review())
                ->setCompanyName($data['company'])
                ->setRating($data['rating'])
                ->setReviewText($data['text'])
                ->setAuthorEmail($data['email']);

            $manager->persist($review);
        }

        $manager->flush();
    }
}
