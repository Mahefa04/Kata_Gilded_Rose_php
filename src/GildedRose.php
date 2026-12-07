<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED = 'Conjured Mana Cake';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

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

        $this->updateItemQuality($item);

        $item->sellIn--;

        if ($item->sellIn < 0) {
            $this->updateExpiredItemQuality($item);
        }
    }

    private function updateItemQuality(Item $item): void
    {
        if ($this->isAgedBrie($item)) {
            $this->increaseQuality($item);
        } elseif ($this->isBackstagePass($item)) {
            $this->updateBackstagePass($item);
        } elseif ($this->isConjured($item)) {
            $this->decreaseQuality($item, 2);
        } else {
            $this->decreaseQuality($item, 1);
        }
    }

    private function updateExpiredItemQuality(Item $item): void
    {
        if ($this->isBackstagePass($item)) {
            $item->quality = self::MIN_QUALITY;
            return;
        }

        if ($this->isAgedBrie($item)) {
            $this->increaseQuality($item);
            return;
        }

        if ($this->isConjured($item)) {
            $this->decreaseQuality($item, 2);
            return;
        }

        $this->decreaseQuality($item, 1);
    }

    private function updateBackstagePass(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < 11) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < 6) {
            $this->increaseQuality($item);
        }
    }

    private function increaseQuality(Item $item): void
    {
        $item->quality = min(
            self::MAX_QUALITY,
            $item->quality + 1
        );
    }

    private function decreaseQuality(Item $item, int $amount): void
    {
        $item->quality = max(
            self::MIN_QUALITY,
            $item->quality - $amount
        );
    }

    private function isAgedBrie(Item $item): bool
    {
        return $item->name === self::AGED_BRIE;
    }

    private function isBackstagePass(Item $item): bool
    {
        return $item->name === self::BACKSTAGE_PASSES;
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }

    private function isConjured(Item $item): bool
    {
        return $item->name === self::CONJURED;
    }
}
