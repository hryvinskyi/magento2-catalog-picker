<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Model\Admin;

use Hryvinskyi\CatalogPicker\Model\Admin\WindowAccess;
use Magento\Framework\AuthorizationInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A window opens for whoever holds one of the rights registered for it, and for nobody else
 */
class WindowAccessTest extends TestCase
{
    /**
     * @return array<string,array{list<string>,bool,bool}>
     */
    public static function rights(): array
    {
        return [
            'one of the rights to the products' => [['Shelf::edit'], true, false],
            'the right to the categories' => [['Magento_Catalog::categories'], false, true],
            'a right registered for neither' => [['Magento_Cms::page'], false, false],
        ];
    }

    /**
     * @param list<string> $held The rights the administrator has
     * @param bool $products
     * @param bool $categories
     * @return void
     */
    #[DataProvider('rights')]
    public function testAnyRightRegisteredForAWindowOpensThatWindowAlone(
        array $held,
        bool $products,
        bool $categories
    ): void {
        $authorization = self::createStub(AuthorizationInterface::class);
        $authorization->method('isAllowed')
            ->willReturnCallback(static fn (string $right): bool => in_array($right, $held, true));
        $access = new WindowAccess(
            $authorization,
            ['catalogue' => 'Magento_Catalog::products', 'shelf' => 'Shelf::edit'],
            ['catalogue' => 'Magento_Catalog::categories']
        );

        self::assertSame($products, $access->mayChooseProducts());
        self::assertSame($categories, $access->mayChooseCategories());
    }
}
