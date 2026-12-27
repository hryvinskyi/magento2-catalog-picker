<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Product;

use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product;

/**
 * The small picture of a product, in the size the admin's own list of products has it
 */
class Thumbnails
{
    private const SIZE = 'product_listing_thumbnail';

    /** What the platform stores when a person took the picture of a product away */
    private const NONE = 'no_selection';

    /**
     * @param Image $images
     */
    public function __construct(private readonly Image $images)
    {
    }

    /**
     * Get the address of the picture; an empty text for a product without one
     *
     * @param Product $product with its attribute `thumbnail`
     * @return string
     */
    public function of(Product $product): string
    {
        $picture = $product->getData('thumbnail');
        if (!is_string($picture) || $picture === '' || $picture === self::NONE) {
            return '';
        }

        return $this->images->init($product, self::SIZE)->getUrl();
    }
}
