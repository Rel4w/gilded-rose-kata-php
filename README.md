# Gilded Rose — PHP

Transposition PHP de la correction Java du kata Gilded Rose.
Le comportement est protégé par des tests de caractérisation et un golden
master, puis le code est découpé en objets responsables d'un seul type d'item.

## Installation

```sh
composer install
```

Le projet fonctionne avec PHP 8.0 ou plus récent.

## Lancer les tests

```sh
composer tests
# ou
./vendor/bin/phpunit
```

Vérifications optionnelles :

```sh
composer check-cs   # Easy Coding Standard
composer phpstan    # analyse statique
```

> `phpstan` signale encore deux erreurs préexistantes dans
> `fixtures/texttest_fixture.php` (le fixture du kata), hors du code de la
> solution.

## Architecture

```text
GildedRose
  └── ItemUpdaterFactory
        └── ItemUpdater (interface)
              └── BaseItemUpdater (gabarit d'une journée)
                    ├── DegradingItemUpdater (normal : taux 1, conjured : taux 2)
                    ├── AgedBrieUpdater
                    ├── BackstagePassUpdater
                    └── SulfurasUpdater (aucune évolution)
```

- `src/GildedRose.php` — point d'entrée : parcourt l'inventaire et délègue.
- `src/ItemUpdaterFactory.php` — choisit la règle selon le nom de l'item.
- `src/BaseItemUpdater.php` — déroule une journée : qualité, `sellIn`, puis
  second ajustement si l'item est périmé. Les bornes 0 et 50 y vivent une seule
  fois.
- `src/*Updater.php` — une règle métier par classe.
- `src/Item.php` — **inchangé** : la classe `Item` et ses champs publics ne sont
  pas modifiés, comme l'exige le kata.

Ajouter un type d'item revient à écrire un `ItemUpdater` et à l'enregistrer
dans la fabrique : le reste du code ne change pas.

## Tests

- `tests/GildedRoseTest.php` — 26 tests de caractérisation (normal, péremption,
  bornes, Aged Brie, Sulfuras, seuils Backstage, Conjured, inventaire multiple,
  entrées invalides).
- `tests/GoldenMasterTest.php` — 3 690 scénarios sur 3 jours comparés à
  `tests/resources/golden-master.txt`.
- `tests/ApprovalTest.php` — snapshots d'approbation du kata d'origine.

Pour régénérer le golden master après un changement de comportement voulu :

```sh
UPDATE_GOLDEN_MASTER=1 ./vendor/bin/phpunit --filter GoldenMasterTest
```

## Fixture en ligne de commande

```sh
php fixtures/texttest_fixture.php 10
```

Les règles métier complètes sont dans `GildedRoseRequirements.md` et
`GildedRoseRequirements_fr.md`.
