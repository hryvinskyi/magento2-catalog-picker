/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The small picture of a product, or the glyph of a picture where it has none. */
import type { JSX } from 'preact';
import { Icon } from '@hryvinskyi/admin-ui';

export function Thumbnail({ address }: { readonly address: string }): JSX.Element {
    return (
        <span class="hcp-thumb" aria-hidden="true">
            {address === '' ? <Icon name="image" size={20} /> : <img src={address} alt="" loading="lazy" />}
        </span>
    );
}
