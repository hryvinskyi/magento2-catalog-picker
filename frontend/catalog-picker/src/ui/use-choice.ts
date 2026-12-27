/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The picks of an open window. They start as the earlier choice, and stay with the window until they are used. */
import { useMemo, useState } from 'preact/hooks';
import type { Entry } from '../domain/entries.ts';
import { afterMove, afterPick, earlierChoice, without, type EarlierChoice } from '../domain/picks.ts';

export interface Choice<E extends Entry> extends EarlierChoice<E> {
    /** Whether the earlier choice is known, so that there is something to change. */
    readonly isReady: boolean;
    readonly isSingle: boolean;
    readonly pick: (entry: E) => void;
    readonly move: (id: number, to: number) => void;
    readonly remove: (id: number) => void;
}

/**
 * @param known What the chosen ids stand for; null until it is read.
 * @param chosen The ids chosen before, in their order.
 */
export function useChoice<E extends Entry>(
    known: readonly E[] | null,
    chosen: readonly number[],
    isSingle: boolean,
): Choice<E> {
    const [made, setMade] = useState<readonly E[] | null>(null);
    const earlier = useMemo(() => earlierChoice(known ?? [], chosen, isSingle), [known, chosen, isSingle]);
    const change = (next: (picks: readonly E[]) => readonly E[]): void => setMade((picks) => next(picks ?? earlier.picks));

    return {
        picks: made ?? earlier.picks,
        gone: known === null ? 0 : earlier.gone,
        isReady: known !== null,
        isSingle,
        pick: (entry) => change((picks) => afterPick(picks, entry, isSingle)),
        move: (id, to) => change((picks) => afterMove(picks, id, to)),
        remove: (id) => change((picks) => without(picks, id)),
    };
}
