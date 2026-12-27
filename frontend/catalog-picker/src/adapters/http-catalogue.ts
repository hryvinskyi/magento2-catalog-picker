/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The endpoints of the catalogue behind the ports of the windows. */
import { READ_DEADLINE_MS, type JsonClient } from '@hryvinskyi/admin-ui';
import type { CatalogPickerConfig } from '../../../../types/catalog-picker.d.ts';
import type { CategoryShelf, ProductShelf } from '../application/ports.ts';
import type { Product } from '../domain/entries.ts';
import { readCategories, readProductPage, readProducts } from './wire.ts';

type Urls = CatalogPickerConfig['urls'];

/** How many ids one address carries. Servers refuse an address that is too long. */
const IDS_AT_ONCE = 200;

/** Reading every category of a large shop takes longer than an ordinary request. */
const TREE_DEADLINE_MS = 30_000;

export function httpProductShelf(client: JsonClient, urls: Pick<Urls, 'products' | 'chosen'>, storeId: number): ProductShelf {
    const read = (url: string, query: Readonly<Record<string, string>>, signal: AbortSignal): Promise<unknown> =>
        client.get(url, { signal, query: { storeId: String(storeId), ...query }, timeoutMs: READ_DEADLINE_MS });

    return Object.freeze({
        find: async (text: string, page: number, signal: AbortSignal) =>
            readProductPage(await read(urls.products, { text, page: String(page) }, signal)),
        async chosen(ids: readonly number[], signal: AbortSignal): Promise<readonly Product[]> {
            const parts = Array.from(
                { length: Math.ceil(ids.length / IDS_AT_ONCE) },
                (_, index) => ids.slice(index * IDS_AT_ONCE, (index + 1) * IDS_AT_ONCE),
            );
            const answers = parts.map(async (part) => readProducts(await read(urls.chosen, { ids: part.join(',') }, signal)));

            return (await Promise.all(answers)).flat();
        },
    });
}

export function httpCategoryShelf(client: JsonClient, urls: Pick<Urls, 'categories'>, storeId: number): CategoryShelf {
    return Object.freeze({
        tree: async (signal: AbortSignal) =>
            readCategories(await client.get(urls.categories, {
                signal,
                query: { storeId: String(storeId) },
                timeoutMs: TREE_DEADLINE_MS,
            })),
    });
}
