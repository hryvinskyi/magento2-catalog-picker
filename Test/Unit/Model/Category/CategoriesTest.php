<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Model\Category;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;
use Hryvinskyi\CatalogPicker\Model\Category\Categories;
use Hryvinskyi\CatalogPicker\Model\Category\CategoryRowsInterface;
use Hryvinskyi\CatalogPicker\Model\Category\Tree;
use Hryvinskyi\CatalogPicker\Model\StoreViewsInterface;
use Hryvinskyi\CatalogPicker\Test\Unit\Fake\PlainValues;
use PHPUnit\Framework\TestCase;

/**
 * A page that keeps the ids of categories gets them back as a person knows them
 */
class CategoriesTest extends TestCase
{
    /**
     * @return void
     */
    public function testChosenCategoriesComeInTheOrderTheyWereChosenAndOneThatIsGoneIsLeftOut(): void
    {
        $rows = self::createStub(CategoryRowsInterface::class);
        $rows->method('read')->willReturn([
            2 => ['path' => '1/2', 'position' => 1, 'name' => 'Shop', 'enabled' => true],
            6 => ['path' => '1/2/6', 'position' => 1, 'name' => 'New', 'enabled' => true],
            7 => ['path' => '1/2/7', 'position' => 2, 'name' => 'Bags', 'enabled' => true],
        ]);
        $storeViews = self::createStub(StoreViewsInterface::class);
        $storeViews->method('rootCategoryOf')->willReturn(2);

        $chosen = (new Categories($rows, $storeViews, new Tree(), new PlainValues()))->chosen([7, 99, 6], 1);

        self::assertSame(
            ['Bags', 'New'],
            array_map(static fn (CategoryInterface $category): string => $category->getName(), $chosen)
        );
    }
}
