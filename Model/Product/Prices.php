<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Product;

use Hryvinskyi\CatalogPicker\Model\StoreViewsInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;

/**
 * What products cost in a store view, written in its currency
 *
 * The price is the lowest one a visitor who is not signed in pays there, as the price index has it. A product the index
 * does not have, such as a disabled one, shows the price it was given itself, and none when it was given none.
 */
class Prices
{
    /** The customer group of visitors who are not signed in */
    private const VISITORS = 0;

    /**
     * @param CollectionFactory $collections
     * @param StoreViewsInterface $storeViews
     * @param PriceCurrencyInterface $currency
     */
    public function __construct(
        private readonly CollectionFactory $collections,
        private readonly StoreViewsInterface $storeViews,
        private readonly PriceCurrencyInterface $currency
    ) {
    }

    /**
     * Get the price of each product as a text, by product ID; an empty text when it is not known
     *
     * @param array<int,Product> $products by ID, with their attribute `price`
     * @param int $storeId 0 for the prices of the default store view
     * @return array<int,string>
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function of(array $products, int $storeId): array
    {
        if ($products === []) {
            return [];
        }
        $store = $this->storeViews->pricedIn($storeId);
        $paid = $this->paid(array_keys($products), (int) $store->getWebsiteId());

        $texts = [];
        foreach ($products as $id => $product) {
            $amount = $paid[$id] ?? $product->getData('price');
            $texts[$id] = is_numeric($amount)
                ? $this->currency->convertAndFormat(
                    (float) $amount,
                    false,
                    PriceCurrencyInterface::DEFAULT_PRECISION,
                    (int) $store->getId()
                )
                : '';
        }

        return $texts;
    }

    /**
     * Get the lowest price of the products the index of a website has, by product ID
     *
     * @param list<int> $ids
     * @param int $websiteId
     * @return array<int,float>
     */
    private function paid(array $ids, int $websiteId): array
    {
        $collection = $this->collections->create();
        $collection->addIdFilter($ids);
        $collection->addPriceData(self::VISITORS, $websiteId);

        $paid = [];
        foreach ($collection as $product) {
            $amount = $product instanceof Product ? $product->getData('min_price') : null;
            if ($product instanceof Product && is_numeric($amount)) {
                $paid[(int) $product->getId()] = (float) $amount;
            }
        }

        return $paid;
    }
}
