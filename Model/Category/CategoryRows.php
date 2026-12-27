<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Category;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;

/**
 * Reads the categories from the platform's collection, where a store view without a value of its own has the default
 */
class CategoryRows implements CategoryRowsInterface
{
    /**
     * @param CollectionFactory $collections
     */
    public function __construct(private readonly CollectionFactory $collections)
    {
    }

    /**
     * @inheritDoc
     */
    public function read(int $storeId): array
    {
        $collection = $this->collections->create();
        $collection->setStoreId($storeId);
        $collection->addAttributeToSelect(['name', 'is_active']);

        $rows = [];
        foreach ($collection as $category) {
            if ($category instanceof Category && is_numeric($category->getId())) {
                $rows[(int) $category->getId()] = [
                    'path' => (string) $category->getPath(),
                    'position' => (int) $category->getPosition(),
                    'name' => (string) $category->getName(),
                    'enabled' => (bool) $category->getIsActive(),
                ];
            }
        }

        return $rows;
    }
}
