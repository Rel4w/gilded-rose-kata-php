<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Sulfuras is legendary: it is never sold and never loses quality.
 */
final class SulfurasUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        // Nothing changes.
    }
}
