<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * Thrown when the catalogue is asked for in a store view the shop does not have
 *
 * @api
 */
class UnknownStoreViewException extends LocalizedException
{
}
