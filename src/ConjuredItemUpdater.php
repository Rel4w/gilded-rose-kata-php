<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Conjured items degrade twice as fast as normal items.
 */
final class ConjuredItemUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }
}
