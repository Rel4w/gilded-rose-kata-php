<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * An item that loses quality every day, and loses it twice as fast once expired
 * (the daily loss is applied a second time after the sell-by date).
 * The rate is the quality lost per day (1 for a normal item, 2 for a conjured one).
 */
final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $dailyRate
    ) {
    }

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item, $this->dailyRate);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->decreaseQuality($item, $this->dailyRate);
    }
}
