<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Controller\Adminhtml\Categories;

use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\AsksAsTheWindows;
use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\Made;
use Magento\Catalog\Test\Fixture\Category as CategoryFixture;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\TestCase\AbstractBackendController;

/**
 * The tree the window of categories shows, asked through its address
 */
#[AppArea('adminhtml'), AppIsolation(true), DbIsolation(true)]
class TreeTest extends AbstractBackendController
{
    use AsksAsTheWindows;

    private const TREE = 'backend/catalog_picker/categories/tree';
    private const DEFAULT_STORE_VIEW = 1;

    /**
     * @var string
     */
    protected $resource = 'Magento_Catalog::categories';

    /**
     * @var string
     */
    protected $uri = self::TREE;

    /**
     * @var string
     */
    protected $httpMethod = HttpRequest::METHOD_GET;

    /**
     * Without any of the rights registered for the window its address is closed
     *
     * @return void
     */
    public function testAclNoAccess(): void
    {
        $this->allowOnly('Magento_Catalog::products');
        $this->newExchange()->setMethod(HttpRequest::METHOD_GET);
        $this->follow(self::TREE . '/storeId/0');

        self::assertSame(403, $this->httpResponse()->getHttpResponseCode());
    }

    /**
     * @return void
     */
    #[
        DataFixture(CategoryFixture::class, ['name' => 'Footwear', 'is_active' => false], as: 'footwear'),
        DataFixture(CategoryFixture::class, ['name' => 'Winter', 'parent_id' => '$footwear.id$'], as: 'winter'),
        DataFixture(CategoryFixture::class, ['name' => 'Trade', 'parent_id' => 1], as: 'trade'),
        DataFixture(CategoryFixture::class, ['name' => 'Elsewhere', 'parent_id' => '$trade.id$'], as: 'elsewhere'),
    ]
    public function testTheRightToTheCategoriesReadsTheTreeOfAStoreViewAndWithoutOneThoseOfEveryRoot(): void
    {
        $this->allowOnly('Magento_Catalog::categories');
        $made = [Made::id('footwear'), Made::id('winter'), Made::id('elsewhere')];

        self::assertSame(
            [
                ['id' => $made[0], 'parentId' => null, 'path' => ['Footwear'], 'enabled' => false],
                ['id' => $made[1], 'parentId' => $made[0], 'path' => ['Footwear', 'Winter'], 'enabled' => true],
            ],
            $this->categories(self::DEFAULT_STORE_VIEW, $made)
        );
        self::assertSame(
            [
                ['Default Category', 'Footwear'],
                ['Default Category', 'Footwear', 'Winter'],
                ['Trade', 'Elsewhere'],
            ],
            array_column($this->categories(0, $made), 'path')
        );
    }

    /**
     * What the window is given of some categories
     *
     * @param int $storeId
     * @param list<int> $ids
     * @return list<mixed>
     */
    private function categories(int $storeId, array $ids): array
    {
        $answer = $this->read(self::TREE . '/storeId/' . $storeId);
        self::assertIsArray($answer['categories'] ?? null, (string) json_encode($answer));

        return array_values(array_filter(
            $answer['categories'],
            static fn (mixed $category): bool => is_array($category) && in_array($category['id'] ?? null, $ids, true)
        ));
    }
}
