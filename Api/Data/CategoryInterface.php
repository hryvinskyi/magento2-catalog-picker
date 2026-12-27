<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api\Data;

/**
 * A category as a person who chooses one sees it in a store view
 *
 * @api
 */
interface CategoryInterface
{
    /**
     * Get the ID
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the ID of the category above; null at the top of the tree
     *
     * @return int|null
     */
    public function getParentId(): ?int;

    /**
     * Get the name
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the names from the top of the tree down to this category, its own last
     *
     * When the categories of several roots are shown together, the first name is that of the root.
     *
     * @return non-empty-list<string>
     */
    public function getPath(): array;

    /**
     * Whether the category is enabled
     *
     * @return bool
     */
    public function isEnabled(): bool;
}
