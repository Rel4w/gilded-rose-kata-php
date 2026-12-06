<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->increaseQuality($item);
    }
}
