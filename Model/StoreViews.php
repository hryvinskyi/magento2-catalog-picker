<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model;

use Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Reads the store views of the shop, and refuses an ID that none of them has
 */
class StoreViews implements StoreViewsInterface
{
    /**
     * @param StoreManagerInterface $stores
     */
    public function __construct(private readonly StoreManagerInterface $stores)
    {
    }

    /**
     * @inheritDoc
     */
    public function rootCategoryOf(int $storeId): ?int
    {
        if ($storeId === Store::DEFAULT_STORE_ID) {
            return null;
        }

        $groupId = $this->named($storeId)->getStoreGroupId();

        return (int) $this->stores->getGroup((string) $groupId)->getRootCategoryId();
    }

    /**
     * @inheritDoc
     */
    public function pricedIn(int $storeId): StoreInterface
    {
        $default = $storeId === Store::DEFAULT_STORE_ID ? $this->stores->getDefaultStoreView() : null;

        return $default ?? $this->named($storeId);
    }

    /**
     * Get the store view with an ID
     *
     * @param int $storeId
     * @return StoreInterface
     * @throws UnknownStoreViewException
     */
    private function named(int $storeId): StoreInterface
    {
        try {
            return $this->stores->getStore($storeId);
        } catch (NoSuchEntityException $missing) {
            throw new UnknownStoreViewException(__('There is no store view with the ID %1.', $storeId), $missing);
        }
    }
}
