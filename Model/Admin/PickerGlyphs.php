<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Admin;

use Hryvinskyi\Icons\Api\IconSetPoolInterface;

/**
 * The glyphs the windows draw, their own and those of the kit's parts they are built of
 *
 * The windows are drawn apart from the page around them, so the glyphs that page prints do not reach them.
 */
class PickerGlyphs
{
    /** Set code → the names drawn from it */
    private const NAMES = [
        'material-symbols-outlined' => [
            'check', 'chevron_left', 'chevron_right', 'close', 'drag_indicator', 'expand_more',
            'folder', 'hourglass_empty', 'image', 'refresh', 'search', 'sell',
        ],
        'material-symbols-filled' => ['error', 'info', 'warning'],
    ];

    /**
     * @param IconSetPoolInterface $sets
     */
    public function __construct(private readonly IconSetPoolInterface $sets)
    {
    }

    /**
     * Get the glyphs by set code and then by name, in the shape the kit's pages print theirs
     *
     * @return array<string,array{viewBox: string, glyphs: array<string,list<string>>}>
     * @throws \Hryvinskyi\Icons\Api\Exception\UnknownIconSetException When a set is not pooled
     * @throws \Hryvinskyi\Icons\Api\Exception\UnknownGlyphException When a set does not hold a name
     */
    public function getGlyphs(): array
    {
        $glyphs = [];
        foreach (self::NAMES as $code => $names) {
            $set = $this->sets->get($code);
            $glyphs[$code] = [
                'viewBox' => $set->getViewBox(),
                'glyphs' => array_combine($names, array_map($set->getPaths(...), $names)),
            ];
        }

        return $glyphs;
    }
}
