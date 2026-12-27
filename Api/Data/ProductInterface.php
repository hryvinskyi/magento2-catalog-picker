<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api\Data;

/**
 * A product as a person who chooses one sees it in a store view
 *
 * @api
 */
interface ProductInterface
{
    /**
     * Get the ID
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the name
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the SKU
     *
     * @return string
     */
    public function getSku(): string;

    /**
     * Get what a buyer pays, written out with the currency; '' when the product has no price of its own
     *
     * @return string
     */
    public function getPrice(): string;

    /**
     * Get the address of a small picture; '' when the product has none
     *
     * @return string
     */
    public function getThumbnail(): string;

    /**
     * Whether the product is enabled
     *
     * @return bool
     */
    public function isEnabled(): bool;

    /**
     * Whether the product is listed or found by itself, rather than only as a part of another one
     *
     * @return bool
     */
    public function isVisible(): bool;
}
