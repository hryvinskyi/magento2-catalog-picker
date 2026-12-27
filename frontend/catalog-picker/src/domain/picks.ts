/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The picks in the order they were made: each stands in it once, and a move or a removal closes the gap it leaves. */

interface Identified {
    readonly id: number;
}

/** The picks after one more press on something: it joins the end, or leaves when it was picked already. */
export function afterPick<T extends Identified>(picks: readonly T[], picked: T, single: boolean): readonly T[] {
    if (placeOf(picks, picked.id) !== null) {
        return without(picks, picked.id);
    }

    return single ? [picked] : [...picks, picked];
}

/** The picks with one of them at another place, counted from 0; a place outside the list is its nearest end. */
export function afterMove<T extends Identified>(picks: readonly T[], id: number, to: number): readonly T[] {
    const moved = picks.find((pick) => pick.id === id);
    if (moved === undefined) {
        return picks;
    }
    const others = without(picks, id);
    const place = Math.max(0, Math.min(to, others.length));

    return [...others.slice(0, place), moved, ...others.slice(place)];
}

export function without<T extends Identified>(picks: readonly T[], id: number): readonly T[] {
    return picks.filter((pick) => pick.id !== id);
}

/** The place of a pick as a person counts it, from 1; null for what is not picked. */
export function placeOf(picks: readonly Identified[], id: number): number | null {
    const index = picks.findIndex((pick) => pick.id === id);

    return index === -1 ? null : index + 1;
}

export interface EarlierChoice<T> {
    readonly picks: readonly T[];
    /** How many of the chosen are not there any more. */
    readonly gone: number;
}

/** An earlier choice, kept by its page as ids, in its order; where one can be picked, the first that is still there. */
export function earlierChoice<T extends Identified>(
    known: readonly T[],
    chosen: readonly number[],
    single: boolean,
): EarlierChoice<T> {
    const byId = new Map(known.map((entry) => [entry.id, entry]));
    const ids = [...new Set(chosen)];
    const found = ids.flatMap((id) => byId.get(id) ?? []);

    return { picks: single ? found.slice(0, 1) : found, gone: ids.length - found.length };
}
