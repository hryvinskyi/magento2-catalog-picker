<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Fake;

use Hryvinskyi\AdminUi\Api\Page\PluralPhrasesInterface;
use Magento\Framework\Phrase;

/**
 * Plural forms as English has them
 */
class EnglishPlurals implements PluralPhrasesInterface
{
    /**
     * @inheritDoc
     */
    public function forms(string $key, Phrase $one, Phrase $other): array
    {
        return [$key . '.one' => (string)$one, $key . '.other' => (string)$other];
    }

    /**
     * @inheritDoc
     */
    public function sentence(int|float $count, Phrase $one, Phrase $other): string
    {
        return (string)($count === 1 ? $one : $other);
    }
}
