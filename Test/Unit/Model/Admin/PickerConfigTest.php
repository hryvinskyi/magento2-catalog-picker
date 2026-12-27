<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Unit\Model\Admin;

use Hryvinskyi\AdminUi\Api\Page\ImportMapBuilderInterface;
use Hryvinskyi\AdminUi\Api\Page\KeyedAdminUrlInterface;
use Hryvinskyi\AdminUi\Api\Page\KitPhrasesInterface;
use Hryvinskyi\CatalogPicker\Model\Admin\PickerConfig;
use Hryvinskyi\CatalogPicker\Model\Admin\PickerGlyphs;
use Hryvinskyi\CatalogPicker\Model\Admin\PickerLabels;
use Hryvinskyi\CatalogPicker\Test\Unit\Fake\EnglishPlurals;
use Hryvinskyi\CatalogPicker\Test\Unit\Fake\OneShapeIcons;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\Locale\ResolverInterface;
use PHPUnit\Framework\TestCase;

/**
 * A page is given everything the windows need
 */
class PickerConfigTest extends TestCase
{
    /**
     * The fixture is what the tests of the windows themselves are given
     *
     * @return void
     */
    public function testAPageIsGivenWhatTheWindowsRead(): void
    {
        $adminUrl = self::createStub(KeyedAdminUrlInterface::class);
        $adminUrl->method('getUrl')
            ->willReturnCallback(static fn (string $route): string => "https://shop.test/admin/$route/key/abc/");
        $modules = self::createStub(ImportMapBuilderInterface::class);
        $modules->method('addresses')->willReturnMap([[
            ['@hryvinskyi/catalog-picker' => 'Hryvinskyi_CatalogPicker::js/catalog-picker.js'],
            ['@hryvinskyi/catalog-picker' => '/static/Hryvinskyi_CatalogPicker/js/catalog-picker.js'],
        ]]);
        $formKey = self::createStub(FormKey::class);
        $formKey->method('getFormKey')->willReturn('form-key');
        $locale = self::createStub(ResolverInterface::class);
        $locale->method('getLocale')->willReturn('en_US');
        $kitPhrases = self::createStub(KitPhrasesInterface::class);
        $kitPhrases->method('getPhrases')->willReturn([
            'kit.drawer.close' => 'Close',
            'kit.state.retry' => 'Try again',
            'kit.pager.range' => '%1–%2 of %3',
            'kit.pager.previous' => 'Previous page',
            'kit.pager.next' => 'Next page',
            'kit.strip.dismiss' => 'Dismiss',
        ]);

        $given = (new PickerConfig(
            $adminUrl,
            $modules,
            $formKey,
            $locale,
            $kitPhrases,
            new PickerLabels(new EnglishPlurals()),
            new PickerGlyphs(new OneShapeIcons())
        ))->get();

        self::assertJsonStringEqualsJsonFile(
            dirname(__DIR__, 4) . '/Test/_contract/catalog-picker.json',
            json_encode($given, JSON_THROW_ON_ERROR)
        );
    }
}
