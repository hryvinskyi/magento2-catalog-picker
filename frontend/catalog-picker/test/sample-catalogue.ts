/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * A small catalogue and its endpoints, for the tests that open the windows as a page does: the configuration is the
 * fixture the PHP side is tested against, and only the network is a fake.
 *
 *     Bags (10)                Gifts (20, disabled)
 *       Totes (11)
 *         Canvas totes (12)
 *       Backpacks (13)
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import type { CatalogPickerProps, MountedCatalogPicker, PickedCategory, PickedProduct } from '../../../types/catalog-picker.d.ts';

type Module = Pick<typeof import('../../../types/catalog-picker.d.ts'), 'mount' | 'readConfig'>;

interface ProductAnswer {
    readonly id: number;
    readonly name: string;
    readonly sku: string;
    readonly price: string;
    readonly thumbnail: string;
    readonly enabled: boolean;
    readonly visible: boolean;
}

const product = (id: number, name: string, sku: string, states: Partial<ProductAnswer> = {}): ProductAnswer =>
    ({ id, name, sku, price: '$10.00', thumbnail: '', enabled: true, visible: true, ...states });

export const PRODUCTS: readonly ProductAnswer[] = [
    product(1, 'Backpack', 'BP-1', { thumbnail: 'https://shop.test/media/backpack.jpg' }),
    product(2, 'Belt', 'BT-2', { enabled: false }),
    product(3, 'Crossbody', 'CB-3', { visible: false }),
    product(4, 'Tote', 'TT-4', { price: '' }),
    product(5, 'Weekender', 'WK-5'),
];

const PAGE_SIZE = 4;

const category = (id: number, parentId: number | null, path: readonly string[], enabled = true) => ({ id, parentId, path, enabled });

const CATEGORIES = [
    category(10, null, ['Bags']),
    category(11, 10, ['Bags', 'Totes']),
    category(12, 11, ['Bags', 'Totes', 'Canvas totes']),
    category(13, 10, ['Bags', 'Backpacks']),
    category(20, null, ['Gifts'], false),
];

/** An answer of an endpoint: a status with its body. */
export type Answer = readonly [status: number, body: unknown];

export interface SampleCatalogue {
    /** What an address answers next in place of its own answer, by the last part of its path. */
    readonly next: Map<string, Answer>;
    /** Holds back the answers of an address until the test lets them go, by the last part of its path. */
    readonly held: Map<string, Promise<void>>;
    readonly requests: readonly URL[];
    readonly fetch: typeof window.fetch;
}

const lastPart = (url: URL): string => /\/catalog_picker\/\w+\/(\w+)\//.exec(url.pathname)?.[1] ?? '';

export function sampleCatalogue(): SampleCatalogue {
    const requests: URL[] = [];
    const next = new Map<string, Answer>();
    const held = new Map<string, Promise<void>>();
    const answers: Readonly<Record<string, (query: URLSearchParams) => unknown>> = {
        find: (query) => {
            const text = (query.get('text') ?? '').toLowerCase();
            const page = Number(query.get('page'));
            const found = PRODUCTS.filter(({ name, sku }) => `${name} ${sku}`.toLowerCase().includes(text));

            return { products: found.slice((page - 1) * PAGE_SIZE, page * PAGE_SIZE), total: found.length, page, pageSize: PAGE_SIZE };
        },
        chosen: (query) => ({
            products: (query.get('ids') ?? '').split(',').flatMap((id) => PRODUCTS.filter((one) => String(one.id) === id)),
        }),
        tree: () => ({ categories: CATEGORIES }),
    };

    return {
        next,
        held,
        requests,
        fetch: async (address, init) => {
            const url = new URL(String(address), 'https://admin.test/');
            const part = lastPart(url);
            requests.push(url);
            const [status, body] = next.get(part) ?? [200, answers[part]?.(url.searchParams)];
            next.delete(part);
            await held.get(part);
            init?.signal?.throwIfAborted();

            return new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json' } });
        },
    };
}

/** What the page was told, in the order it was told. */
export interface Told {
    readonly used: (readonly PickedProduct[] | readonly PickedCategory[])[];
    closed: number;
}

export interface WindowOptions {
    readonly window: CatalogPickerProps['window'];
    readonly chosen?: readonly number[];
    readonly single?: boolean;
    readonly note?: string;
}

export interface OpenedWindow {
    readonly element: HTMLElement;
    readonly mounted: MountedCatalogPicker;
    readonly told: Told;
}

/** Opens a window over a catalogue, as a page does with the configuration PHP printed. */
export function openOver(
    catalogue: Pick<SampleCatalogue, 'fetch'>,
    { mount, readConfig }: Module,
    { chosen = [], ...options }: WindowOptions,
): OpenedWindow {
    const file = new URL('../../../Test/_contract/catalog-picker.json', import.meta.url);
    const printed: unknown = JSON.parse(readFileSync(file, 'utf8'));
    window.fetch = catalogue.fetch;
    const element = document.createElement('div');
    document.body.append(element);
    const told: Told = { used: [], closed: 0 };
    const mounted = mount(element, {
        ...readConfig(printed),
        ...options,
        title: 'Choose for the shelf',
        subtitle: 'They stand in the order you pick them.',
        storeId: 3,
        chosen,
        onUse: (picked: readonly PickedProduct[] | readonly PickedCategory[]) => void told.used.push(picked),
        onClose: () => {
            told.closed += 1;
        },
    });
    assert.ok(element.childNodes.length > 0);

    return { element, mounted, told };
}
