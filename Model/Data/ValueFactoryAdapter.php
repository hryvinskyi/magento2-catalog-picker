<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Data;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;
use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterfaceFactory;
use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductInterfaceFactory;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterfaceFactory;

/**
 * Creates the values through the factories the platform generates
 */
class ValueFactoryAdapter implements ValueFactoryInterface
{
    /**
     * @param ProductInterfaceFactory $products
     * @param ProductPageInterfaceFactory $pages
     * @param CategoryInterfaceFactory $categories
     */
    public function __construct(
        private readonly ProductInterfaceFactory $products,
        private readonly ProductPageInterfaceFactory $pages,
        private readonly CategoryInterfaceFactory $categories
    ) {
    }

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
        return $this->products->create([
            'id' => $id,
            'name' => $name,
            'sku' => $sku,
            'price' => $price,
            'thumbnail' => $thumbnail,
            'enabled' => $enabled,
            'visible' => $visible,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function productPage(array $products, int $total, int $page, int $pageSize): ProductPageInterface
    {
        return $this->pages->create([
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'pageSize' => $pageSize,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function category(int $id, ?int $parentId, array $path, bool $enabled): CategoryInterface
    {
        return $this->categories->create([
            'id' => $id,
            'path' => $path,
            'enabled' => $enabled,
            'parentId' => $parentId,
        ]);
    }
}
