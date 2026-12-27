<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model;

use Magento\Store\Api\Data\StoreInterface;

/**
 * What the catalogue needs to know of a store view
 */
interface StoreViewsInterface
{
    /**
     * Get the ID of the root category of a store view; null for 0, which names none
     *
     * @param int $storeId
     * @return int|null
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function rootCategoryOf(int $storeId): ?int;

    /**
     * Get the store view whose website and currency give the prices: the named one, and the default one for 0
     *
     * @param int $storeId
     * @return StoreInterface
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function pricedIn(int $storeId): StoreInterface;
}
