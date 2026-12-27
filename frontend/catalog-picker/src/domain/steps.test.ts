/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

import assert from 'node:assert/strict';
import { test } from 'node:test';
import { placeAt, placeAfterKey } from './steps.ts';

test('the arrows go one row on and stop at the ends, Home and End go to them, any other key goes nowhere', () => {
    const steps: readonly (readonly [key: string, from: number, to: number | null])[] = [
        ['ArrowDown', 0, 1],
        ['ArrowDown', 2, 2],
        ['ArrowUp', 1, 0],
        ['ArrowUp', 0, 0],
        ['Home', 2, 0],
        ['End', 0, 2],
        ['a', 1, null],
    ];
    for (const [key, from, to] of steps) {
        assert.equal(placeAfterKey(from, 3, key), to, `${key} from ${from}`);
    }
    assert.equal(placeAfterKey(0, 0, 'ArrowDown'), null, 'an empty list has no row to go to');
});

test('a dragged row takes the place of the row whose middle the pointer has passed', () => {
    const middles = [20, 60, 100];

    assert.equal(placeAt(5, middles, 1), 0);
    assert.equal(placeAt(59, middles, 0), 0);
    assert.equal(placeAt(61, middles, 0), 1);
    assert.equal(placeAt(500, middles, 0), 2);
    assert.equal(placeAt(59, middles, 2), 1);
});
