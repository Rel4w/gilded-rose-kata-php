<?php

declare(strict_types=1);

namespace GildedRose;

final class NormalItemUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->decreaseQuality($item);
    }
}
