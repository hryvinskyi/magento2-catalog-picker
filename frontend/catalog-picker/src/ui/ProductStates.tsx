/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** What keeps a product out of sight of the buyers, in words. */
import type { JSX } from 'preact';
import { Badge } from '@hryvinskyi/admin-ui';
import type { Product } from '../domain/entries.ts';
import { useWords } from './words.tsx';

export function ProductStates({ product }: { readonly product: Product }): JSX.Element {
    const { t } = useWords();

    return (
        <>
            {product.isEnabled ? null : <Badge variant="off">{t('products.disabled')}</Badge>}
            {product.isVisible ? null : <Badge>{t('products.hidden')}</Badge>}
        </>
    );
}
