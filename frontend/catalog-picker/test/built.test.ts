/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The built file as a page loads it: by its address, with the modules the page's import map holds. Its own build
 * leaves those out, so only the file itself shows that they fit together.
 */
import assert from 'node:assert/strict';
import { registerHooks } from 'node:module';
import { test } from 'node:test';
import { screen } from '@testing-library/preact';
import { openOver, sampleCatalogue } from './sample-catalogue.ts';

type Built = typeof import('../../../types/catalog-picker.d.ts');

const isBuilt = (value: unknown): value is Built => typeof value === 'object' && value !== null && 'mount' in value && 'readConfig' in value;

const BUILT = new URL('../../../view/adminhtml/web/js/catalog-picker.js', import.meta.url).href;
const KIT = import.meta.resolve('@hryvinskyi/admin-ui');
const KIT_FILES = new URL('.', KIT).href;

/** The page's own copies: the kit draws with the UI library the page holds, apart from the one the tests draw with. */
const IMPORT_MAP: Readonly<Record<string, string>> = {
    preact: `${KIT_FILES}vendor/preact.js`,
    'preact/hooks': `${KIT_FILES}vendor/preact-hooks.js`,
    'preact/jsx-runtime': `${KIT_FILES}vendor/preact-jsx-runtime.js`,
    '@hryvinskyi/admin-ui': `${KIT}?page`,
};

registerHooks({
    resolve(specifier, context, nextResolve) {
        const parent = context.parentURL ?? '';
        const url = specifier === BUILT ? BUILT : parent === BUILT || parent.startsWith(KIT_FILES) ? IMPORT_MAP[specifier] : undefined;

        return url === undefined ? nextResolve(specifier, context) : { url, format: 'module', shortCircuit: true };
    },
});

test('the built file opens a window on a page and takes it away again without a word', async () => {
    const built: unknown = await import(BUILT);
    assert.ok(isBuilt(built));
    const { element, mounted, told } = openOver(sampleCatalogue(), built, { window: 'products' });

    assert.ok(await screen.findByRole('button', { name: 'Pick Backpack' }));
    mounted.close();
    assert.equal(element.childNodes.length, 0);
    assert.deepEqual(told, { used: [], closed: 0 });
});
