<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Product;

use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterface;
use Hryvinskyi\CatalogPicker\Api\ProductsInterface;
use Hryvinskyi\CatalogPicker\Model\Data\ValueFactoryInterface;
use Hryvinskyi\CatalogPicker\Model\StoreViewsInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\DB\Helper as Database;

/**
 * Reads the products from the database, disabled and hidden ones included, and never more than one page or one choice
 */
class Products implements ProductsInterface
{
    /**
     * @param CollectionFactory $collections
     * @param Database $database
     * @param StoreViewsInterface $storeViews
     * @param Prices $prices
     * @param Thumbnails $thumbnails
     * @param ValueFactoryInterface $values
     * @param int $pageSize How many products a page has
     */
    public function __construct(
        private readonly CollectionFactory $collections,
        private readonly Database $database,
        private readonly StoreViewsInterface $storeViews,
        private readonly Prices $prices,
        private readonly Thumbnails $thumbnails,
        private readonly ValueFactoryInterface $values,
        private readonly int $pageSize
    ) {
    }

    /**
     * @inheritDoc
     */
    public function find(string $text, int $storeId, int $page): ProductPageInterface
    {
        $collection = $this->asIn($storeId);
        $collection->addStoreFilter($storeId);
        foreach (preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
            $holdsWord = ['like' => $this->database->addLikeEscape($word, ['position' => 'any'])];
            $collection->addAttributeToFilter(
                [['attribute' => 'name'] + $holdsWord, ['attribute' => 'sku'] + $holdsWord],
                null,
                'left'
            );
        }
        $collection->addAttributeToSort('name');
        $collection->addAttributeToSort('entity_id');
        $collection->setPageSize($this->pageSize);
        $collection->setCurPage($page);

        return $this->values->productPage(
            array_values($this->read($collection, $storeId)),
            $collection->getSize(),
            $page,
            $this->pageSize
        );
    }

    /**
     * @inheritDoc
     */
    public function chosen(array $ids, int $storeId): array
    {
        $collection = $this->asIn($storeId);
        $collection->addIdFilter($ids);
        $products = $this->read($collection, $storeId);

        $chosen = [];
        foreach ($ids as $id) {
            if (isset($products[$id])) {
                $chosen[] = $products[$id];
            }
        }

        return $chosen;
    }

    /**
     * Start reading products with the names and states of a store view
     *
     * @param int $storeId
     * @return Collection
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    private function asIn(int $storeId): Collection
    {
        $this->storeViews->pricedIn($storeId);
        $collection = $this->collections->create();
        $collection->setStoreId($storeId);
        $collection->addAttributeToSelect(['name', 'price', 'thumbnail', 'status', 'visibility']);

        return $collection;
    }

    /**
     * Get what the windows show of the products of a collection, by ID and in its order
     *
     * @param Collection $collection
     * @param int $storeId
     * @return array<int,ProductInterface>
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    private function read(Collection $collection, int $storeId): array
    {
        $products = [];
        foreach ($collection as $product) {
            if ($product instanceof Product) {
                $products[(int) $product->getId()] = $product;
            }
        }
        $prices = $this->prices->of($products, $storeId);

        $shown = [];
        foreach ($products as $id => $product) {
            $shown[$id] = $this->values->product(
                $id,
                (string) $product->getName(),
                (string) $product->getSku(),
                $prices[$id] ?? '',
                $this->thumbnails->of($product),
                (int) $product->getStatus() === Status::STATUS_ENABLED,
                (int) $product->getVisibility() !== Visibility::VISIBILITY_NOT_VISIBLE
            );
        }

        return $shown;
    }
}
