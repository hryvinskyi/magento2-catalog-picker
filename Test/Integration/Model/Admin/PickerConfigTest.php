<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Model\Admin;

use Hryvinskyi\CatalogPicker\Api\PickerConfigInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * A page gets the configuration from the container, with an address for the module and a drawing for every icon
 */
#[AppArea('adminhtml')]
class PickerConfigTest extends TestCase
{
    /**
     * @return void
     */
    public function testTheContainerGivesAPageTheModuleAndTheDrawingsOfTheWindows(): void
    {
        $config = Bootstrap::getObjectManager()->get(PickerConfigInterface::class);
        self::assertInstanceOf(PickerConfigInterface::class, $config);

        $given = $config->get();

        self::assertStringEndsWith('/Hryvinskyi_CatalogPicker/js/catalog-picker.js', $given['module']);
        self::assertStringContainsString('/catalog_picker/products/find/', $given['urls']['products']);
        self::assertNotEmpty($given['icons']['material-symbols-outlined']['glyphs']['drag_indicator']);
    }
}
