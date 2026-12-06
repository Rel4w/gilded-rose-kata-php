<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use TypeError;

/**
 * Characterization tests: they freeze the current behavior of
 * {@see GildedRose::updateQuality()} so that it can be refactored without
 * regressions.
 */
final class GildedRoseTest extends TestCase
{
    private const NORMAL = '+5 Dexterity Vest';

    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    // --- Normal item ---

    public function testNormalItemLosesOneQualityAndOneSellInPerDay(): void
    {
        $this->assertState($this->updateOnce(self::NORMAL, 10, 20), 9, 19);
    }

    public function testNormalItemLosesTwoQualityOncePastSellByDate(): void
    {
        $this->assertState($this->updateOnce(self::NORMAL, 0, 20), -1, 18);
    }

    public function testNormalItemKeepsDegradingTwiceAsFastWhenAlreadyExpired(): void
    {
        $this->assertState($this->updateOnce(self::NORMAL, -5, 20), -6, 18);
    }

    public function testNormalItemQualityIsNeverNegative(): void
    {
        $this->assertState($this->updateOnce(self::NORMAL, 5, 0), 4, 0);
    }

    public function testExpiredNormalItemQualityIsNeverNegative(): void
    {
        $this->assertState($this->updateOnce(self::NORMAL, 0, 1), -1, 0);
        $this->assertState($this->updateOnce(self::NORMAL, -1, 0), -2, 0);
    }

    // --- Aged Brie ---

    public function testAgedBrieGainsOneQualityPerDay(): void
    {
        $this->assertState($this->updateOnce(self::AGED_BRIE, 5, 10), 4, 11);
    }

    public function testAgedBrieGainsTwoQualityOncePastSellByDate(): void
    {
        $this->assertState($this->updateOnce(self::AGED_BRIE, 0, 10), -1, 12);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $this->assertState($this->updateOnce(self::AGED_BRIE, 5, 50), 4, 50);
    }

    public function testExpiredAgedBrieQualityNeverExceedsFifty(): void
    {
        $this->assertState($this->updateOnce(self::AGED_BRIE, 0, 49), -1, 50);
        $this->assertState($this->updateOnce(self::AGED_BRIE, -1, 50), -2, 50);
    }

    // --- Sulfuras ---

    public function testSulfurasNeverChanges(): void
    {
        $this->assertState($this->updateOnce(self::SULFURAS, 0, 80), 0, 80);
    }

    public function testSulfurasNeverChangesEvenWithNegativeSellIn(): void
    {
        $this->assertState($this->updateOnce(self::SULFURAS, -1, 80), -1, 80);
    }

    // --- Backstage passes ---

    public function testBackstagePassGainsOneQualityWhenMoreThanTenDaysLeft(): void
    {
        $this->assertState($this->updateOnce(self::BACKSTAGE, 15, 20), 14, 21);
        $this->assertState($this->updateOnce(self::BACKSTAGE, 11, 20), 10, 21);
    }

    public function testBackstagePassGainsTwoQualityWhenTenDaysOrLess(): void
    {
        $this->assertState($this->updateOnce(self::BACKSTAGE, 10, 20), 9, 22);
        $this->assertState($this->updateOnce(self::BACKSTAGE, 6, 20), 5, 22);
    }

    public function testBackstagePassGainsThreeQualityWhenFiveDaysOrLess(): void
    {
        $this->assertState($this->updateOnce(self::BACKSTAGE, 5, 20), 4, 23);
        $this->assertState($this->updateOnce(self::BACKSTAGE, 1, 20), 0, 23);
    }

    public function testBackstagePassDropsToZeroAfterTheConcert(): void
    {
        $this->assertState($this->updateOnce(self::BACKSTAGE, 0, 20), -1, 0);
        $this->assertState($this->updateOnce(self::BACKSTAGE, -1, 20), -2, 0);
    }

    public function testBackstagePassQualityNeverExceedsFifty(): void
    {
        $this->assertState($this->updateOnce(self::BACKSTAGE, 15, 50), 14, 50);
        $this->assertState($this->updateOnce(self::BACKSTAGE, 10, 49), 9, 50);
        $this->assertState($this->updateOnce(self::BACKSTAGE, 5, 48), 4, 50);
    }

    // --- Conjured items ---

    public function testConjuredItemLosesTwoQualityPerDay(): void
    {
        $this->assertState($this->updateOnce(self::CONJURED, 10, 20), 9, 18);
    }

    public function testConjuredItemLosesFourQualityOncePastSellByDate(): void
    {
        $this->assertState($this->updateOnce(self::CONJURED, 0, 20), -1, 16);
        $this->assertState($this->updateOnce(self::CONJURED, -3, 20), -4, 16);
    }

    public function testConjuredItemQualityIsNeverNegative(): void
    {
        $this->assertState($this->updateOnce(self::CONJURED, 5, 1), 4, 0);
        $this->assertState($this->updateOnce(self::CONJURED, 5, 0), 4, 0);
        $this->assertState($this->updateOnce(self::CONJURED, 0, 3), -1, 0);
    }

    public function testAnyItemWhoseNameStartsWithConjuredIsConjured(): void
    {
        $this->assertState($this->updateOnce('Conjured Elixir of the Mongoose', 5, 10), 4, 8);
    }

    // --- Several items / several days ---

    public function testEachItemOfTheInventoryIsUpdatedIndependently(): void
    {
        $items = [
            new Item(self::NORMAL, 10, 20),
            new Item(self::AGED_BRIE, 2, 0),
            new Item(self::SULFURAS, 0, 80),
        ];

        (new GildedRose($items))->updateQuality();

        $this->assertState($items[0], 9, 19);
        $this->assertState($items[1], 1, 1);
        $this->assertState($items[2], 0, 80);
    }

    public function testNormalItemDegradesOverSeveralDaysAcrossTheSellByDate(): void
    {
        $item = new Item(self::NORMAL, 2, 10);
        $app = new GildedRose([$item]);

        $app->updateQuality(); // 1, 9
        $app->updateQuality(); // 0, 8
        $this->assertState($item, 0, 8);

        $app->updateQuality(); // -1, 6
        $this->assertState($item, -1, 6);
    }

    public function testEmptyInventoryIsSupported(): void
    {
        (new GildedRose([]))->updateQuality();

        $this->addToAssertionCount(1);
    }

    // --- Invalid input is reported, not hidden ---

    public function testNullInventoryIsRejectedAtConstruction(): void
    {
        $this->expectException(TypeError::class);

        /* @phpstan-ignore-next-line */
        new GildedRose(null);
    }

    public function testNullItemIsRejected(): void
    {
        $items = [null];
        /* @phpstan-ignore-next-line */
        $app = new GildedRose($items);

        $this->expectException(InvalidArgumentException::class);

        $app->updateQuality();
    }

    public function testItemWithoutNameIsRejected(): void
    {
        $this->expectException(TypeError::class);

        /* @phpstan-ignore-next-line */
        new Item(null, 5, 10);
    }

    private function updateOnce(string $name, int $sellIn, int $quality): Item
    {
        $item = new Item($name, $sellIn, $quality);
        (new GildedRose([$item]))->updateQuality();

        return $item;
    }

    private function assertState(Item $item, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertSame($expectedSellIn, $item->sellIn);
        $this->assertSame($expectedQuality, $item->quality);
    }
}
