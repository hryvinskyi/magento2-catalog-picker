<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Admin;

use Magento\Framework\AuthorizationInterface;

/**
 * Whether the signed-in administrator may read the catalogue in a window
 *
 * Any of the access rules registered for a window opens it. This module registers the platform's own right to see
 * products or categories. A module whose page opens a window adds the right of that page in the global `etc/di.xml`, so
 * that a person who may use the page can choose there without the right to the catalogue itself.
 *
 * Whoever holds a rule added to `products` can read the names, SKUs, prices and states of all products, disabled ones
 * included, and with a rule added to `categories` the names and states of all categories. Add a rule only when everyone
 * who holds it may know that.
 */
class WindowAccess
{
    /**
     * @param AuthorizationInterface $authorization
     * @param array<string,string> $products Access rules that open the window of products
     * @param array<string,string> $categories Access rules that open the window of categories
     */
    public function __construct(
        private readonly AuthorizationInterface $authorization,
        private readonly array $products,
        private readonly array $categories
    ) {
    }

    /**
     * Whether the window of products may be read
     *
     * @return bool
     */
    public function mayChooseProducts(): bool
    {
        return $this->holdsAnyOf($this->products);
    }

    /**
     * Whether the window of categories may be read
     *
     * @return bool
     */
    public function mayChooseCategories(): bool
    {
        return $this->holdsAnyOf($this->categories);
    }

    /**
     * Whether the administrator holds one of the access rules
     *
     * @param array<string,string> $rules
     * @return bool
     */
    private function holdsAnyOf(array $rules): bool
    {
        foreach ($rules as $rule) {
            if ($this->authorization->isAllowed($rule)) {
                return true;
            }
        }

        return false;
    }
}
