/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** One page of products. Tab reaches one row; the arrows walk the others, and Enter or Space picks. */
import type { JSX } from 'preact';
import type { Product } from '../domain/entries.ts';
import { placeOf } from '../domain/picks.ts';
import { placeAfterKey } from '../domain/steps.ts';
import { PickMark } from './PickMark.tsx';
import { ProductStates } from './ProductStates.tsx';
import { Thumbnail } from './Thumbnail.tsx';
import type { Choice } from './use-choice.ts';
import type { HeldRow } from './use-held-row.ts';
import { useWords } from './words.tsx';

export interface ProductRowsProps {
    readonly products: readonly Product[];
    readonly choice: Choice<Product>;
    readonly held: HeldRow<HTMLUListElement>;
    /** Whether another page is on its way. */
    readonly isBusy: boolean;
}

export function ProductRows({ products, choice, held, isBusy }: ProductRowsProps): JSX.Element {
    const { t } = useWords();
    const onKeyDown = (event: KeyboardEvent, product: Product, place: number): void => {
        const next = placeAfterKey(place, products.length, event.key);
        if (next === null && event.key !== 'Enter') {
            return;
        }
        event.preventDefault();
        if (next === null) {
            choice.pick(product);
        } else {
            held.focus(products[next]?.id);
        }
    };

    return (
        <ul ref={held.list} class="hcp-list" aria-label={t('products.list')} aria-busy={isBusy}>
            {products.map((product, place) => {
                const noteId = `hcp-product-${String(product.id)}`;

                return (
                    <li key={product.id}>
                        <button
                            type="button"
                            class="hcp-row"
                            data-id={product.id}
                            tabIndex={product.id === held.heldId ? 0 : -1}
                            aria-label={t('row.pick', product.name)}
                            aria-describedby={noteId}
                            aria-pressed={placeOf(choice.picks, product.id) !== null}
                            onFocus={() => held.hold(product.id)}
                            onClick={() => choice.pick(product)}
                            onKeyDown={(event) => onKeyDown(event, product, place)}
                        >
                            <PickMark choice={choice} id={product.id} />
                            <Thumbnail address={product.thumbnail} />
                            <span class="hcp-row__name">{product.name}</span>
                            <span id={noteId} class="hcp-row__note">
                                <span class="hcp-row__sku">{product.sku}</span>
                                <ProductStates product={product} />
                                <span class="hcp-row__price">{product.price}</span>
                            </span>
                        </button>
                    </li>
                );
            })}
        </ul>
    );
}
