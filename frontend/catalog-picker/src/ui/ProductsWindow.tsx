/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** Choosing products: they are found by name and SKU, a page at a time, so that a large catalogue is never read whole. */
import type { JSX } from 'preact';
import { useCallback, useEffect, useMemo, useRef, useState } from 'preact/hooks';
import { CardState, Pager } from '@hryvinskyi/admin-ui';
import type { ProductsWindow as Host } from '../../../../types/catalog-picker.d.ts';
import type { ProductShelf, Report } from '../application/ports.ts';
import { PickerWindow } from './PickerWindow.tsx';
import { ProductRows } from './ProductRows.tsx';
import { ProductStates } from './ProductStates.tsx';
import { Results } from './Results.tsx';
import { SearchBar } from './SearchBar.tsx';
import { Thumbnail } from './Thumbnail.tsx';
import { useChoice } from './use-choice.ts';
import { useHeldRow } from './use-held-row.ts';
import { useReading } from './use-reading.ts';
import { useSearch } from './use-search.ts';
import { useSettled } from './use-settled.ts';
import { useWords } from './words.tsx';

/** How long a search stands still before it is asked for, in milliseconds. */
const SEARCH_DELAY_MS = 250;

export interface ProductsWindowProps {
    readonly host: Omit<Host, 'window'>;
    readonly shelf: ProductShelf;
    readonly report: Report;
}

export function ProductsWindow({ host, shelf, report }: ProductsWindowProps): JSX.Element {
    const { t, tn } = useWords();
    const search = useSearch();
    const text = useSettled(search.text.trim(), SEARCH_DELAY_MS);
    // A page belongs to its search: another search starts at its first page, and coming back to one starts it anew.
    const [turned, setTurned] = useState({ text, page: 1 });
    if (turned.text !== text) {
        setTurned({ text, page: 1 });
    }
    const page = turned.text === text ? turned.page : 1;

    const earlier = useReading(useCallback((signal) => shelf.chosen(host.chosen, signal), [shelf, host.chosen]), report);
    const found = useReading(useCallback((signal) => shelf.find(text, page, signal), [shelf, text, page]), report);
    const choice = useChoice(earlier.value, host.chosen, host.single ?? false);
    const products = found.value?.products ?? [];
    const held = useHeldRow<HTMLUListElement>(useMemo(() => products.map(({ id }) => id), [products]));

    const scroller = useRef<HTMLDivElement>(null);
    useEffect(() => {
        if (scroller.current !== null) {
            scroller.current.scrollTop = 0;
        }
    }, [found.value]);

    return (
        <PickerWindow
            host={host}
            choice={choice}
            icon="sell"
            useOne={t('products.use-one')}
            gone={(count) => tn('products.gone', count)}
            onUse={host.onUse}
            pictureOf={(product) => <Thumbnail address={product.thumbnail} />}
            noteOf={(product) => <><span>{product.sku}</span><ProductStates product={product} /></>}
        >
            <SearchBar search={search} label={t('products.search')} onDown={() => held.focus()} />
            <div ref={scroller} class="hcp-scroll">
                <Results readings={[earlier, found]} loading={t('products.loading')} failed={t('products.failed')}>
                    {products.length > 0 ? (
                        <ProductRows products={products} choice={choice} held={held} isBusy={found.isBusy} />
                    ) : text === '' ? (
                        <CardState kind="empty" title={t('products.empty')} text={t('products.empty-text')} />
                    ) : (
                        <CardState
                            kind="no-match"
                            title={t('products.none', text)}
                            text={t('products.none-text')}
                            action={{ label: t('action.clear-search'), onClick: search.clear }}
                        />
                    )}
                </Results>
            </div>
            {found.value === null || products.length === 0 ? null : (
                <Pager
                    page={found.value.page}
                    pageSize={found.value.pageSize}
                    total={found.value.total}
                    onPage={(to) => setTurned({ text, page: to })}
                />
            )}
        </PickerWindow>
    );
}
