<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Fake;

use Hryvinskyi\Icons\Api\IconSetInterface;
use Hryvinskyi\Icons\Api\IconSetPoolInterface;

/**
 * Icon sets that draw the same shape for every name
 */
class OneShapeIcons implements IconSetPoolInterface, IconSetInterface
{
    /**
     * @inheritDoc
     */
    public function get(string $code): IconSetInterface
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCode(): string
    {
        return 'one-shape';
    }

    /**
     * @inheritDoc
     */
    public function getViewBox(): string
    {
        return '0 -960 960 960';
    }

    /**
     * @inheritDoc
     */
    public function getAttributes(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function hasGlyph(string $name): bool
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function getPaths(string $name): array
    {
        return ['M0 0'];
    }
}
