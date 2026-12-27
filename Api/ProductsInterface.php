<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api;

use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterface;

/**
 * The products of the shop for a person who chooses some of them
 *
 * Names, prices and states are those of the store view that is named; 0 names none and gives the default ones.
 *
 * @api
 */
interface ProductsInterface
{
    /**
     * Find products, a page at a time
     *
     * Every word of the text must stand in the name or in the SKU. An empty text finds every product. In a store view
     * only the products of its website are found.
     *
     * @param string $text
     * @param int $storeId
     * @param int $page From 1
     * @return ProductPageInterface
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function find(string $text, int $storeId, int $page): ProductPageInterface;

    /**
     * Get products chosen before, in the order of their IDs in the list
     *
     * One that is not in the catalogue any more is left out. One that the website of the store view does not sell
     * stays, since it was chosen.
     *
     * @param list<int> $ids
     * @param int $storeId
     * @return list<ProductInterface>
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function chosen(array $ids, int $storeId): array;
}
