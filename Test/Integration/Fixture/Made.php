<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Fixture;

use Magento\Framework\DataObject;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;

/**
 * Finds the products and categories a test asked the platform's fixtures for
 */
class Made
{
    /**
     * Get the id of a product or a category by the name the test gave its fixture
     *
     * @param string $alias
     * @return int
     */
    public static function id(string $alias): int
    {
        $fixture = DataFixtureStorageManager::getStorage()->get($alias);
        $id = $fixture instanceof DataObject ? $fixture->getData('entity_id') : null;
        if (!is_numeric($id)) {
            throw new \LogicException(sprintf('There is no fixture "%s".', $alias));
        }

        return (int) $id;
    }
}
