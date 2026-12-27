/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

import assert from 'node:assert/strict';
import { test } from 'node:test';
import { createPageClient } from '@hryvinskyi/admin-ui';
import { httpProductShelf } from './http-catalogue.ts';

test('a long choice is read in several requests, so that no address grows without end, and comes back in its order', async () => {
    const ids = Array.from({ length: 450 }, (_, index) => 450 - index);
    const asked: number[] = [];
    const client = createPageClient({
        formKey: 'form-key',
        baseUrl: 'https://admin.test/',
        fetch: async (url) => {
            const part = (new URL(String(url)).searchParams.get('ids') ?? '').split(',').map(Number);
            asked.push(part.length);
            const products = part.map((id) =>
                ({ id, name: `Product ${id}`, sku: `P-${id}`, price: '', thumbnail: '', enabled: true, visible: true }));

            return new Response(JSON.stringify({ products }), { headers: { 'Content-Type': 'application/json' } });
        },
    });
    const shelf = httpProductShelf(client, { products: '/find/', chosen: '/chosen/' }, 0);

    const read = await shelf.chosen(ids, new AbortController().signal);

    assert.deepEqual(read.map(({ id }) => id), ids);
    assert.ok(Math.max(...asked) <= 200, `the longest part has ${Math.max(...asked)} ids`);
    assert.deepEqual(await shelf.chosen([], new AbortController().signal), []);
    assert.ok(!asked.includes(0) && asked.length === 3, 'nothing chosen is nothing to ask');
});
