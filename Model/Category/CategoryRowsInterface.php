<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Category;

/**
 * The categories as they are stored, the roots and what stands above them included
 *
 * `path` holds the IDs from the top down to the category, its own last, joined with slashes.
 *
 * @phpstan-type CategoryRow array{path: string, position: int, name: string, enabled: bool}
 */
interface CategoryRowsInterface
{
    /**
     * Read every category with its name and state in a store view, by ID and in no particular order
     *
     * @param int $storeId 0 for the default names and states
     * @return array<int,CategoryRow>
     */
    public function read(int $storeId): array;
}
