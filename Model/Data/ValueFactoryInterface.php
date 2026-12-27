<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Data;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterface;

/**
 * Creates the values the module hands out
 */
interface ValueFactoryInterface
{
    /**
     * Create a product
     *
     * @param int $id
     * @param string $name
     * @param string $sku
     * @param string $price
     * @param string $thumbnail
     * @param bool $enabled
     * @param bool $visible
     * @return ProductInterface
     */
    public function product(
        int $id,
        string $name,
        string $sku,
        string $price,
        string $thumbnail,
        bool $enabled,
        bool $visible
    ): ProductInterface;

    /**
     * Create a page of products
     *
     * @param list<ProductInterface> $products
     * @param int $total
     * @param int $page
     * @param int $pageSize
     * @return ProductPageInterface
     */
    public function productPage(array $products, int $total, int $page, int $pageSize): ProductPageInterface;

    /**
     * Create a category
     *
     * @param int $id
     * @param int|null $parentId
     * @param non-empty-list<string> $path
     * @param bool $enabled
     * @return CategoryInterface
     */
    public function category(int $id, ?int $parentId, array $path, bool $enabled): CategoryInterface;
}
