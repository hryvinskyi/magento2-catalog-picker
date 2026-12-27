/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The entry module and composition root: it reads the props, builds the requests over the page's `fetch`, and draws the
 * asked window inside the element with the design system's words and glyphs, which reach it through the props because
 * the element belongs to another application's page.
 */
import { render, type JSX } from 'preact';
import {
    createPageClient,
    createTranslator,
    IconsProvider,
    KitProvider,
    parseGlyphLibrary,
    type Translator,
} from '@hryvinskyi/admin-ui';
import type {
    CatalogPickerProps,
    CategoriesWindow as CategoriesHost,
    MountedCatalogPicker,
    ProductsWindow as ProductsHost,
} from '../../../types/catalog-picker.d.ts';
import { readConfig } from './adapters/config.ts';
import { httpCategoryShelf, httpProductShelf } from './adapters/http-catalogue.ts';
import { CategoriesWindow } from './ui/CategoriesWindow.tsx';
import { ProductsWindow } from './ui/ProductsWindow.tsx';
import { WordsProvider } from './ui/words.tsx';

export { readConfig } from './adapters/config.ts';

const report = (error: unknown): void => console.error('The catalog picker could not read the catalogue', error);

const wordsFrom = (locale: string, phrases: Readonly<Record<string, string>>): Translator => createTranslator({
    locale,
    phrases: new Map(Object.entries(phrases)),
    onMissing: (key) => console.error(`The catalog picker has no text "${key}"`),
});

/** Windows mounted so far: each has ids of its own, whatever else the page holds. */
let mounts = 0;

interface Hosts {
    readonly products: ProductsHost;
    readonly categories: CategoriesHost;
}

type HostOf<K extends keyof Hosts> = { [P in K]: Hosts[P] & { readonly window: P } }[K];

type Windows = { readonly [P in keyof Hosts]: (host: HostOf<P>) => JSX.Element };

const drawn = <K extends keyof Hosts>(windows: Windows, host: HostOf<K>): JSX.Element => windows[host.window](host);

export function mount(element: HTMLElement, props: CatalogPickerProps): MountedCatalogPicker {
    const config = readConfig(props);
    const { locale, urls } = config;
    const client = createPageClient({
        formKey: config.formKey,
        baseUrl: window.location.href,
        fetch: (url, init) => window.fetch(url, init),
    });
    const windows: Windows = {
        products: (host) => (
            <ProductsWindow host={host} shelf={httpProductShelf(client, urls, host.storeId)} report={report} />
        ),
        categories: (host) => (
            <CategoriesWindow host={host} shelf={httpCategoryShelf(client, urls, host.storeId)} report={report} />
        ),
    };
    mounts += 1;
    const idPrefix = `hcp-window-${mounts}-`;
    const root = document.createElement('div');
    root.className = 'hui hcp';
    element.replaceChildren(root);
    render(
        <KitProvider kit={{ locale, translator: wordsFrom(locale, config.kitPhrases), idPrefix }}>
            <IconsProvider library={parseGlyphLibrary(config.icons)}>
                <WordsProvider words={wordsFrom(locale, config.labels)}>{drawn(windows, props)}</WordsProvider>
            </IconsProvider>
        </KitProvider>,
        root,
    );

    return {
        close() {
            render(null, root);
            root.remove();
        },
    };
}
