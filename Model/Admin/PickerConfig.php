<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Admin;

use Hryvinskyi\AdminUi\Api\Page\ImportMapBuilderInterface;
use Hryvinskyi\AdminUi\Api\Page\KeyedAdminUrlInterface;
use Hryvinskyi\AdminUi\Api\Page\KitPhrasesInterface;
use Hryvinskyi\AdminUi\Api\Page\PagePhrasesInterface;
use Hryvinskyi\CatalogPicker\Api\PickerConfigInterface;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\Locale\ResolverInterface;

/**
 * Puts the configuration together from the session, the module's own wording and the kit's
 */
class PickerConfig implements PickerConfigInterface
{
    /** The name and the file id of the browser module */
    private const MODULE = ['@hryvinskyi/catalog-picker' => 'Hryvinskyi_CatalogPicker::js/catalog-picker.js'];

    /** What the windows ask → the route that answers it */
    private const ROUTES = [
        'products' => 'catalog_picker/products/find',
        'chosen' => 'catalog_picker/products/chosen',
        'categories' => 'catalog_picker/categories/tree',
    ];

    /**
     * @param KeyedAdminUrlInterface $adminUrl
     * @param ImportMapBuilderInterface $modules Gives a browser module its static address
     * @param FormKey $formKey
     * @param ResolverInterface $locale The administrator's interface locale
     * @param KitPhrasesInterface $kitPhrases
     * @param PagePhrasesInterface $labels The wording of the windows
     * @param PickerGlyphs $glyphs
     */
    public function __construct(
        private readonly KeyedAdminUrlInterface $adminUrl,
        private readonly ImportMapBuilderInterface $modules,
        private readonly FormKey $formKey,
        private readonly ResolverInterface $locale,
        private readonly KitPhrasesInterface $kitPhrases,
        private readonly PagePhrasesInterface $labels,
        private readonly PickerGlyphs $glyphs
    ) {
    }

    /**
     * @inheritDoc
     */
    public function get(): array
    {
        return [
            'module' => implode('', $this->modules->addresses(self::MODULE)),
            'urls' => array_map($this->adminUrl->getUrl(...), self::ROUTES),
            'formKey' => $this->formKey->getFormKey(),
            'labels' => $this->labels->getPhrases(),
            'locale' => $this->locale->getLocale(),
            'kitPhrases' => $this->kitPhrases->getPhrases(),
            'icons' => $this->glyphs->getGlyphs(),
        ];
    }
}
