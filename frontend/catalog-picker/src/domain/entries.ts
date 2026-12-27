/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** What a person picks: products and categories, as they stand in one store view. */

/** Anything that can be picked: it is one thing by its id, and a person knows it by its name. */
export interface Entry {
    readonly id: number;
    readonly name: string;
}

export interface Product extends Entry {
    readonly sku: string;
    /** Written out with its currency; '' when the product has none of its own. */
    readonly price: string;
    /** '' when the product has no picture. */
    readonly thumbnail: string;
    readonly isEnabled: boolean;
    /** Whether it is listed or found by itself, rather than only as a part of another product. */
    readonly isVisible: boolean;
}
