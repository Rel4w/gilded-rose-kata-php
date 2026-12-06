<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Template of a daily update: the quality changes, the sell-in date decreases,
 * then an expired item gets a second quality adjustment.
 * Subclasses only define how their quality evolves.
 */
abstract class BaseItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    final public function update(Item $item): void
    {
        $this->updateQualityForTheDay($item);
        $item->sellIn--;

        if ($this->isExpired($item)) {
            $this->updateQualityOnceExpired($item);
        }
    }

    abstract protected function updateQualityForTheDay(Item $item): void;

    abstract protected function updateQualityOnceExpired(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }

    protected function resetQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
