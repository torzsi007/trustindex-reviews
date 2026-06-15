# Trustindex – Cégértékelő minialkalmazás

Symfony 7.4 alapú webalkalmazás, amelyben felhasználók véleményt írhatnak cégekről. A vélemények nyilvánosak, listázhatók a főoldalon, részletezhetők, és cégenkénti, illetve összesített statisztika is elérhető.

## Funkciók

- **Új vélemény beküldése** – Symfony Form (`ReviewType`) + szerveroldali validáció, sikeres mentés után flash üzenet: „Köszönjük a véleményed!”
- **Vélemények listázása** (főoldal) – cégnév, csillagos értékelés, csonkított véleményszöveg, dátum
- **Vélemény részletező oldal** – külön route és controller action (`/review/{id}`)
- **Cégstatisztika** (`/companies`) – cégenkénti darabszám és átlagos értékelés, átlag szerint csökkenő sorrendben
- **Bónusz – keresés:** cégnév alapján a főoldalon (`?q=`)
- **Bónusz – extra:**
  - összesített statisztika a `/companies` oldal tetején (cégek száma, összes vélemény, globális átlag)
  - vizuális értékelés-sáv cégenként + gyors link az adott cég véleményeire
  - betölthető demo adatok (Doctrine Fixtures), hogy az alkalmazás azonnal kipróbálható legyen

## Követelmények

- PHP 8.2+ (fejlesztve: 8.3)
- Composer
- SQLite (a PHP-be épített `pdo_sqlite`, nincs külön adatbázis-szerver)

## Telepítés és futtatás

```bash
# 1. Függőségek telepítése
composer install

# 2. Adatbázis séma létrehozása migrációval
php bin/console doctrine:migrations:migrate --no-interaction

# 3. (opcionális) Demo adatok betöltése
php bin/console doctrine:fixtures:load --no-interaction

# 4. Fejlesztői szerver indítása
symfony serve
# vagy Symfony CLI nélkül:
php -S localhost:8000 -t public
```

Az alkalmazás ezután elérhető: `http://localhost:8000`

## Adatbázis

Az alkalmazás SQLite-ot használ.

- Fejlesztői adatbázis: `var/data.db`
- Teszt adatbázis: `var/data_test.db` (a teszt futtatáskor automatikusan létrejön)

Migrációk futtatása:

```bash
php bin/console doctrine:migrations:migrate
```

Új migráció generálása entitás módosítás után:

```bash
php bin/console doctrine:migrations:diff
```

## Tesztek

```bash
php bin/phpunit
```

A teszt-adatbázis sémája a tesztek indításakor automatikusan felépül (`tests/bootstrap.php`).

- **Unit tesztek:**
  - `ReviewRepositoryTest` – átlagszámítás, átlag szerinti rendezés, cégnév-keresés, összesített statisztika
  - `ReviewTest` – entitás lifecycle (`created_at` / `updated_at` automatikus beállítása), fluent setterek
- **Funkcionális tesztek:**
  - `ReviewControllerTest` – főoldal, érvényes és érvénytelen űrlap beküldés, flash üzenet, részletező és statisztika oldal

## Kódminőség

A projekt a Symfony kódszabványt követi (php-cs-fixer, `@Symfony` + `declare_strict_types`):

```bash
php vendor/bin/php-cs-fixer fix
```

A validációs szabályok egyetlen helyen, a `Review` entitáson vannak definiálva (DRY); a `ReviewType` form csak a megjelenítésért felel.

## Architektúra röviden

- **Controller** – vékony, csak a kérés-válasz folyamatot vezérli
- **Repository** – minden lekérdezési logika itt él (`findLatest`, `findCompanyStatistics`, `findOverallSummary`)
- **Entity** – adatmodell + validáció + lifecycle callback-ek (időbélyegek)
- **Form** – beviteli réteg, az entitáshoz kötve (`data_class`)

## Munkaidő napló

| Feladat | Becsült idő |
|---------|-------------|
| Projekt inicializálás, Symfony 7.4, csomagok | 45 perc |
| Review entitás, repository, migration | 45 perc |
| Form, validáció, controllerek | 1 óra |
| Twig nézetek, Bootstrap layout, CSS | 1 óra |
| Cégstatisztika + keresés + összesítő/extra UI | 1 óra |
| PHPUnit tesztek (unit + funkcionális) | 1,5 óra |
| Demo fixtures, kódminőség (php-cs-fixer, strict types) | 45 perc |
| README, végső ellenőrzés | 30 perc |
| **Összesen** | **~7 óra** |

## Projekt struktúra

```
src/
  Controller/     # ReviewController, CompanyController
  DataFixtures/   # AppFixtures (demo adatok)
  Entity/         # Review entitás (mapping + validáció + lifecycle)
  Form/           # ReviewType
  Repository/     # ReviewRepository (lekérdezési logika)
templates/        # Twig nézetek (egységes base.html.twig)
migrations/       # Doctrine migrációk
tests/            # PHPUnit tesztek (Entity, Repository, Controller)
```
