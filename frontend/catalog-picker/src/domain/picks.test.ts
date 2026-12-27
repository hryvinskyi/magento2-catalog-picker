/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

import assert from 'node:assert/strict';
import { test } from 'node:test';
import { afterMove, afterPick, placeOf, without } from './picks.ts';

const pick = (id: number) => ({ id });
const PICKS = [pick(5), pick(3), pick(9)];
const ids = (picks: readonly { readonly id: number }[]): readonly number[] => picks.map(({ id }) => id);

test('a pick joins the end, and picking it again takes it out and closes the gap', () => {
    const joined = afterPick(PICKS, pick(4), false);

    assert.deepEqual(ids(joined), [5, 3, 9, 4]);
    assert.equal(placeOf(joined, 4), 4);
    assert.deepEqual(ids(afterPick(joined, pick(3), false)), [5, 9, 4]);
    assert.equal(placeOf(afterPick(joined, pick(3), false), 9), 2);
    assert.equal(placeOf(joined, 100), null, 'what is not picked has no place');
});

test('where one can be picked, another takes its place, and picking it again leaves none', () => {
    assert.deepEqual(ids(afterPick([pick(5)], pick(4), true)), [4]);
    assert.deepEqual(ids(afterPick([pick(4)], pick(4), true)), []);
});

test('a moved pick stands at the place asked for, and never outside the list', () => {
    assert.deepEqual(ids(afterMove(PICKS, 5, 1)), [3, 5, 9]);
    assert.deepEqual(ids(afterMove(PICKS, 9, 0)), [9, 5, 3]);
    assert.deepEqual(ids(afterMove(PICKS, 5, 7)), [3, 9, 5]);
    assert.equal(afterMove(PICKS, 100, 0), PICKS, 'nothing moves for one that is not picked');
});

test('a removed pick leaves the others in their order', () => {
    assert.deepEqual(ids(without(PICKS, 3)), [5, 9]);
});
