<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    private const BACKSTAGE_DOUBLE_INCREASE_THRESHOLD = 11;

    private const BACKSTAGE_TRIPLE_INCREASE_THRESHOLD = 6;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($this->isSulfuras($item)) {
            return;
        }

        $this->updateQualityForTheDay($item);
        $this->decreaseSellIn($item);

        if ($this->isExpired($item)) {
            $this->updateQualityOnceExpired($item);
        }
    }

    private function updateQualityForTheDay(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);

                break;
            case self::BACKSTAGE_PASSES:
                $this->increaseBackstagePassesQuality($item);

                break;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function updateQualityOnceExpired(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);

                break;
            case self::BACKSTAGE_PASSES:
                $item->quality = self::MIN_QUALITY;

                break;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function increaseBackstagePassesQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        $item->sellIn--;
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }
}
