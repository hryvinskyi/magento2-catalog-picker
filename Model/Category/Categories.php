<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Category;

use Hryvinskyi\CatalogPicker\Api\CategoriesInterface;
use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;
use Hryvinskyi\CatalogPicker\Model\Data\ValueFactoryInterface;
use Hryvinskyi\CatalogPicker\Model\StoreViewsInterface;

/**
 * Reads the categories of a store view and gives them as a tree or by an earlier choice
 */
class Categories implements CategoriesInterface
{
    /**
     * @param CategoryRowsInterface $rows
     * @param StoreViewsInterface $storeViews
     * @param Tree $tree
     * @param ValueFactoryInterface $values
     */
    public function __construct(
        private readonly CategoryRowsInterface $rows,
        private readonly StoreViewsInterface $storeViews,
        private readonly Tree $tree,
        private readonly ValueFactoryInterface $values
    ) {
    }

    /**
     * @inheritDoc
     */
    public function tree(int $storeId): array
    {
        $rootId = $this->storeViews->rootCategoryOf($storeId);

        return array_map(
            fn (array $category): CategoryInterface => $this->values->category(
                $category['id'],
                $category['parentId'],
                $category['path'],
                $category['enabled']
            ),
            $this->tree->below($this->rows->read($storeId), $rootId)
        );
    }

    /**
     * @inheritDoc
     */
    public function chosen(array $ids, int $storeId): array
    {
        $byId = [];
        foreach ($this->tree($storeId) as $category) {
            $byId[$category->getId()] = $category;
        }
        $chosen = [];
        foreach ($ids as $id) {
            if (isset($byId[$id])) {
                $chosen[] = $byId[$id];
            }
        }

        return $chosen;
    }
}
