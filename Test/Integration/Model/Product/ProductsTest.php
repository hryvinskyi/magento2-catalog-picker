<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Model\Product;

use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\ProductsInterface;
use Hryvinskyi\CatalogPicker\Model\Product\Products;
use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\Made;
use Magento\Catalog\Model\Indexer\Product\Price\Processor as PriceIndex;
use Magento\Catalog\Model\Product\Action as ProductAction;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Store\Test\Fixture\Store as StoreFixture;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureBeforeTransaction;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * What is read of the catalogue itself: which products a search finds, and how each stands in a store view
 */
#[AppArea('adminhtml'), DbIsolation(true)]
class ProductsTest extends TestCase
{
    private const DEFAULT_STORE_VIEW = 1;

    /**
     * A store view keeps the currency it was first asked for, so each test begins with store views nobody asked yet
     *
     * @return void
     */
    protected function setUp(): void
    {
        $stores = Bootstrap::getObjectManager()->get(StoreManagerInterface::class);
        self::assertInstanceOf(StoreManagerInterface::class, $stores);
        $stores->reinitStores();
    }

    /**
     * @return void
     */
    #[
        DataFixture(ProductFixture::class, ['name' => 'Sailcloth 100% cotton', 'sku' => 'SC-1']),
        DataFixture(ProductFixture::class, ['name' => 'Sailcloth 100 denier', 'sku' => 'SD-2']),
    ]
    public function testEveryWordMustStandInTheNameOrInTheSkuAndASignIsOnlyASign(): void
    {
        self::assertSame(['Sailcloth 100 denier'], $this->found('sailcloth  sd-2'));
        self::assertSame(['Sailcloth 100% cotton'], $this->found('sailcloth 100%'));
        self::assertSame([], $this->found('sailcloth nylon'));
    }

    /**
     * @return void
     */
    #[
        DataFixture(ProductFixture::class, ['name' => 'Sextant A']),
        DataFixture(ProductFixture::class, ['name' => 'Sextant C']),
        DataFixture(ProductFixture::class, ['name' => 'Sextant B']),
    ]
    public function testWhatIsFoundComesByNameInPagesWithTheNumberOfAll(): void
    {
        $products = Bootstrap::getObjectManager()->create(Products::class, ['pageSize' => 2]);
        self::assertInstanceOf(Products::class, $products);

        $second = $products->find('sextant', 0, 2);

        self::assertSame(['Sextant C'], $this->names($second->getProducts()));
        self::assertSame([3, 2, 2], [$second->getTotal(), $second->getPage(), $second->getPageSize()]);
    }

    /**
     * With a second store view, since a shop with one alone keeps every value as the default
     *
     * @return void
     */
    #[
        DataFixtureBeforeTransaction(StoreFixture::class),
        DataFixture(ProductFixture::class, ['name' => 'Lighthouse'], as: 'lighthouse'),
    ]
    public function testAProductIsFoundAndShownAsTheStoreViewHasIt(): void
    {
        $id = Made::id('lighthouse');
        $action = Bootstrap::getObjectManager()->get(ProductAction::class);
        self::assertInstanceOf(ProductAction::class, $action);
        $action->updateAttributes([$id], ['name' => 'Leuchtturm', 'status' => 2], self::DEFAULT_STORE_VIEW);

        self::assertSame(['Leuchtturm'], $this->found('leuchtturm', self::DEFAULT_STORE_VIEW));
        self::assertFalse($this->only($id, self::DEFAULT_STORE_VIEW)->isEnabled());
        self::assertSame([], $this->found('leuchtturm'));
        self::assertTrue($this->only($id)->isEnabled());
    }

    /**
     * @return void
     */
    #[DataFixture(ProductFixture::class, ['name' => 'Foghorn', 'website_ids' => []], as: 'foghorn')]
    public function testAProductThatTheStoreViewDoesNotSellIsNotFoundThereButAnEarlierChoiceOfItIsKept(): void
    {
        self::assertSame([], $this->found('foghorn', self::DEFAULT_STORE_VIEW));
        self::assertSame(['Foghorn'], $this->found('foghorn'));
        self::assertSame('Foghorn', $this->only(Made::id('foghorn'), self::DEFAULT_STORE_VIEW)->getName());
    }

    /**
     * @return void
     */
    #[
        ConfigFixture('currency/options/allow', 'USD,EUR', 'store', 'default'),
        ConfigFixture('currency/options/default', 'EUR', 'store', 'default'),
        DataFixture(ProductFixture::class, ['price' => 10, 'special_price' => 8], as: 'reduced'),
    ]
    public function testThePriceIsTheOneABuyerPaysInTheCurrencyOfTheStoreView(): void
    {
        $id = Made::id('reduced');
        $index = Bootstrap::getObjectManager()->get(PriceIndex::class);
        self::assertInstanceOf(PriceIndex::class, $index);
        $index->reindexRow($id, true);

        $price = $this->only($id, self::DEFAULT_STORE_VIEW)->getPrice();

        self::assertMatchesRegularExpression('/^€\d+\.\d\d$/', $price);
        self::assertLessThan(8.0, (float) substr($price, strlen('€')), 'eight dollars are less in euros');
    }

    /**
     * @return void
     */
    #[DataFixture('Magento/Catalog/_files/product_with_image.php')]
    public function testAProductWithAPictureShowsASmallOneOfIt(): void
    {
        $products = $this->products()->find('simple', 0, 1)->getProducts();

        self::assertCount(1, $products);
        self::assertStringEndsWith('/m/a/magento_image.jpg', $products[0]->getThumbnail());
    }

    /**
     * The names of the products a search finds
     *
     * @param string $text
     * @param int $storeId
     * @return list<string>
     */
    private function found(string $text, int $storeId = 0): array
    {
        return $this->names($this->products()->find($text, $storeId, 1)->getProducts());
    }

    /**
     * One product of an earlier choice
     *
     * @param int $id
     * @param int $storeId
     * @return ProductInterface
     */
    private function only(int $id, int $storeId = 0): ProductInterface
    {
        $chosen = $this->products()->chosen([$id], $storeId);
        self::assertCount(1, $chosen);

        return $chosen[0];
    }

    /**
     * @param list<ProductInterface> $products
     * @return list<string>
     */
    private function names(array $products): array
    {
        return array_map(static fn (ProductInterface $product): string => $product->getName(), $products);
    }

    /**
     * @return ProductsInterface
     */
    private function products(): ProductsInterface
    {
        $products = Bootstrap::getObjectManager()->get(ProductsInterface::class);
        self::assertInstanceOf(ProductsInterface::class, $products);

        return $products;
    }
}
