<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Model\Category;

use Hryvinskyi\CatalogPicker\Model\Category\Tree;
use PHPUnit\Framework\TestCase;

/**
 * The categories below the root of a store view, in the order a person reads a tree in, each with its way down
 */
class TreeTest extends TestCase
{
    private const ROOT = 2;
    private const OTHER_ROOT = 3;

    /**
     * Rows of the catalogue as the database has them, in no order of the tree
     */
    private const ROWS = [
        1 => ['path' => '1', 'position' => 0, 'name' => 'Root Catalog', 'enabled' => true],
        5 => ['path' => '1/2/5', 'position' => 3, 'name' => 'Sale', 'enabled' => false],
        8 => ['path' => '1/2/7/8', 'position' => 9, 'name' => 'Totes', 'enabled' => true],
        2 => ['path' => '1/2', 'position' => 1, 'name' => 'Shop', 'enabled' => true],
        7 => ['path' => '1/2/7', 'position' => 1, 'name' => 'Bags', 'enabled' => true],
        6 => ['path' => '1/2/6', 'position' => 1, 'name' => 'New', 'enabled' => true],
        3 => ['path' => '1/3', 'position' => 2, 'name' => 'Trade', 'enabled' => true],
        9 => ['path' => '1/3/9', 'position' => 1, 'name' => 'Bags', 'enabled' => true],
        4 => ['path' => '1/2/40/4', 'position' => 1, 'name' => 'Lost', 'enabled' => true],
    ];

    /**
     * @return void
     */
    public function testEachCategoryOfTheStoreViewIsFollowedByItsBranchAndSiblingsStandByPositionThenById(): void
    {
        self::assertSame(
            [
                ['id' => 6, 'parentId' => null, 'path' => ['New'], 'enabled' => true],
                ['id' => 7, 'parentId' => null, 'path' => ['Bags'], 'enabled' => true],
                ['id' => 8, 'parentId' => 7, 'path' => ['Bags', 'Totes'], 'enabled' => true],
                ['id' => 5, 'parentId' => null, 'path' => ['Sale'], 'enabled' => false],
            ],
            (new Tree())->below(self::ROWS, self::ROOT),
            'neither the roots, nor another root\'s categories, nor one whose parent is gone'
        );
    }

    /**
     * @return void
     */
    public function testWhenSeveralRootsAreShownEachWayDownBeginsWithTheNameOfItsRoot(): void
    {
        self::assertSame(
            [['Shop', 'New'], ['Shop', 'Bags'], ['Shop', 'Bags', 'Totes'], ['Shop', 'Sale'], ['Trade', 'Bags']],
            array_column((new Tree())->below(self::ROWS, null), 'path')
        );
        self::assertSame(
            [['New'], ['Bags'], ['Bags', 'Totes'], ['Sale']],
            array_column(
                (new Tree())->below(array_diff_key(self::ROWS, [self::OTHER_ROOT => true, 9 => true]), null),
                'path'
            ),
            'one root alone goes without saying'
        );
    }
}
