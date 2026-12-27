/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** Reads the answers of the endpoints, field by field. */
import { at, bool, filledText, items, nullable, record, text, wholeNumber } from '@hryvinskyi/admin-ui';
import type { ProductPage } from '../application/ports.ts';
import type { CategoryEntry } from '../domain/category-tree.ts';
import type { Product } from '../domain/entries.ts';

function readProduct(value: unknown, path: string): Product {
    const fields = record(value, path);

    return {
        id: wholeNumber(fields['id'], at(path, 'id')),
        name: text(fields['name'], at(path, 'name')),
        sku: text(fields['sku'], at(path, 'sku')),
        price: text(fields['price'], at(path, 'price')),
        thumbnail: text(fields['thumbnail'], at(path, 'thumbnail')),
        isEnabled: bool(fields['enabled'], at(path, 'enabled')),
        isVisible: bool(fields['visible'], at(path, 'visible')),
    };
}

export function readProducts(value: unknown): readonly Product[] {
    return items(record(value, 'answer')['products'], 'answer.products', readProduct);
}

export function readProductPage(value: unknown): ProductPage {
    const fields = record(value, 'answer');
    const count = (key: string): number => wholeNumber(fields[key], at('answer', key));

    return { products: readProducts(value), total: count('total'), page: count('page'), pageSize: count('pageSize') };
}

function readCategory(value: unknown, path: string): CategoryEntry {
    const fields = record(value, path);
    const names = items(fields['path'], at(path, 'path'), text);

    return {
        id: wholeNumber(fields['id'], at(path, 'id')),
        parentId: nullable(fields['parentId'], at(path, 'parentId'), wholeNumber),
        name: filledText(names.at(-1), at(path, 'path')),
        path: names,
        isEnabled: bool(fields['enabled'], at(path, 'enabled')),
    };
}

export function readCategories(value: unknown): readonly CategoryEntry[] {
    return items(record(value, 'answer')['categories'], 'answer.categories', readCategory);
}
