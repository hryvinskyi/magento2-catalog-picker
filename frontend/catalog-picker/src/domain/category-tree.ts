/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The categories as a tree a person walks. The list they come in is the order they are read in: every category stands
 * after the one above it and before the next one beside it.
 */
import type { Entry } from './entries.ts';
import { placeAfterKey } from './steps.ts';

export interface CategoryEntry extends Entry {
    /** The category above; null at the top. */
    readonly parentId: number | null;
    /** The names from the top down to this category, its own last. */
    readonly path: readonly string[];
    readonly isEnabled: boolean;
}

export interface TreeRow {
    readonly category: CategoryEntry;
    /** How deep it stands; 1 at the top. */
    readonly level: number;
    /** Whether its branch is open; null when nothing lies below it. */
    readonly isOpen: boolean | null;
}

/** The rows a person sees while these branches are open. */
export function rowsOf(categories: readonly CategoryEntry[], open: ReadonlySet<number>): readonly TreeRow[] {
    const parents = new Set(categories.map(({ parentId }) => parentId));
    const levels = new Map<number, number>();
    const rows: TreeRow[] = [];
    for (const category of categories) {
        const { id, parentId } = category;
        const above = parentId === null ? 0 : open.has(parentId) ? levels.get(parentId) : undefined;
        if (above !== undefined) {
            levels.set(id, above + 1);
            rows.push({ category, level: above + 1, isOpen: parents.has(id) ? open.has(id) : null });
        }
    }

    return rows;
}

/** The branches to open so that these categories are seen. */
export function openedTo(categories: readonly CategoryEntry[], ids: readonly number[]): ReadonlySet<number> {
    const parentOf = new Map(categories.map(({ id, parentId }) => [id, parentId]));
    const open = new Set<number>();
    for (const id of ids) {
        for (let above = parentOf.get(id) ?? null; above !== null && !open.has(above); above = parentOf.get(above) ?? null) {
            open.add(above);
        }
    }

    return open;
}

const MARKS = /\p{M}+/gu;

/** A text without its case and its accents, for comparing. */
const folded = (text: string): string => text.normalize('NFD').replace(MARKS, '').toLowerCase();

/**
 * The categories a search finds: every word stands somewhere on the way down to the category, and one of them at least
 * in its own name, so that a found branch does not bring everything below it.
 */
export function matching(categories: readonly CategoryEntry[], search: string): readonly CategoryEntry[] {
    const words = folded(search).split(/\s+/).filter((word) => word !== '');

    return categories.filter(({ name, path }) => {
        const own = folded(name);
        const way = folded(path.join(' '));

        return words.some((word) => own.includes(word)) && words.every((word) => way.includes(word));
    });
}

/** What a key does in the tree: it opens or closes a branch, or goes to a category. */
export interface TreeStep {
    readonly kind: 'open' | 'close' | 'go';
    readonly id: number;
}

const goTo = (row: TreeRow | undefined): TreeStep | null => (row === undefined ? null : { kind: 'go', id: row.category.id });

const SIDE_STEPS: ReadonlyMap<string, (rows: readonly TreeRow[], place: number, row: TreeRow) => TreeStep | null> = new Map([
    ['ArrowRight', (rows: readonly TreeRow[], place: number, { category, isOpen }: TreeRow): TreeStep | null => {
        if (isOpen === null) {
            return null;
        }

        return isOpen ? goTo(rows[place + 1]) : { kind: 'open', id: category.id };
    }],
    ['ArrowLeft', (rows: readonly TreeRow[], _place: number, { category, isOpen }: TreeRow): TreeStep | null =>
        (isOpen === true ? { kind: 'close', id: category.id } : goTo(rows.find((row) => row.category.id === category.parentId)))],
]);

/** What a key does on a category; null when it does nothing there. */
export function afterTreeKey(rows: readonly TreeRow[], id: number, key: string): TreeStep | null {
    const place = rows.findIndex(({ category }) => category.id === id);
    const row = rows[place];
    if (row === undefined) {
        return null;
    }
    const aside = SIDE_STEPS.get(key);
    if (aside !== undefined) {
        return aside(rows, place, row);
    }
    const next = placeAfterKey(place, rows.length, key);

    return next === null ? null : goTo(rows[next]);
}
