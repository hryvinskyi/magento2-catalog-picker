<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Controller\Adminhtml\Products;

use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\AsksAsTheWindows;
use Hryvinskyi\CatalogPicker\Test\Integration\Fixture\Made;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\TestCase\AbstractBackendController;

/**
 * What the window of products shows of an earlier choice, asked through its address
 */
#[AppArea('adminhtml'), AppIsolation(true), DbIsolation(true)]
class ChosenTest extends AbstractBackendController
{
    use AsksAsTheWindows;

    private const CHOSEN = 'backend/catalog_picker/products/chosen';

    /**
     * @var string
     */
    protected $resource = 'Magento_Catalog::products';

    /**
     * @var string
     */
    protected $uri = self::CHOSEN;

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
        $this->follow(self::CHOSEN . '/storeId/0/ids/1');

        self::assertSame(403, $this->httpResponse()->getHttpResponseCode());
    }

    /**
     * @return void
     */
    #[
        DataFixture(ProductFixture::class, ['name' => 'Anchor'], as: 'first'),
        DataFixture(ProductFixture::class, ['name' => 'Buoy', 'status' => 2], as: 'second'),
        DataFixture(ProductFixture::class, ['name' => 'Compass'], as: 'third'),
    ]
    public function testAnEarlierChoiceComesInItsOrderWithTheDisabledOnesAndWithoutThoseThatAreGone(): void
    {
        $this->allowOnly('Magento_Catalog::products');
        $ids = implode(',', [Made::id('third'), 999999, Made::id('second'), Made::id('first')]);

        $answer = $this->read(self::CHOSEN . '/storeId/0/ids/' . rawurlencode($ids));

        self::assertIsArray($answer['products'] ?? null);
        self::assertSame(
            ['Compass' => true, 'Buoy' => false, 'Anchor' => true],
            array_column($answer['products'], 'enabled', 'name')
        );
    }
}
