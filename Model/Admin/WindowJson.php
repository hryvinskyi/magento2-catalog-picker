<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Admin;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;

/**
 * Products and categories as the windows in the browser read them
 *
 * @phpstan-type ProductJson array{
 *     id: int, name: string, sku: string, price: string, thumbnail: string, enabled: bool, visible: bool
 * }
 * @phpstan-type CategoryJson array{id: int, parentId: int|null, path: list<string>, enabled: bool}
 */
class WindowJson
{
    /**
     * Describe products
     *
     * @param list<ProductInterface> $products
     * @return list<ProductJson>
     */
    public function products(array $products): array
    {
        return array_map(
            static fn (ProductInterface $product): array => [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'sku' => $product->getSku(),
                'price' => $product->getPrice(),
                'thumbnail' => $product->getThumbnail(),
                'enabled' => $product->isEnabled(),
                'visible' => $product->isVisible(),
            ],
            $products
        );
    }

    /**
     * Describe categories
     *
     * @param list<CategoryInterface> $categories
     * @return list<CategoryJson>
     */
    public function categories(array $categories): array
    {
        return array_map(
            static fn (CategoryInterface $category): array => [
                'id' => $category->getId(),
                'parentId' => $category->getParentId(),
                'path' => $category->getPath(),
                'enabled' => $category->isEnabled(),
            ],
            $categories
        );
    }
}
