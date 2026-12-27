/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** Where the keys and the pointer lead in a list, by places counted from 0. */

const STEPS: ReadonlyMap<string, (from: number, last: number) => number> = new Map([
    ['ArrowDown', (from: number, last: number) => Math.min(from + 1, last)],
    ['ArrowUp', (from: number) => Math.max(from - 1, 0)],
    ['Home', () => 0],
    ['End', (_from: number, last: number) => last],
]);

/** The place a key leads to; null for a key that leads nowhere, and in a list without rows. */
export function placeAfterKey(from: number, count: number, key: string): number | null {
    const step = STEPS.get(key);

    return step === undefined || count === 0 ? null : step(from, count - 1);
}

/**
 * The place of a dragged row: it moves over a neighbour once the pointer has passed the middle of that neighbour.
 *
 * @param y Where the pointer is.
 * @param middles The middles of the rows from the first to the last, the dragged one among them.
 * @param from The place of the dragged row now.
 */
export function placeAt(y: number, middles: readonly number[], from: number): number {
    const passedBelow = middles.filter((middle, place) => place > from && middle < y).length;
    const passedAbove = middles.filter((middle, place) => place < from && middle > y).length;

    return from + passedBelow - passedAbove;
}
