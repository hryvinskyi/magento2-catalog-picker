<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api\Data;

/**
 * One page of the products a search finds
 *
 * @api
 */
interface ProductPageInterface
{
    /**
     * Get the products of the page in the order of their names
     *
     * @return list<ProductInterface>
     */
    public function getProducts(): array;

    /**
     * Get how many products the search finds on all pages
     *
     * @return int
     */
    public function getTotal(): int;

    /**
     * Get the number of the page, from 1
     *
     * @return int
     */
    public function getPage(): int;

    /**
     * Get how many products a page holds at most
     *
     * @return int
     */
    public function getPageSize(): int;
}
