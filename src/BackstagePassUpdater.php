<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater extends BaseItemUpdater
{
    private const DOUBLE_INCREASE_THRESHOLD = 11;

    private const TRIPLE_INCREASE_THRESHOLD = 6;

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < self::DOUBLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < self::TRIPLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->resetQuality($item);
    }
}
