<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Data;

use Hryvinskyi\CatalogPicker\Api\Data\ProductInterface;

/**
 * Holds what is shown of a product
 */
class Product implements ProductInterface
{
    /**
     * @param int $id
     * @param string $name
     * @param string $sku
     * @param string $price
     * @param string $thumbnail
     * @param bool $enabled
     * @param bool $visible
     */
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly string $sku,
        private readonly string $price,
        private readonly string $thumbnail,
        private readonly bool $enabled,
        private readonly bool $visible
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @inheritDoc
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @inheritDoc
     */
    public function getSku(): string
    {
        return $this->sku;
    }

    /**
     * @inheritDoc
     */
    public function getPrice(): string
    {
        return $this->price;
    }

    /**
     * @inheritDoc
     */
    public function getThumbnail(): string
    {
        return $this->thumbnail;
    }

    /**
     * @inheritDoc
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * @inheritDoc
     */
    public function isVisible(): bool
    {
        return $this->visible;
    }
}
