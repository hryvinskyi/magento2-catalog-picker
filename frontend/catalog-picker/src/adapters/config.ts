/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** Reads the configuration the server prints, field by field. */
import { at, filledText, keyed, record, text } from '@hryvinskyi/admin-ui';
import type { CatalogPickerConfig } from '../../../../types/catalog-picker.d.ts';

const ANY_KEY = { guard: (raw: string): raw is string => raw !== '', expected: 'a key' };

const words = (value: unknown, path: string): Readonly<Record<string, string>> =>
    Object.fromEntries(keyed(value, path, ANY_KEY, text));

/** The printed configuration; the first field that is not as agreed throws a contract error naming its path. */
export function readConfig(value: unknown): CatalogPickerConfig {
    const config = record(value, 'config');
    const read = <T>(key: string, reader: (value: unknown, path: string) => T): T => reader(config[key], at('config', key));
    const urls = read('urls', record);
    const url = (key: string): string => filledText(urls[key], at('config.urls', key));

    return {
        urls: { products: url('products'), chosen: url('chosen'), categories: url('categories') },
        formKey: read('formKey', filledText),
        labels: read('labels', words),
        locale: read('locale', filledText),
        kitPhrases: read('kitPhrases', words),
        icons: config['icons'],
    };
}
