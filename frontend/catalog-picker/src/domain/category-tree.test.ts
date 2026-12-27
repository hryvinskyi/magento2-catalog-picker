/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

import assert from 'node:assert/strict';
import { test } from 'node:test';
import { afterTreeKey, matching, openedTo, rowsOf, type CategoryEntry } from './category-tree.ts';

const category = (id: number, parentId: number | null, ...path: string[]): CategoryEntry =>
    ({ id, parentId, name: path.at(-1) ?? '', path, isEnabled: true });

/*
 *   Women (1)  >  Shoes (2)  >  Sneakers (3)
 *              >  Crème (4)
 *   Shoe care (5)
 */
const SHOP = [
    category(1, null, 'Women'),
    category(2, 1, 'Women', 'Shoes'),
    category(3, 2, 'Women', 'Shoes', 'Sneakers'),
    category(4, 1, 'Women', 'Crème'),
    category(5, null, 'Shoe care'),
];
const shown = (open: readonly number[]) => rowsOf(SHOP, new Set(open));
const found = (words: string): readonly number[] => matching(SHOP, words).map(({ id }) => id);

test('a branch shows its categories only when it and every one above it are open', () => {
    assert.deepEqual(shown([]).map(({ category: { id } }) => id), [1, 5]);
    assert.deepEqual(shown([2]).map(({ category: { id } }) => id), [1, 5], 'an open branch in a closed one stays out of sight');
    assert.deepEqual(
        shown([1, 2]).map(({ category: { id }, level, isOpen }) => [id, level, isOpen]),
        [[1, 1, true], [2, 2, true], [3, 3, null], [4, 2, null], [5, 1, null]],
    );
    assert.equal(shown([])[0]?.isOpen, false);
});

test('the tree opens down to what was chosen, and not past it', () => {
    assert.deepEqual([...openedTo(SHOP, [3, 5])].sort(), [1, 2]);
    assert.deepEqual([...openedTo(SHOP, [2])], [1]);
});

test('a category is found by its own name together with the names above it, whatever the case and the accents', () => {
    assert.deepEqual(found('SHOE'), [2, 5]);
    assert.deepEqual(found('women shoes'), [2]);
    assert.deepEqual(found(' creme '), [4]);
    assert.deepEqual(found('women nothing'), []);
});

test('Right opens a branch and then goes into it, Left closes it and then goes to the one above', () => {
    const step = (open: readonly number[], id: number, key: string) => afterTreeKey(shown(open), id, key);

    assert.deepEqual(step([], 1, 'ArrowRight'), { kind: 'open', id: 1 });
    assert.deepEqual(step([1], 1, 'ArrowRight'), { kind: 'go', id: 2 });
    assert.equal(step([1], 4, 'ArrowRight'), null, 'nothing lies below');
    assert.deepEqual(step([1], 1, 'ArrowLeft'), { kind: 'close', id: 1 });
    assert.deepEqual(step([1, 2], 3, 'ArrowLeft'), { kind: 'go', id: 2 });
    assert.equal(step([], 1, 'ArrowLeft'), null, 'nothing stands above');
    assert.deepEqual(step([1], 4, 'ArrowDown'), { kind: 'go', id: 5 });
});
