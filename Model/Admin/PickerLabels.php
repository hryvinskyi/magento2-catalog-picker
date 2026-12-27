<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Admin;

use Hryvinskyi\AdminUi\Api\Page\PagePhrasesInterface;
use Hryvinskyi\AdminUi\Api\Page\PluralPhrasesInterface;

/**
 * Every text of the windows but the title, the line under it and the note in the foot, which are the page's
 *
 * `%1` and the numbers after it are filled in the browser: a name, a number or the text of a search.
 */
class PickerLabels implements PagePhrasesInterface
{
    /**
     * @param PluralPhrasesInterface $plurals
     */
    public function __construct(private readonly PluralPhrasesInterface $plurals)
    {
    }

    /**
     * @inheritDoc
     */
    public function getPhrases(): array
    {
        return [
            'products.search' => (string)__('Search by name or SKU'),
            'products.list' => (string)__('Products'),
            'products.loading' => (string)__('Loading the products'),
            'products.failed' => (string)__('The products could not be loaded'),
            'products.none' => (string)__('No product matches “%1”'),
            'products.none-text' => (string)__('Try a part of the name or of the SKU.'),
            'products.empty' => (string)__('There are no products here yet'),
            'products.empty-text' => (string)__('Once the catalogue has products, they are listed here.'),
            'products.use-one' => (string)__('Use this product'),
            'products.disabled' => (string)__('Disabled'),
            'products.hidden' => (string)__('Not visible individually'),
            'categories.search' => (string)__('Search the categories'),
            'categories.list' => (string)__('Categories'),
            'categories.loading' => (string)__('Loading the categories'),
            'categories.failed' => (string)__('The categories could not be loaded'),
            'categories.none' => (string)__('No category matches “%1”'),
            'categories.none-text' => (string)__('Try a part of its name.'),
            'categories.empty' => (string)__('There are no categories here yet'),
            'categories.empty-text' => (string)__('Once the catalogue has categories, they are listed here.'),
            'categories.use-one' => (string)__('Use this category'),
            'categories.disabled' => (string)__('Disabled'),
            'categories.open' => (string)__('Open %1'),
            'categories.close' => (string)__('Close %1'),
            'row.pick' => (string)__('Pick %1'),
            'picked.title' => (string)__('Picked'),
            'picked.none' => (string)__('Nothing picked'),
            'picked.none-text' => (string)__('What you pick stands here, in the order you pick it.'),
            'picked.with-note' => (string)__('%1. %2'),
            'picked.move' => (string)__('Move %1'),
            'picked.remove' => (string)__('Remove %1'),
            'picked.place' => (string)__('%1 is now %2 of %3'),
            'action.cancel' => (string)__('Cancel'),
            'action.clear-search' => (string)__('Clear the search'),
            ...$this->plurals->forms(
                'picked.count',
                __('%1 picked'),
                __('%1 picked')
            ),
            ...$this->plurals->forms(
                'action.use',
                __('Use these %1'),
                __('Use these %1')
            ),
            ...$this->plurals->forms(
                'products.gone',
                __('%1 product chosen before is not in the catalogue any more, so it is left out.'),
                __('%1 products chosen before are not in the catalogue any more, so they are left out.')
            ),
            ...$this->plurals->forms(
                'categories.gone',
                __('%1 category chosen before is not among the categories shown here, so it is left out.'),
                __('%1 categories chosen before are not among the categories shown here, so they are left out.')
            ),
        ];
    }
}
