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
            if (! $this->isAgedBrie($item) && ! $this->isBackstagePasses($item)) {
                if (! $this->isSulfuras($item)) {
                    $this->decreaseQuality($item);
                }
            } else {
                $this->increaseQuality($item);

                if ($this->isBackstagePasses($item)) {
                    if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_THRESHOLD) {
                        $this->increaseQuality($item);
                    }

                    if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_THRESHOLD) {
                        $this->increaseQuality($item);
                    }
                }
            }

            if (! $this->isSulfuras($item)) {
                $item->sellIn--;
            }

            if ($this->isExpired($item)) {
                if (! $this->isAgedBrie($item)) {
                    if (! $this->isBackstagePasses($item)) {
                        if (! $this->isSulfuras($item)) {
                            $this->decreaseQuality($item);
                        }
                    } else {
                        $item->quality = self::MIN_QUALITY;
                    }
                } else {
                    $this->increaseQuality($item);
                }
            }
        }
    }

    private function isAgedBrie(Item $item): bool
    {
        return $item->name === self::AGED_BRIE;
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }

    private function isBackstagePasses(Item $item): bool
    {
        return $item->name === self::BACKSTAGE_PASSES;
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
