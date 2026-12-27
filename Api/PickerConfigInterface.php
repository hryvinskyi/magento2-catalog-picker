<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Api;

/**
 * What an admin page hands the browser to open the windows that choose products and categories
 *
 * The page prints the configuration, links STYLESHEET, imports the ES module at the address `module` and calls its
 * `mount(element, props)`. The props are the configuration and what the page says about the window: which one it is,
 * its title, the choice made before and the functions that are told of the new one, as `types/catalog-picker.d.ts` of
 * this module declares them. The page is one of the admin UI kit's island pages: its import map names the modules the
 * windows share with it.
 *
 * Everything is translated into the locale active when it is asked for.
 *
 * @phpstan-type PickerConfig array{
 *     module: string,
 *     urls: array{products: string, chosen: string, categories: string},
 *     formKey: string,
 *     labels: array<string,string>,
 *     locale: string,
 *     kitPhrases: array<string,string>,
 *     icons: array<string,array{viewBox: string, glyphs: array<string,list<string>>}>
 * }
 * @api
 */
interface PickerConfigInterface
{
    /**
     * The file id of the stylesheet, which the page links after the kit's own
     */
    public const STYLESHEET = 'Hryvinskyi_CatalogPicker::css/catalog-picker.css';

    /**
     * Get the configuration of the windows
     *
     * It is the same for whoever is signed in: whether a window may read the catalogue is decided when it asks.
     *
     * @return PickerConfig
     * @throws \Magento\Framework\Exception\LocalizedException When the module or the form key cannot be made
     */
    public function get(): array;
}
