<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;

/**
 * The categories of the shop for a person who chooses some of them
 *
 * A store view gives the categories below its root, as it names them. 0 names no store view and gives those below
 * every root, by their default names. The roots themselves are not among them.
 *
 * @api
 */
interface CategoriesInterface
{
    /**
     * Get all categories, each followed by those below it
     *
     * @param int $storeId
     * @return list<CategoryInterface>
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function tree(int $storeId): array;

    /**
     * Get categories chosen before, in the order of their IDs in the list; one that is not in the tree is left out
     *
     * @param list<int> $ids
     * @param int $storeId
     * @return list<CategoryInterface>
     * @throws \Hryvinskyi\CatalogPicker\Api\Exception\UnknownStoreViewException
     */
    public function chosen(array $ids, int $storeId): array;
}
