<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private function updateItem(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();

        return $item;
    }

    // 1. OBJETS NORMAUX

    public function testNormalItemQualityDecreasesByOne(): void
    {
        $item = $this->updateItem(new Item('foo', 5, 10));

        self::assertSame(9, $item->quality);
        self::assertSame(4, $item->sellIn);
    }

    public function testNormalItemQualityNeverGoesBelowZero(): void
    {
        $item = $this->updateItem(new Item('foo', 5, 0));

        self::assertSame(0, $item->quality);
    }

    public function testExpiredNormalItemDecreasesTwiceAsFast(): void
    {
        $item = $this->updateItem(new Item('foo', 0, 10));

        self::assertSame(8, $item->quality);
        self::assertSame(-1, $item->sellIn);
    }

    // 2. AGED BRIE

    public function testAgedBrieIncreasesInQuality(): void
    {
        $item = $this->updateItem(new Item('Aged Brie', 5, 10));

        self::assertSame(11, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $item = $this->updateItem(new Item('Aged Brie', 5, 50));

        self::assertSame(50, $item->quality);
    }

    public function testExpiredAgedBrieIncreasesTwiceAsFast(): void
    {
        $item = $this->updateItem(new Item('Aged Brie', 0, 10));

        self::assertSame(12, $item->quality);
    }

    // 3. SULFURAS

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->updateItem(
            new Item('Sulfuras, Hand of Ragnaros', 5, 80)
        );

        self::assertSame(80, $item->quality);
        self::assertSame(5, $item->sellIn);
    }

    // 4. BACKSTAGE PASSES

    public function testBackstagePassIncreasesByOneWhenFarFromConcert(): void
    {
        $item = $this->updateItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 10)
        );

        self::assertSame(11, $item->quality);
    }

    public function testBackstagePassIncreasesByTwoWhenConcertIsNear(): void
    {
        $item = $this->updateItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 10)
        );

        self::assertSame(12, $item->quality);
    }

    public function testBackstagePassIncreasesByThreeWhenConcertIsVeryNear(): void
    {
        $item = $this->updateItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 10)
        );

        self::assertSame(13, $item->quality);
    }

    public function testBackstagePassQualityBecomesZeroAfterConcert(): void
    {
        $item = $this->updateItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 0, 10)
        );

        self::assertSame(0, $item->quality);
    }

    public function testBackstagePassQualityNeverExceedsFifty(): void
    {
        $item = $this->updateItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49)
        );

        self::assertSame(50, $item->quality);
    }

    // 5. CONJURED

    public function testConjuredItemDecreasesByTwo(): void
    {
        $item = $this->updateItem(new Item('Conjured Mana Cake', 5, 10));

        self::assertSame(8, $item->quality);
    }

    public function testExpiredConjuredItemDecreasesByFour(): void
    {
        $item = $this->updateItem(new Item('Conjured Mana Cake', 0, 10));

        self::assertSame(6, $item->quality);
    }

    public function testConjuredQualityNeverGoesBelowZero(): void
    {
        $item = $this->updateItem(new Item('Conjured Mana Cake', 5, 1));

        self::assertSame(0, $item->quality);
    }

    // 6. PLUSIEURS OBJETS

    public function testMultipleItemsAreUpdated(): void
    {
        $items = [
            new Item('foo', 5, 10),
            new Item('Aged Brie', 5, 10),
            new Item('Conjured Mana Cake', 5, 10),
        ];

        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();

        self::assertSame(9, $items[0]->quality);
        self::assertSame(11, $items[1]->quality);
        self::assertSame(8, $items[2]->quality);
    }
}
