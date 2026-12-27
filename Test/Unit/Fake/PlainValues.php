<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Fake;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterface;
use Hryvinskyi\CatalogPicker\Model\Data\Category;
use Hryvinskyi\CatalogPicker\Model\Data\Product;
use Hryvinskyi\CatalogPicker\Model\Data\ProductPage;
use Hryvinskyi\CatalogPicker\Model\Data\ValueFactoryInterface;

/**
 * Creates the module's values without the generated factories
 */
class PlainValues implements ValueFactoryInterface
{
    /**
     * @inheritDoc
     */
    public function product(
        int $id,
        string $name,
        string $sku,
        string $price,
        string $thumbnail,
        bool $enabled,
        bool $visible
    ): ProductInterface {
        return new Product($id, $name, $sku, $price, $thumbnail, $enabled, $visible);
    }

    /**
     * @inheritDoc
     */
    public function productPage(array $products, int $total, int $page, int $pageSize): ProductPageInterface
    {
        return new ProductPage($products, $total, $page, $pageSize);
    }

    /**
     * @inheritDoc
     */
    public function category(int $id, ?int $parentId, array $path, bool $enabled): CategoryInterface
    {
        return new Category($id, $path, $enabled, $parentId);
    }
}
