<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Applies the daily update rules of one kind of item.
 */
interface ItemUpdater
{
    public function update(Item $item): void;
}
