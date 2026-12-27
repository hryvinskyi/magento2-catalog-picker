<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Controller\Adminhtml\Products;

use Hryvinskyi\CatalogPicker\Model\Admin\WindowAccess;
use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\AsksAsTheWindows;
use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\Made;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\TestFramework\TestCase\AbstractBackendController;

/**
 * What a person finds in the window of products, asked through its address
 */
#[AppArea('adminhtml'), AppIsolation(true), DbIsolation(true)]
class FindTest extends AbstractBackendController
{
    use AsksAsTheWindows;

    private const FIND = 'backend/catalog_picker/products/find';

    /** The right of a page that has nothing to do with the catalogue */
    private const RIGHT_OF_A_PAGE = 'Magento_Backend::content';

    /**
     * @var string
     */
    protected $resource = 'Magento_Catalog::products';

    /**
     * @var string
     */
    protected $uri = self::FIND;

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
        $this->allowOnly('Magento_Catalog::categories');
        $this->newExchange()->setMethod(HttpRequest::METHOD_GET);
        $this->follow(self::FIND . '/storeId/0/page/1/text/a');

        self::assertSame(403, $this->httpResponse()->getHttpResponseCode());
    }

    /**
     * @return void
     */
    #[
        DataFixture(
            ProductFixture::class,
            ['name' => 'Harbour lantern', 'sku' => 'LN-100', 'price' => 10],
            as: 'lantern'
        ),
        DataFixture(
            ProductFixture::class,
            ['name' => 'Harbour rope', 'sku' => 'RP-200', 'price' => 4.5, 'status' => 2, 'visibility' => 1],
            as: 'rope'
        ),
    ]
    public function testAPersonWithTheRightOfTheirPageAloneFindsProductsByNameAndBySkuAndDisabledOnesSaySo(): void
    {
        Bootstrap::getObjectManager()->configure([
            WindowAccess::class => ['arguments' => ['products' => ['page' => self::RIGHT_OF_A_PAGE]]],
        ]);
        $this->allowOnly(self::RIGHT_OF_A_PAGE);

        $byName = $this->read(self::FIND . '/storeId/0/page/1/text/harbour');
        $bySku = $this->read(self::FIND . '/storeId/0/page/1/text/rp-200');

        self::assertIsArray($byName['products'] ?? null);
        self::assertSame(['Harbour lantern', 'Harbour rope'], array_column($byName['products'], 'name'));
        self::assertSame(
            [
                'products' => [[
                    'id' => Made::id('rope'),
                    'name' => 'Harbour rope',
                    'sku' => 'RP-200',
                    'price' => '$4.50',
                    'thumbnail' => '',
                    'enabled' => false,
                    'visible' => false,
                ]],
                'total' => 1,
                'page' => 1,
                'pageSize' => 40,
            ],
            $bySku
        );
    }

    /**
     * @return void
     */
    public function testAStoreViewThatIsNotThereIsRefusedByName(): void
    {
        $answer = $this->read(self::FIND . '/storeId/9999/page/1/text/a', 404);

        self::assertSame('unknown_store_view', $answer['refused'] ?? null);
    }
}
