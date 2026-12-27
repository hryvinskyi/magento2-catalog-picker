<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Data;

use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;
use Hryvinskyi\CatalogPicker\Api\Data\ProductPageInterface;

/**
 * Holds one page of found products
 */
class ProductPage implements ProductPageInterface
{
    /**
     * @param list<ProductInterface> $products
     * @param int $total
     * @param int $page
     * @param int $pageSize
     */
    public function __construct(
        private readonly array $products,
        private readonly int $total,
        private readonly int $page,
        private readonly int $pageSize
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getProducts(): array
    {
        return $this->products;
    }

    /**
     * @inheritDoc
     */
    public function getTotal(): int
    {
        return $this->total;
    }

    /**
     * @inheritDoc
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * @inheritDoc
     */
    public function getPageSize(): int
    {
        return $this->pageSize;
    }
}
