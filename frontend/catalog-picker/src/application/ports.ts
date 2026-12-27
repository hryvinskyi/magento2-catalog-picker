/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** Where the windows read the catalogue. */
import type { CategoryEntry } from '../domain/category-tree.ts';
import type { Product } from '../domain/entries.ts';

/** One page of the products a search finds. */
export interface ProductPage {
    readonly products: readonly Product[];
    /** How many it finds on all pages. */
    readonly total: number;
    /** From 1. */
    readonly page: number;
    readonly pageSize: number;
}

export interface ProductShelf {
    /** The products whose name or SKU holds every word of the text; all of them for ''. */
    find(text: string, page: number, signal: AbortSignal): Promise<ProductPage>;
    /** The products with these ids that are in the catalogue, in the order of the ids. */
    chosen(ids: readonly number[], signal: AbortSignal): Promise<readonly Product[]>;
}

export interface CategoryShelf {
    /** Every category, each after the one above it. */
    tree(signal: AbortSignal): Promise<readonly CategoryEntry[]>;
}

/** Told every fault with the thrown value, whose details never reach the screen. */
export type Report = (error: unknown) => void;
